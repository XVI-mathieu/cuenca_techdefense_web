<?php
/** Catégories de produits (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleCategorie extends ModelePDO
{
    const TABLE = 'categorie';
    const ORDRE = 'libelle';

    public static function ajouter($libelle)
    {
        self::executerAction('INSERT INTO categorie(libelle) VALUES(:libelle)', ['libelle' => $libelle]);
    }

    public static function modifier($id, $libelle)
    {
        self::executerAction('UPDATE categorie SET libelle = :libelle WHERE id = :id',
            ['libelle' => $libelle, 'id' => (int)$id]);
    }
}
?>
