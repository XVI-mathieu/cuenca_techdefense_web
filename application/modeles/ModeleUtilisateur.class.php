<?php
/** Comptes utilisateurs : employés (dont l'administrateur) et clients du site (hérite de ModelePDO). */
class ModeleUtilisateur extends ModelePDO
{
    const TABLE = 'utilisateur';
    const ORDRE = 'login';

    /**
     * Vérifie le login / mot de passe (mot de passe stocké en SHA-1 comme dans l'application Windows).
     * @return object|false Le compte (isAdmin, typeCompte, idClient), ou false si les identifiants sont faux
     */
    public static function authentifier($login, $passe)
    {
        return self::getUnTuple(
            'SELECT isAdmin, typeCompte, idClient FROM utilisateur WHERE login = :login AND passe = :passe',
            ['login' => $login, 'passe' => sha1($passe)]);
    }
}
?>
