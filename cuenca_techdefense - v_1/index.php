<?php
/**
 * index.php — Point d'entrée unique (index réduit) de TechDefense
 *
 * Schéma MVC :
 *   - Ce fichier joue le rôle de "Routeur" (Front Controller)
 *   - Il charge les vues permanentes (entête, pied)
 *   - Il instancie le contrôleur demandé via ?controleur=XXX&action=YYY
 *   - Aucun appel au modèle n'est fait depuis les vues
 *
 * URLs utilisées : index.php?controleur=Produit&action=afficher&categorie=Drones
 *
 * @author   TechDefense
 * @version  1.0
 */

// Démarrage de la session pour la gestion du panier et de l'admin
session_start();
// Tampon de sortie pour permettre les redirections après affichage partiel
ob_start();

// Chargement des fichiers de configuration
require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';

// ---- Vues permanentes ----
// Entête HTML : DOCTYPE, head, header, ouverture du layout
require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';
require Chemins::VUES_PERMANENTES . 'v_viewed3d.inc.php';

// Chargement et affichage du menu gauche (catégories)
require_once Chemins::CONTROLEURS . 'ControleurCategories.class.php';
$cc = new ControleurCategories();
$cc->afficher();

// ---- Routage ----
// Si aucun contrôleur n'est spécifié → page d'accueil
if (!isset($_REQUEST['controleur'])) {
    require_once Chemins::VUES . 'v_accueil.inc.php';
} else {
    // Construction dynamique du nom de la classe contrôleur
    $classeControleur  = 'Controleur' . $_REQUEST['controleur'];
    $fichierControleur = $classeControleur . '.class.php';
    require_once Chemins::CONTROLEURS . $fichierControleur;

    // Appel de l'action demandée sur le contrôleur instancié
    $action          = $_REQUEST['action'];
    $objetControleur = new $classeControleur();
    $objetControleur->$action();
}

// ---- Pied de page ----
// Fermeture du layout, footer, </html>
require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
?>
