<?php
/**
 * Classe MÈRE de tous les modèles : elle gère la connexion PDO (unique) et factorise
 * l'exécution des requêtes. Les classes filles (ModeleProduit, ModeleClient...) n'écrivent
 * que leur SQL spécifique et héritent du reste (getLesTuples, getById, getNb, supprimer).
 *
 * Toutes les requêtes sont préparées : aucune valeur saisie n'est collée dans le SQL.
 */
abstract class ModelePDO
{
    // region Attributs

    /** @var PDO|null Connexion partagée par toutes les classes filles */
    private static $pdo = null;

    /** Table gérée par la classe fille (à redéfinir) */
    const TABLE = '';

    /** Colonne de tri par défaut de getLesTuples() (à redéfinir) */
    const ORDRE = 'id';

    // endregion

    // region Connexion et requêtes factorisées

    /**
     * Ouvre la connexion à la base si elle n'existe pas encore.
     * @return PDO
     */
    protected static function seConnecter()
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . MysqlConfig::serveur() . ';dbname=' . MysqlConfig::base() . ';charset=utf8mb4',
                    MysqlConfig::utilisateur(),
                    MysqlConfig::motDePasse(),
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    ]
                );
                // mode strict : une valeur trop longue ou invalide est refusée au lieu d'être tronquée en silence
                self::$pdo->exec("SET SESSION sql_mode = CONCAT(@@sql_mode, ',STRICT_TRANS_TABLES')");
            } catch (PDOException $e) {
                exit('Erreur de connexion à la base de données.');
            }
        }
        return self::$pdo;
    }

    /**
     * Exécute une requête préparée et retourne le curseur.
     * @param string $sql    Requête avec des paramètres nommés (:nom)
     * @param array  $params Valeurs des paramètres ['nom' => valeur]
     * @return PDOStatement
     */
    protected static function executer($sql, $params = [])
    {
        $requete = self::seConnecter()->prepare($sql);
        $requete->execute($params);
        return $requete;
    }

    /**
     * Requête de CONSULTATION : tous les tuples.
     * @return array Tableau d'objets
     */
    protected static function getTuples($sql, $params = [])
    {
        $requete = self::executer($sql, $params);
        $tuples  = $requete->fetchAll();
        $requete->closeCursor();
        return $tuples;
    }

    /**
     * Requête de CONSULTATION : un seul tuple.
     * @return object|false L'objet trouvé ou false
     */
    protected static function getUnTuple($sql, $params = [])
    {
        $tuples = self::getTuples($sql, $params);
        return $tuples ? $tuples[0] : false;
    }

    /**
     * Requête de type ACTION (INSERT, UPDATE, DELETE).
     * @return string Identifiant auto-incrémenté de la ligne ajoutée
     */
    protected static function executerAction($sql, $params = [])
    {
        self::executer($sql, $params)->closeCursor();
        return self::seConnecter()->lastInsertId();
    }

    /**
     * Appel d'une PROCÉDURE STOCKÉE de consultation (CALL nom(:p1, :p2)).
     * @param string $nom    Nom de la procédure
     * @param array  $params Valeurs des paramètres ['p1' => valeur, ...]
     * @return array Tuples retournés par la procédure
     */
    protected static function appelerProcedure($nom, $params = [])
    {
        $marqueurs = implode(', ', array_map(function ($p) { return ':' . $p; }, array_keys($params)));
        return self::getTuples('CALL ' . $nom . '(' . $marqueurs . ')', $params);
    }

    /**
     * Exécute $principal (qui utilise un objet SERVEUR : procédure, fonction ou table du script
     * cuenca_techdefense_serveur.sql). Si cet objet n'est pas installé sur la base, exécute $repli
     * (SQL équivalent) : le site reste utilisable même sans le script serveur.
     * @param callable $principal Version avec procédure / fonction stockée
     * @param callable $repli     Version en SQL simple
     */
    protected static function avecRepli($principal, $repli)
    {
        try {
            return $principal();
        } catch (PDOException $e) {
            $code = isset($e->errorInfo[1]) ? $e->errorInfo[1] : 0;
            if ($code == 1305 || $code == 1146 || $code == 1370) {   // 1370 : droit EXECUTE absent   // 1305 : procédure / fonction absente, 1146 : table absente
                return $repli();
            }
            throw $e;
        }
    }

    // endregion

    // region Méthodes génériques héritées par toutes les classes filles

    /** @return array Tous les tuples de la table, triés par ORDRE */
    /** Exécute plusieurs écritures en « tout ou rien » et retourne le résultat de la fonction. */
    protected static function enTransaction($actions)
    {
        $pdo = self::seConnecter();
        $pdo->beginTransaction();
        try {
            $resultat = $actions();
            $pdo->commit();
            return $resultat;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Message compréhensible pour une erreur de la base. */
    public static function messageErreur(PDOException $e)
    {
        $messages = [
            1062 => 'Cette valeur existe déjà (doublon interdit).',
            1451 => 'Suppression impossible : cet élément est encore utilisé ailleurs (commandes, produits...).',
            1452 => 'La catégorie, le fournisseur, le client ou le produit choisi n\'existe pas.',
            1406 => 'Une des valeurs saisies est trop longue.',
        ];
        $code = isset($e->errorInfo[1]) ? $e->errorInfo[1] : 0;
        return $messages[$code] ?? 'La base de données a refusé l\'opération.';
    }

    public static function getLesTuples()
    {
        return self::getTuples('SELECT * FROM ' . static::TABLE . ' ORDER BY ' . static::ORDRE);
    }

    /** @return object|false Le tuple d'identifiant $id */
    public static function getById($id)
    {
        return self::getUnTuple('SELECT * FROM ' . static::TABLE . ' WHERE id = :id', ['id' => (int)$id]);
    }

    /** @return int Nombre de tuples de la table */
    public static function getNb()
    {
        return (int)self::getUnTuple('SELECT COUNT(*) AS nb FROM ' . static::TABLE)->nb;
    }

    /** Supprime le tuple d'identifiant $id */
    public static function supprimer($id)
    {
        self::executerAction('DELETE FROM ' . static::TABLE . ' WHERE id = :id', ['id' => (int)$id]);
    }

    // endregion
}
?>
