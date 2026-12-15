<?php
/**
 * INDEX RÉDUIT : point d'entrée unique du site.
 * Toutes les URLs ont la forme  index.php?controleur=Xxx&action=yyy[&autres=zzz]
 * Sans paramètre, la page d'accueil est affichée.
 */

// Session : panier et connexion (administrateur ou client)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
// Tampon de sortie : permet les redirections (header) après un affichage partiel
ob_start();

// region Chargement des fichiers
require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';
foreach (['ModelePDO', 'ModeleCategorie', 'ModeleProduit', 'ModeleClient', 'ModeleFournisseur',
          'ModeleCommande', 'ModeleUtilisateur', 'Panier'] as $modele) {
    require_once Chemins::MODELES . $modele . '.class.php';
}
// endregion

// region Routage
// Seuls ces contrôleurs sont autorisés : le nom reçu dans l'URL n'est jamais utilisé tel quel
$controleursAutorises = ['Accueil', 'Produit', 'Panier', 'Commande', 'Contact', 'Admin', 'Ajax'];
$controleur = $_REQUEST['controleur'] ?? 'Accueil';
$action     = $_REQUEST['action']     ?? 'afficher';
if (!is_string($controleur) || !is_string($action)) {   // paramètre trafiqué (tableau) : page introuvable
    $controleur = $action = '';
}

$classeControleur = 'Controleur' . $controleur;
if (in_array($controleur, $controleursAutorises, true)) {
    require_once Chemins::CONTROLEURS . $classeControleur . '.class.php';
    $objetControleur = new $classeControleur();
    // is_callable refuse aussi les méthodes privées (ex : verifierAdmin)
    $actionExiste = is_callable([$objetControleur, $action]);
} else {
    $actionExiste = false;
}

// Les requêtes Ajax renvoient du JSON seul : pas d'entête ni de pied de page HTML
if ($controleur === 'Ajax' && $actionExiste) {
    $objetControleur->$action();
    exit;
}
// endregion

// region Affichage de la page
// Données communes à toutes les pages : menu des catégories et pastille du panier
VariablesGlobales::$lesCategories   = ModeleCategorie::getLesTuples();
VariablesGlobales::$nbArticlesPanier = (new Panier())->getNbArticles();
VariablesGlobales::$loginAdmin       = $_SESSION['login_admin'] ?? '';   // vide = aucun administrateur connecté
VariablesGlobales::$prenomConnecte   = $_SESSION['prenom_client'] ?? '';  // vide = aucun client connecté

require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';
require Chemins::VUES_PERMANENTES . 'v_viewed3d.inc.php';
require Chemins::VUES_PERMANENTES . 'v_menu_categories.inc.php';

if ($actionExiste) {
    try {
        $objetControleur->$action();
    } catch (InvalidArgumentException $e) {      // saisie refusée par le serveur
        VariablesGlobales::$message = $e->getMessage();
        require Chemins::VUES . 'v_erreur.inc.php';
    } catch (PDOException $e) {                  // refus de la base (élément encore utilisé, doublon...)
        error_log($e->getMessage());
        VariablesGlobales::$message = ModelePDO::messageErreur($e);
        require Chemins::VUES . 'v_erreur.inc.php';
    }
} else {
    http_response_code(404);
    require Chemins::VUES . 'v_page_introuvable.inc.php';
}

require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
// endregion
?>
