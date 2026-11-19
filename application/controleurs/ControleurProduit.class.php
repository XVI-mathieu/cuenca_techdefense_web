<?php
/** Parcours des produits de la boutique : par catégorie ou par recherche. */
class ControleurProduit
{
    /** Liste des produits d'une catégorie (paramètre : categorie). */
    public function afficher()
    {
        $libelle = $_REQUEST['categorie'] ?? '';
        VariablesGlobales::$titrePage = $libelle;
        VariablesGlobales::$lesProduits = ModeleProduit::getParCategorie($libelle);
        require Chemins::VUES . 'v_produits.inc.php';
    }

    /** Résultats de la recherche par nom de produit (paramètre : terme). */
    public function rechercher()
    {
        $terme = trim($_GET['terme'] ?? '');
        VariablesGlobales::$titrePage = 'Recherche « ' . $terme . ' »';
        VariablesGlobales::$lesProduits = ModeleProduit::rechercher($terme, 50);
        require Chemins::VUES . 'v_produits.inc.php';
    }
}
?>
