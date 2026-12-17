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

    /** Sert à l'Ajax « ce login est-il déjà pris ? » et au contrôle de l'inscription. */
    public static function loginExiste($login)
    {
        return self::getUnTuple('SELECT id FROM utilisateur WHERE login = :login', ['login' => $login]) !== false;
    }

    /**
     * INSCRIPTION d'un client : crée sa fiche (table client) ET son compte de connexion (table utilisateur,
     * typeCompte = client, lié par idClient) en une seule transaction.
     * @param string $login Login choisi (unique)
     * @param string $passe Mot de passe en clair (stocké en SHA-1, comme les autres comptes)
     * @param array  $c     Champs de la fiche : nom, prenom, rue, codePostal, ville, tel, email
     * @return int Identifiant du client créé
     * @throws PDOException Si le login existe déjà (erreur 1062)
     */
    public static function inscrireClient($login, $passe, $c)
    {
        self::commencerTransaction();
        try {
            $idClient = (int)ModeleClient::ajouter($c);
            self::executerAction(
                "INSERT INTO utilisateur(login, passe, email, isAdmin, role, typeCompte, idClient)
                 VALUES(:login, :passe, :email, 0, 'lecteur', 'client', :idClient)",
                ['login' => $login, 'passe' => sha1($passe), 'email' => $c['email'], 'idClient' => $idClient]);
            self::validerTransaction();
            return $idClient;
        } catch (PDOException $e) {
            self::annulerTransaction();
            throw $e;
        }
    }
}
?>
