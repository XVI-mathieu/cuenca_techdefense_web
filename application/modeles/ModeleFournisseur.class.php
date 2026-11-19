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
}
?>
