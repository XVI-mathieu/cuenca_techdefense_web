<?php
/** Commandes et lignes de commande (hérite de ModelePDO : getById, getNb, supprimer...). */
class ModeleCommande extends ModelePDO
{
    const TABLE = 'commande';
    const ORDRE = 'date DESC';

    /** Calcul du total d'une commande en SQL simple (repli quand fn_total_commande n'est pas installée). */
    const SQL_TOTAL = '(SELECT IFNULL(SUM(p.prix * l.quantite), 0) FROM lignedecommande l
                        JOIN produit p ON p.id = l.idProduit WHERE l.idCommande = co.id)';

    /** @return array Commandes avec le nom du client et leur total (FONCTION STOCKÉE fn_total_commande) */
    public static function getLesCommandesCompletes()
    {
        $sql = "SELECT co.*, CONCAT(cl.prenom, ' ', cl.nom) AS nomClient, %s AS total
                FROM commande co LEFT JOIN client cl ON co.idClient = cl.id ORDER BY co.date DESC";
        return self::avecRepli(
            function () use ($sql) { return self::getTuples(sprintf($sql, 'fn_total_commande(co.id)')); },
            function () use ($sql) { return self::getTuples(sprintf($sql, self::SQL_TOTAL)); });
    }

    /** Utilise la PROCÉDURE STOCKÉE sp_commandes_client (commandes d'un client avec leur total). */
    public static function getDuClient($idClient)
    {
        return self::avecRepli(
            function () use ($idClient) {
                return self::appelerProcedure('sp_commandes_client', ['idClient' => (int)$idClient]);
            },
            function () use ($idClient) {
                return self::getTuples('SELECT co.id, co.date, ' . self::SQL_TOTAL . ' AS total
                                        FROM commande co WHERE co.idClient = :idClient ORDER BY co.date DESC',
                                       ['idClient' => (int)$idClient]);
            });
    }

    /**
     * Recherche de commandes par mot-clé : numéro, date, nom ou prénom du client, ou nom d'un produit commandé.
     * @return array Commandes avec le nom du client et leur total
     */
    public static function rechercher($terme)
    {
        $motif = '%' . $terme . '%';
        return self::getTuples(
            "SELECT DISTINCT co.id, co.date, CONCAT(cl.prenom, ' ', cl.nom) AS nomClient, " . self::SQL_TOTAL . " AS total
             FROM commande co
             LEFT JOIN client cl          ON co.idClient = cl.id
             LEFT JOIN lignedecommande li ON li.idCommande = co.id
             LEFT JOIN produit pr         ON pr.id = li.idProduit
             WHERE CAST(co.id AS CHAR) LIKE :t1 OR co.date LIKE :t2 OR cl.nom LIKE :t3
                OR cl.prenom LIKE :t4 OR pr.nom LIKE :t5
             ORDER BY co.date DESC LIMIT 100",
            ['t1' => $motif, 't2' => $motif, 't3' => $motif, 't4' => $motif, 't5' => $motif]);
    }

    /** @return object|false Une commande avec le nom de son client (idClient sert à vérifier à qui elle appartient) */
    public static function getAvecClient($idCommande)
    {
        return self::getUnTuple(
            "SELECT co.*, CONCAT(cl.prenom, ' ', cl.nom) AS nomClient
             FROM commande co LEFT JOIN client cl ON co.idClient = cl.id WHERE co.id = :id",
            ['id' => (int)$idCommande]);
    }

    /** @return array Lignes d'une commande : idProduit, nom, prix, quantite et total de la ligne */
    public static function getLignes($idCommande)
    {
        return self::getTuples(
            'SELECT l.idProduit, p.nom, p.prix, l.quantite, p.prix * l.quantite AS total
             FROM lignedecommande l JOIN produit p ON p.id = l.idProduit
             WHERE l.idCommande = :id ORDER BY p.nom', ['id' => (int)$idCommande]);
    }

    /** @return string Identifiant de la commande créée */
    public static function ajouter($date, $idClient)
    {
        return self::executerAction('INSERT INTO commande(date, idClient) VALUES(:date, :idClient)',
            ['date' => $date, 'idClient' => (int)$idClient]);
    }

    /**
     * Utilise la PROCÉDURE STOCKÉE sp_ajouter_ligne_commande.
     * Le TRIGGER trg_commande_verifier_stock refuse la ligne si la quantité dépasse le stock
     * (PDOException, voir ModelePDO::messageRefusServeur) et le trigger suivant retire la quantité du stock.
     */
    public static function ajouterLigne($idCommande, $idProduit, $quantite)
    {
        $params = ['idCommande' => (int)$idCommande, 'idProduit' => (int)$idProduit, 'quantite' => (int)$quantite];
        self::avecRepli(
            function () use ($params) {
                self::executerAction('CALL sp_ajouter_ligne_commande(:idCommande, :idProduit, :quantite)', $params);
            },
            function () use ($params) {
                self::executerAction('INSERT INTO lignedecommande(idCommande, idProduit, quantite)
                                      VALUES(:idCommande, :idProduit, :quantite)
                                      ON DUPLICATE KEY UPDATE quantite = quantite + :quantite', $params);
            });
    }

    /**
     * VALIDATION d'une commande : enregistre la commande ET toutes ses lignes en une seule transaction.
     * Si le trigger de stock refuse une ligne, tout est annulé : aucune commande à moitié créée.
     * @param array $lignes Lignes du panier (idProduit => [nom, prix, quantite, image])
     * @return string Identifiant de la commande créée
     * @throws PDOException Quand le serveur refuse une ligne (stock insuffisant...)
     */
    public static function enregistrer($date, $idClient, $lignes)
    {
        $idCommande = 0;
        self::commencerTransaction();
        try {
            $idCommande = self::ajouter($date, $idClient);
            foreach ($lignes as $idProduit => $ligne) {
                self::ajouterLigne($idCommande, $idProduit, $ligne['quantite']);
            }
            self::validerTransaction();
            return $idCommande;
        } catch (PDOException $e) {
            self::annulerTransaction();
            // Moteur sans transactions (MyISAM, fréquent en local sous WampServer) : le ROLLBACK ne fait rien.
            // On défait donc à la main : supprimer les lignes déjà acceptées remet leur stock en place
            // (trigger trg_commande_restituer_stock), puis la commande est supprimée.
            // Avec InnoDB (hébergement), le ROLLBACK a déjà tout annulé et cette suppression ne trouve rien.
            if ($idCommande) {
                try {
                    self::supprimer($idCommande);
                } catch (PDOException $nettoyage) {
                    // le nettoyage a échoué : l'erreur d'origine reste la plus utile
                }
            }
            throw $e;
        }
    }

    /** Retire une ligne d'une commande (le trigger trg_commande_restituer_stock remet les exemplaires en stock). */
    public static function supprimerLigne($idCommande, $idProduit)
    {
        self::executerAction('DELETE FROM lignedecommande WHERE idCommande = :c AND idProduit = :p',
            ['c' => (int)$idCommande, 'p' => (int)$idProduit]);
    }

    /** Surcharge de supprimer() : les lignes de la commande doivent partir avant la commande. */
    public static function supprimer($id)
    {
        self::commencerTransaction();
        try {
            self::executerAction('DELETE FROM lignedecommande WHERE idCommande = :id', ['id' => (int)$id]);
            parent::supprimer($id);
            self::validerTransaction();
        } catch (Exception $e) {
            self::annulerTransaction();
            throw $e;
        }
    }
}
?>
