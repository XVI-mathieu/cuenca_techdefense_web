<?php
class ControleurAdmin {

    /* ---- Auth ---- */
    private function verifierAdmin() {
        if (!isset($_SESSION['login_admin'])) {
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
            exit;
        }
    }

    public function afficherIndexAdmin() {
        if (isset($_SESSION['login_admin']))
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        else
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
    }

    public function verifierConnexion() {
        if (GestionBoutique::isAdminOK($_POST['login'], $_POST['passe'])) {
            $_SESSION['login_admin'] = $_POST['login'];
            if (isset($_POST['connexion_auto']))
                setcookie('login_admin', $_POST['login'], time() + 7*24*3600, '', '', false, true);
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function seDeconnecter() {
        $_SESSION = [];
        session_destroy();
        setcookie('login_admin', '');
        header("Location:index.php");
    }

    /* ---- Catégories ---- */
    public function afficherGestionCategories() {
        $this->verifierAdmin();
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }
    public function ajouterCategorie() {
        $this->verifierAdmin();
        GestionBoutique::ajouterCategorie($_POST['libelleCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }
    public function modifierCategorie() {
        $this->verifierAdmin();
        GestionBoutique::modifierCategorie($_POST['libelleCateg'], $_POST['idCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }
    public function supprimerCategorie() {
        $this->verifierAdmin();
        GestionBoutique::supprimerCategorie($_GET['idCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }

    /* ---- Produits ---- */
    public function afficherGestionProduits() {
        $this->verifierAdmin();
        VariablesGlobales::$lesProduits    = GestionBoutique::getLesProduits();
        VariablesGlobales::$lesCategories  = GestionBoutique::getLesCategories();
        VariablesGlobales::$lesFournisseurs= GestionBoutique::getLesFournisseurs();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }
    public function ajouterProduit() {
        $this->verifierAdmin();
        GestionBoutique::ajouterProduit(
            $_POST['nomProduit'], $_POST['descProduit'], $_POST['prixProduit'],
            $_POST['imageProduit'], $_POST['idCateg'], $_POST['idFourn']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }
    public function modifierProduit() {
        $this->verifierAdmin();
        GestionBoutique::modifierProduit(
            $_POST['nomProduit'], $_POST['descProduit'], $_POST['prixProduit'],
            $_POST['imageProduit'], $_POST['idCateg'], $_POST['idFourn'], $_POST['idProduit']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }
    public function supprimerProduit() {
        $this->verifierAdmin();
        GestionBoutique::supprimerProduit($_GET['idProduit']);
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }

    /* ---- Clients ---- */
    public function afficherGestionClients() {
        $this->verifierAdmin();
        VariablesGlobales::$lesClients = GestionBoutique::getLesClients();
        require Chemins::VUES_ADMIN . 'v_gestion_clients.inc.php';
    }
    public function ajouterClient() {
        $this->verifierAdmin();
        GestionBoutique::ajouterClient(
            $_POST['nom'], $_POST['prenom'], $_POST['rue'],
            $_POST['codePostal'], $_POST['ville'], $_POST['tel'], $_POST['email']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionClients");
    }
    public function modifierClient() {
        $this->verifierAdmin();
        GestionBoutique::modifierClient(
            $_POST['nom'], $_POST['prenom'], $_POST['rue'],
            $_POST['codePostal'], $_POST['ville'], $_POST['tel'], $_POST['email'], $_POST['idClient']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionClients");
    }
    public function supprimerClient() {
        $this->verifierAdmin();
        GestionBoutique::supprimerClient($_GET['idClient']);
        header("Location:index.php?controleur=Admin&action=afficherGestionClients");
    }

    /* ---- Fournisseurs ---- */
    public function afficherGestionFournisseurs() {
        $this->verifierAdmin();
        VariablesGlobales::$lesFournisseurs = GestionBoutique::getLesFournisseurs();
        require Chemins::VUES_ADMIN . 'v_gestion_fournisseurs.inc.php';
    }
    public function ajouterFournisseur() {
        $this->verifierAdmin();
        GestionBoutique::ajouterFournisseur(
            $_POST['nom'], $_POST['rue'], $_POST['codePostal'],
            $_POST['ville'], $_POST['tel'], $_POST['email']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionFournisseurs");
    }
    public function modifierFournisseur() {
        $this->verifierAdmin();
        GestionBoutique::modifierFournisseur(
            $_POST['nom'], $_POST['rue'], $_POST['codePostal'],
            $_POST['ville'], $_POST['tel'], $_POST['email'], $_POST['idFourn']
        );
        header("Location:index.php?controleur=Admin&action=afficherGestionFournisseurs");
    }
    public function supprimerFournisseur() {
        $this->verifierAdmin();
        GestionBoutique::supprimerFournisseur($_GET['idFourn']);
        header("Location:index.php?controleur=Admin&action=afficherGestionFournisseurs");
    }

    /* ---- Commandes ---- */
    public function afficherGestionCommandes() {
        $this->verifierAdmin();
        VariablesGlobales::$lesCommandes = GestionBoutique::getLesCommandes();
        VariablesGlobales::$lesClients   = GestionBoutique::getLesClients();
        require Chemins::VUES_ADMIN . 'v_gestion_commandes.inc.php';
    }
    public function ajouterCommande() {
        $this->verifierAdmin();
        GestionBoutique::ajouterCommande($_POST['dateCommande'], $_POST['idClient']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCommandes");
    }
    public function supprimerCommande() {
        $this->verifierAdmin();
        GestionBoutique::supprimerCommande($_GET['idCommande']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCommandes");
    }
}
?>
