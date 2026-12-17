<?php
/**
 * Paramètres de connexion à MySQL.
 * Ordre de priorité : variables d'environnement (TD_SERVEUR, TD_BASE, TD_UTILISATEUR, TD_MOT_DE_PASSE),
 * puis le fichier configs/config.local.php (propre à chaque machine, NON versionné : il contient le mot de passe),
 * puis les valeurs par défaut de WampServer (root sans mot de passe).
 * Sur l'hébergement, copier config.local.php.example en config.local.php et y mettre les identifiants Hostinger.
 */
class MysqlConfig
{
    /** @var array|null Réglages lus une seule fois */
    private static $reglages = null;

    // region Lecture des réglages

    private static function reglages()
    {
        if (self::$reglages === null) {
            $defaut = ['serveur' => 'localhost', 'base' => 'cuenca_techdefense', 'utilisateur' => 'root', 'mot_de_passe' => ''];
            $fichier = __DIR__ . '/config.local.php';
            self::$reglages = array_merge($defaut, file_exists($fichier) ? require $fichier : []);
        }
        return self::$reglages;
    }

    /** Variable d'environnement si elle existe, sinon réglage du fichier / par défaut. */
    private static function valeur($cle, $variableEnvironnement)
    {
        $valeur = getenv($variableEnvironnement);
        return $valeur !== false ? $valeur : self::reglages()[$cle];
    }

    // endregion

    public static function serveur()     { return self::valeur('serveur', 'TD_SERVEUR'); }
    public static function base()        { return self::valeur('base', 'TD_BASE'); }
    public static function utilisateur() { return self::valeur('utilisateur', 'TD_UTILISATEUR'); }
    public static function motDePasse()  { return self::valeur('mot_de_passe', 'TD_MOT_DE_PASSE'); }
}
?>
