<?php
/**
 * Données échangées entre les contrôleurs et les vues.
 * Le contrôleur remplit ces variables (appel aux modèles), la vue ne fait que les afficher :
 * une vue n'appelle JAMAIS un modèle (règle du MVC).
 */
class VariablesGlobales
{
    // region Catalogue
    public static $lesCategories;
    public static $lesProduits;
    public static $libelleCategorie;
    public static $titrePage = '';      // titre de la liste de produits (catégorie ou recherche)
    public static $historiquePrix = []; // modifications de prix mémorisées par le trigger
    // endregion

    // region Administration
    public static $lesClients;
    public static $lesFournisseurs;
    public static $lesCommandes;
    public static $statistiques  = [];  // nombre de produits, catégories, clients...
    public static $loginMemorise = '';  // login lu dans le cookie, pré-rempli sur le formulaire de connexion
    public static $loginAdmin    = '';  // login de l'administrateur connecté (le menu affiche « Se connecter » si personne n'est connecté)
    public static $prenomConnecte = ''; // prénom du client connecté (vide si aucun client n'est connecté)
    // endregion

    // region Panier et commande
    public static $client           = null;  // fiche du client connecté, pré-remplit le formulaire de commande
    public static $lesLignesPanier  = [];
    public static $totalPanier      = 0;
    public static $nbArticlesPanier = 0;
    public static $idCommande       = 0;
    public static $prenomClient     = '';
    public static $panierCommande   = [];
    // endregion

    // region Inscription et détail d'une commande
    public static $saisie          = [];    // valeurs saisies dans le formulaire d'inscription (re-affichées après une erreur)
    public static $commande        = null;  // commande affichée dans la page de détail
    public static $lignesCommande  = [];    // lignes de cette commande
    public static $detailAdmin     = false; // true : détail vu par l'administrateur (peut retirer une ligne)
    public static $lienRetour      = 'index.php';
    // endregion

    // region Messages affichés à l'utilisateur
    public static $message        = '';
    public static $messageContact = '';
    public static $messageAdmin   = '';     // résultat de la dernière action d'administration (ajout, suppression...)
    public static $erreurAdmin    = false;  // true : $messageAdmin est une erreur (affichage en rouge)
    // endregion
}
?>
