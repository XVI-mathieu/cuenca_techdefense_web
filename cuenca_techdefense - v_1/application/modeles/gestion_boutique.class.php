<?php
class GestionBoutique
{
    private static $pdoCnxBase   = null;
    private static $pdoStResults = null;
    private static $requete      = '';
    private static $resultat     = null;

    /* ---- Connexion ---- */
    public static function seConnecter()
    {
        if (!isset(self::$pdoCnxBase)) {
            try {
                self::$pdoCnxBase = new PDO(
                    'mysql:host=' . MysqlConfig::SERVEUR . ';dbname=' . MysqlConfig::BASE,
                    MysqlConfig::UTILISATEUR,
                    MysqlConfig::MOT_DE_PASSE
                );
                self::$pdoCnxBase->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
                self::$pdoCnxBase->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
                self::$pdoCnxBase->query("SET CHARACTER SET utf8");
            } catch (Exception $e) {
                echo 'Erreur de connexion : ' . $e->getMessage();
            }
        }
    }

    /* ======================================================
       CATÉGORIES
    ====================================================== */
    public static function getLesCategories()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM categorie ORDER BY libelle");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getNbCategories()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT COUNT(*) AS nb FROM categorie");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r->nb;
    }

    public static function ajouterCategorie($libelle)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("INSERT INTO categorie(libelle) VALUES(:libelle)");
        self::$pdoStResults->bindValue('libelle', $libelle);
        self::$pdoStResults->execute();
    }

    public static function modifierCategorie($libelle, $id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("UPDATE categorie SET libelle=:libelle WHERE id=:id");
        self::$pdoStResults->bindValue('libelle', $libelle);
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function supprimerCategorie($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM categorie WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    /* ======================================================
       PRODUITS
    ====================================================== */
    public static function getLesProduits()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "SELECT p.*, c.libelle AS libelleCategorie, f.nom AS nomFournisseur
             FROM produit p
             LEFT JOIN categorie c  ON p.idCategorie   = c.id
             LEFT JOIN fournisseur f ON p.idFournisseur = f.id
             ORDER BY p.nom"
        );
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getLesProduitsByCategorie($libelleCategorie)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "SELECT p.*, c.libelle AS libelleCategorie
             FROM produit p
             JOIN categorie c ON p.idCategorie = c.id
             WHERE c.libelle = :libelle
             ORDER BY p.nom"
        );
        self::$pdoStResults->bindValue('libelle', $libelleCategorie);
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getProduitById($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM produit WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getNbProduits()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT COUNT(*) AS nb FROM produit");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r->nb;
    }

    public static function ajouterProduit($nom, $description, $prix, $image, $idCategorie, $idFournisseur)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur)
             VALUES(:nom, :description, :prix, :image, :idCategorie, :idFournisseur)"
        );
        self::$pdoStResults->bindValue('nom',          $nom);
        self::$pdoStResults->bindValue('description',  $description);
        self::$pdoStResults->bindValue('prix',         $prix);
        self::$pdoStResults->bindValue('image',        $image);
        self::$pdoStResults->bindValue('idCategorie',  $idCategorie,  PDO::PARAM_INT);
        self::$pdoStResults->bindValue('idFournisseur',$idFournisseur,PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function modifierProduit($nom, $description, $prix, $image, $idCategorie, $idFournisseur, $id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "UPDATE produit SET nom=:nom, description=:description, prix=:prix, image=:image,
             idCategorie=:idCategorie, idFournisseur=:idFournisseur WHERE id=:id"
        );
        self::$pdoStResults->bindValue('nom',          $nom);
        self::$pdoStResults->bindValue('description',  $description);
        self::$pdoStResults->bindValue('prix',         $prix);
        self::$pdoStResults->bindValue('image',        $image);
        self::$pdoStResults->bindValue('idCategorie',  $idCategorie,  PDO::PARAM_INT);
        self::$pdoStResults->bindValue('idFournisseur',$idFournisseur,PDO::PARAM_INT);
        self::$pdoStResults->bindValue('id',           $id,           PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function supprimerProduit($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM produit WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    /* ======================================================
       CLIENTS
    ====================================================== */
    public static function getLesClients()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM client ORDER BY nom, prenom");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getClientById($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM client WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getNbClients()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT COUNT(*) AS nb FROM client");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r->nb;
    }

    public static function ajouterClient($nom, $prenom, $rue, $codePostal, $ville, $tel, $email)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "INSERT INTO client(nom,prenom,rue,codePostal,ville,tel,email)
             VALUES(:nom,:prenom,:rue,:codePostal,:ville,:tel,:email)"
        );
        self::$pdoStResults->bindValue('nom',        $nom);
        self::$pdoStResults->bindValue('prenom',     $prenom);
        self::$pdoStResults->bindValue('rue',        $rue);
        self::$pdoStResults->bindValue('codePostal', $codePostal);
        self::$pdoStResults->bindValue('ville',      $ville);
        self::$pdoStResults->bindValue('tel',        $tel);
        self::$pdoStResults->bindValue('email',      $email);
        self::$pdoStResults->execute();
    }

    public static function modifierClient($nom, $prenom, $rue, $codePostal, $ville, $tel, $email, $id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "UPDATE client SET nom=:nom,prenom=:prenom,rue=:rue,codePostal=:codePostal,
             ville=:ville,tel=:tel,email=:email WHERE id=:id"
        );
        self::$pdoStResults->bindValue('nom',        $nom);
        self::$pdoStResults->bindValue('prenom',     $prenom);
        self::$pdoStResults->bindValue('rue',        $rue);
        self::$pdoStResults->bindValue('codePostal', $codePostal);
        self::$pdoStResults->bindValue('ville',      $ville);
        self::$pdoStResults->bindValue('tel',        $tel);
        self::$pdoStResults->bindValue('email',      $email);
        self::$pdoStResults->bindValue('id',         $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function supprimerClient($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM client WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    /* ======================================================
       FOURNISSEURS
    ====================================================== */
    public static function getLesFournisseurs()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM fournisseur ORDER BY nom");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getFournisseurById($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT * FROM fournisseur WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getNbFournisseurs()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT COUNT(*) AS nb FROM fournisseur");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r->nb;
    }

    public static function ajouterFournisseur($nom, $rue, $codePostal, $ville, $tel, $email)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "INSERT INTO fournisseur(nom,rue,codePostal,ville,tel,email)
             VALUES(:nom,:rue,:codePostal,:ville,:tel,:email)"
        );
        self::$pdoStResults->bindValue('nom',        $nom);
        self::$pdoStResults->bindValue('rue',        $rue);
        self::$pdoStResults->bindValue('codePostal', $codePostal);
        self::$pdoStResults->bindValue('ville',      $ville);
        self::$pdoStResults->bindValue('tel',        $tel);
        self::$pdoStResults->bindValue('email',      $email);
        self::$pdoStResults->execute();
    }

    public static function modifierFournisseur($nom, $rue, $codePostal, $ville, $tel, $email, $id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "UPDATE fournisseur SET nom=:nom,rue=:rue,codePostal=:codePostal,
             ville=:ville,tel=:tel,email=:email WHERE id=:id"
        );
        self::$pdoStResults->bindValue('nom',        $nom);
        self::$pdoStResults->bindValue('rue',        $rue);
        self::$pdoStResults->bindValue('codePostal', $codePostal);
        self::$pdoStResults->bindValue('ville',      $ville);
        self::$pdoStResults->bindValue('tel',        $tel);
        self::$pdoStResults->bindValue('email',      $email);
        self::$pdoStResults->bindValue('id',         $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function supprimerFournisseur($id)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM fournisseur WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    /* ======================================================
       COMMANDES
    ====================================================== */
    public static function getLesCommandes()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "SELECT co.*, CONCAT(cl.prenom,' ',cl.nom) AS nomClient
             FROM commande co
             LEFT JOIN client cl ON co.idClient = cl.id
             ORDER BY co.date DESC"
        );
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return $r;
    }

    public static function getNbCommandes()
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare("SELECT COUNT(*) AS nb FROM commande");
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return $r->nb;
    }

    public static function ajouterCommande($date, $idClient)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "INSERT INTO commande(date, idClient) VALUES(:date, :idClient)"
        );
        self::$pdoStResults->bindValue('date',     $date);
        self::$pdoStResults->bindValue('idClient', $idClient, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function supprimerCommande($id)
    {
        self::seConnecter();
        // Supprimer d'abord les lignes de commande
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM lignedecommande WHERE idCommande=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
        // Puis la commande
        self::$pdoStResults = self::$pdoCnxBase->prepare("DELETE FROM commande WHERE id=:id");
        self::$pdoStResults->bindValue('id', $id, PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    public static function getDerniereIdCommande()
    {
        self::seConnecter();
        return (int)self::$pdoCnxBase->lastInsertId();
    }

    public static function getDernierIdClient()
    {
        self::seConnecter();
        return (int)self::$pdoCnxBase->lastInsertId();
    }

    public static function ajouterLigneCommande($idCommande, $idProduit, $quantite)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "INSERT INTO lignedecommande(idCommande, idProduit, quantite)
             VALUES(:idCommande, :idProduit, :quantite)"
        );
        self::$pdoStResults->bindValue('idCommande', $idCommande, PDO::PARAM_INT);
        self::$pdoStResults->bindValue('idProduit',  $idProduit,  PDO::PARAM_INT);
        self::$pdoStResults->bindValue('quantite',   $quantite,   PDO::PARAM_INT);
        self::$pdoStResults->execute();
    }

    /* ======================================================
       ADMIN (utilisateur)
    ====================================================== */
    public static function isAdminOK($login, $passe)
    {
        self::seConnecter();
        self::$pdoStResults = self::$pdoCnxBase->prepare(
            "SELECT * FROM utilisateur WHERE login=:login AND passe=:passe"
        );
        self::$pdoStResults->bindValue('login', $login);
        self::$pdoStResults->bindValue('passe', sha1($passe));
        self::$pdoStResults->execute();
        $r = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return ($r !== false && $r->isAdmin == 1);
    }
}
?>
