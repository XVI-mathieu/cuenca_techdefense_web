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

    /** @param array $p Champs : nom, description, prix, image, idCategorie, idFournisseur */
    public static function ajouter($p)
    {
        self::executerAction(
            'INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur)
             VALUES(:nom, :description, :prix, :image, :idCategorie, :idFournisseur)', $p);
    }

    /**
     * Si le prix change, le TRIGGER trg_produit_prix_historique mémorise l'ancien prix.
     * @param array $p Champs : nom, description, prix, image, idCategorie, idFournisseur, id
     */
    public static function modifier($p)
    {
        self::executerAction(
            'UPDATE produit SET nom = :nom, description = :description, prix = :prix, image = :image,
             idCategorie = :idCategorie, idFournisseur = :idFournisseur WHERE id = :id', $p);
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
