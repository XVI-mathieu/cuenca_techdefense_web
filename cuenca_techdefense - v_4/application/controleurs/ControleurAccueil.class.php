<?php
/** Page d'accueil : bannière, statistiques et accès aux catégories. */
class ControleurAccueil
{
    public function afficher()
    {
        VariablesGlobales::$statistiques = [
            'produits'   => ModeleProduit::getNb(),
            'categories' => ModeleCategorie::getNb(),
        ];
        require Chemins::VUES . 'v_accueil.inc.php';
    }
}
?>
