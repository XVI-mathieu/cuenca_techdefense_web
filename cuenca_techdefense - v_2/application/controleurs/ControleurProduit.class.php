<?php
class ControleurProduit {
    public function afficher() {
        $libelleCategorie = $_REQUEST['categorie'];
        VariablesGlobales::$libelleCategorie = $libelleCategorie;
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduitsByCategorie($libelleCategorie);
        require Chemins::VUES . 'v_produits.inc.php';
    }
}
?>
