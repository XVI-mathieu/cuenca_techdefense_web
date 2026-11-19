<?php
/** Utilisateurs de la partie administration (hérite de ModelePDO). */
class ModeleUtilisateur extends ModelePDO
{
    const TABLE = 'utilisateur';
    const ORDRE = 'login';

    /**
     * Vérifie le login / mot de passe (mot de passe stocké en SHA-1 comme dans l'application Windows).
     * @return bool true si l'utilisateur existe et est administrateur
     */
    public static function estAdmin($login, $passe)
    {
        $utilisateur = self::getUnTuple(
            'SELECT isAdmin FROM utilisateur WHERE login = :login AND passe = :passe',
            ['login' => $login, 'passe' => sha1($passe)]);
        return $utilisateur !== false && $utilisateur->isAdmin == 1;
    }
}
?>
