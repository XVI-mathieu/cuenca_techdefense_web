<?php
/** Clients (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleClient extends ModelePDO
{
    const TABLE = 'client';
    const ORDRE = 'nom, prenom';

    /**
     * @param array $c Champs : nom, prenom, rue, codePostal, ville, tel, email
     * @return string Identifiant du client créé
     */
    public static function ajouter($c)
    {
        return self::executerAction(
            'INSERT INTO client(nom, prenom, rue, codePostal, ville, tel, email)
             VALUES(:nom, :prenom, :rue, :codePostal, :ville, :tel, :email)', $c);
    }

    /** @param array $c Champs : nom, prenom, rue, codePostal, ville, tel, email, id */
    public static function modifier($c)
    {
        self::executerAction(
            'UPDATE client SET nom = :nom, prenom = :prenom, rue = :rue, codePostal = :codePostal,
             ville = :ville, tel = :tel, email = :email WHERE id = :id', $c);
    }

    /** Sert à l'Ajax « cet e-mail existe-t-il déjà ? » */
    public static function emailExiste($email)
    {
        return self::getUnTuple('SELECT id FROM client WHERE email = :email', ['email' => $email]) !== false;
    }
}
?>
