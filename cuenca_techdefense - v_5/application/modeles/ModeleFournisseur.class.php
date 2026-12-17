<?php
/** Fournisseurs (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleFournisseur extends ModelePDO
{
    const TABLE = 'fournisseur';
    const ORDRE = 'nom';

    /** @param array $f Champs : nom, rue, codePostal, ville, tel, email */
    public static function ajouter($f)
    {
        self::executerAction(
            'INSERT INTO fournisseur(nom, rue, codePostal, ville, tel, email)
             VALUES(:nom, :rue, :codePostal, :ville, :tel, :email)', $f);
    }

    /** @param array $f Champs : nom, rue, codePostal, ville, tel, email, id */
    public static function modifier($f)
    {
        self::executerAction(
            'UPDATE fournisseur SET nom = :nom, rue = :rue, codePostal = :codePostal,
             ville = :ville, tel = :tel, email = :email WHERE id = :id', $f);
    }

    /**
     * Surcharge de supprimer() : les produits de ce fournisseur sont conservés,
     * ils n'ont simplement plus de fournisseur (idFournisseur = NULL).
     */
    public static function supprimer($id)
    {
        self::commencerTransaction();
        try {
            self::executerAction('UPDATE produit SET idFournisseur = NULL WHERE idFournisseur = :id', ['id' => (int)$id]);
            parent::supprimer($id);
            self::validerTransaction();
        } catch (Exception $e) {
            self::annulerTransaction();
            throw $e;
        }
    }
}
?>
