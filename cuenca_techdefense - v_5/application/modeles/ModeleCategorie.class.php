<?php
/** Catégories de produits (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleCategorie extends ModelePDO
{
    const TABLE = 'categorie';
    const ORDRE = 'libelle';

    /** @return array Catégories avec le nombre de produits qu'elles contiennent (champ nbProduits) */
    public static function getAvecNbProduits()
    {
        return self::getTuples(
            'SELECT c.*, COUNT(p.id) AS nbProduits
             FROM categorie c LEFT JOIN produit p ON p.idCategorie = c.id
             GROUP BY c.id, c.libelle ORDER BY c.libelle');
    }

    public static function ajouter($libelle)
    {
        self::executerAction('INSERT INTO categorie(libelle) VALUES(:libelle)', ['libelle' => $libelle]);
    }

    public static function modifier($id, $libelle)
    {
        self::executerAction('UPDATE categorie SET libelle = :libelle WHERE id = :id',
            ['libelle' => $libelle, 'id' => (int)$id]);
    }

    /**
     * Surcharge de supprimer() : les produits de la catégorie partent avec elle
     * (avec leurs lignes de commande), dans une seule transaction.
     */
    public static function supprimer($id)
    {
        self::commencerTransaction();
        try {
            foreach (self::getTuples('SELECT id FROM produit WHERE idCategorie = :id', ['id' => (int)$id]) as $produit) {
                ModeleProduit::supprimer($produit->id);
            }
            parent::supprimer($id);
            self::validerTransaction();
        } catch (Exception $e) {
            self::annulerTransaction();
            throw $e;
        }
    }
}
?>
