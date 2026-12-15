<?php
class ControleurCategories {
    public function afficher() {
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
        require Chemins::VUES_PERMANENTES . 'v_menu_categories.inc.php';
    }
}
?>
