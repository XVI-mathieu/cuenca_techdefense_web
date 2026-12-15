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

    /** @return string Identifiant de la commande créée */
    public static function ajouter($date, $idClient)
    {
        return self::executerAction('INSERT INTO commande(date, idClient) VALUES(:date, :idClient)',
            ['date' => $date, 'idClient' => (int)$idClient]);
    }

    /** Utilise la PROCÉDURE STOCKÉE sp_ajouter_ligne_commande (le trigger refuse une quantité < 1). */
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

    /** Surcharge de supprimer() : les lignes de la commande doivent partir avant la commande. */
    public static function supprimer($id)
    {
        self::enTransaction(function () use ($id) {
            self::executerAction('DELETE FROM lignedecommande WHERE idCommande = :id', ['id' => (int)$id]);
            self::executerAction('DELETE FROM commande WHERE id = :id', ['id' => (int)$id]);
        });
    }

    /** Crée la commande et toutes ses lignes ensemble : une erreur ne laisse jamais de commande incomplète. */
    public static function creerAvecLignes($date, $idClient, $lignes)
    {
        return self::enTransaction(function () use ($date, $idClient, $lignes) {
            $idCommande = self::ajouter($date, $idClient);
            foreach ($lignes as $idProduit => $ligne) {
                self::ajouterLigne($idCommande, $idProduit, $ligne['quantite']);
            }
            return $idCommande;
        });
    }
}
?>
