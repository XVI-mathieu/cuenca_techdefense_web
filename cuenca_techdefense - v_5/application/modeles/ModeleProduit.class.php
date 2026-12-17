<?php
/** Produits (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleProduit extends ModelePDO
{
    const TABLE = 'produit';
    const ORDRE = 'nom';

    /** @return array Produits avec le libellé de leur catégorie et le nom de leur fournisseur */
    public static function getLesProduitsComplets()
    {
        return self::getTuples(
            'SELECT p.*, c.libelle AS libelleCategorie, f.nom AS nomFournisseur
             FROM produit p
             LEFT JOIN categorie c   ON p.idCategorie   = c.id
             LEFT JOIN fournisseur f ON p.idFournisseur = f.id
             ORDER BY p.nom');
    }

    /** Utilise la PROCÉDURE STOCKÉE sp_produits_par_categorie (côté serveur). */
    public static function getParCategorie($libelleCategorie)
    {
        return self::avecRepli(
            function () use ($libelleCategorie) {
                return self::appelerProcedure('sp_produits_par_categorie', ['libelle' => $libelleCategorie]);
            },
            function () use ($libelleCategorie) {
                return self::getTuples(
                    'SELECT p.*, c.libelle AS libelleCategorie FROM produit p JOIN categorie c ON p.idCategorie = c.id
                     WHERE c.libelle = :libelle ORDER BY p.nom', ['libelle' => $libelleCategorie]);
            });
    }

    /** @return array Produits dont le nom contient $terme (recherche et autocomplétion) */
    public static function rechercher($terme, $limite = 20)
    {
        return self::getTuples(
            'SELECT * FROM produit WHERE nom LIKE :terme ORDER BY nom LIMIT ' . (int)$limite,
            ['terme' => '%' . $terme . '%']);
    }

    /** @return array Produits dont le nom, la description ou la catégorie contient $terme (recherche de l'administration) */
    public static function rechercherComplet($terme)
    {
        $motif = '%' . $terme . '%';
        return self::getTuples(
            'SELECT p.*, c.libelle AS libelleCategorie
             FROM produit p LEFT JOIN categorie c ON p.idCategorie = c.id
             WHERE p.nom LIKE :t1 OR p.description LIKE :t2 OR c.libelle LIKE :t3
             ORDER BY p.nom LIMIT 100',
            ['t1' => $motif, 't2' => $motif, 't3' => $motif]);
    }

    /**
     * Ajoute un produit. Si la colonne « stock » n'est pas encore installée sur la base
     * (script hostinger_5_stock_et_triggers.sql), le produit est ajouté sans stock.
     * @param array $p Champs : nom, description, prix, image, idCategorie, idFournisseur, stock
     */
    public static function ajouter($p)
    {
        self::avecRepli(
            function () use ($p) {
                self::executerAction(
                    'INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur, stock)
                     VALUES(:nom, :description, :prix, :image, :idCategorie, :idFournisseur, :stock)', $p);
            },
            function () use ($p) {
                unset($p['stock']);
                self::executerAction(
                    'INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur)
                     VALUES(:nom, :description, :prix, :image, :idCategorie, :idFournisseur)', $p);
            });
    }

    /**
     * Si le prix change, le TRIGGER trg_produit_prix_historique mémorise l'ancien prix.
     * @param array $p Champs : nom, description, prix, image, idCategorie, idFournisseur, stock, id
     */
    public static function modifier($p)
    {
        self::avecRepli(
            function () use ($p) {
                self::executerAction(
                    'UPDATE produit SET nom = :nom, description = :description, prix = :prix, image = :image,
                     idCategorie = :idCategorie, idFournisseur = :idFournisseur, stock = :stock WHERE id = :id', $p);
            },
            function () use ($p) {
                unset($p['stock']);
                self::executerAction(
                    'UPDATE produit SET nom = :nom, description = :description, prix = :prix, image = :image,
                     idCategorie = :idCategorie, idFournisseur = :idFournisseur WHERE id = :id', $p);
            });
    }

    /**
     * Surcharge de supprimer() : un produit déjà commandé est référencé par des lignes de commande
     * (et son historique de prix) ; elles partent avec lui, dans une seule transaction.
     * Les lignes supprimées remettent le stock à jour (trigger trg_commande_restituer_stock).
     */
    public static function supprimer($id)
    {
        self::commencerTransaction();
        try {
            self::executerAction('DELETE FROM lignedecommande WHERE idProduit = :id', ['id' => (int)$id]);
            self::avecRepli(
                function () use ($id) {
                    self::executerAction('DELETE FROM historique_prix WHERE idProduit = :id', ['id' => (int)$id]);
                },
                function () { /* table d'historique absente : rien à nettoyer */ });
            parent::supprimer($id);
            self::validerTransaction();
        } catch (Exception $e) {
            self::annulerTransaction();
            throw $e;
        }
    }

    /** @return array Dernières modifications de prix (remplies automatiquement par le trigger) */
    public static function getHistoriquePrix($limite = 10)
    {
        return self::avecRepli(
            function () use ($limite) {
                return self::getTuples(
                    'SELECT h.*, p.nom FROM historique_prix h JOIN produit p ON p.id = h.idProduit
                     ORDER BY h.dateModif DESC, h.id DESC LIMIT ' . (int)$limite);
            },
            function () { return []; });   // table absente : pas encore d'historique
    }
}
?>
