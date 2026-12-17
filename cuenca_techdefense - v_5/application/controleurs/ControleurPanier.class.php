<?php
/**
 * Contrôleur du panier : relie les pages du panier à la classe Panier (modèle).
 * Toutes les actions de modification se terminent par une redirection vers l'affichage du panier.
 */
class ControleurPanier
{
    /** Affiche le récapitulatif du panier. */
    public function afficher()
    {
        $panier = new Panier();
        VariablesGlobales::$lesLignesPanier = $panier->getLignes();
        VariablesGlobales::$totalPanier     = $panier->getTotal();
        require Chemins::VUES . 'v_panier.inc.php';
    }

    /** Ajoute un produit (paramètres : id_produit, quantite). */
    public function ajouterProduit()
    {
        $produit = ModeleProduit::getById($_REQUEST['id_produit'] ?? 0);
        if ($produit) {
            (new Panier())->ajouter($produit, $_REQUEST['quantite'] ?? 1);
        }
        $this->retourAuPanier();
    }

    /** Change la quantité d'un produit (paramètres : id_produit, quantite). */
    public function modifierQuantite()
    {
        (new Panier())->modifierQuantite($_POST['id_produit'] ?? 0, $_POST['quantite'] ?? 1);
        $this->retourAuPanier();
    }

    /** Retire un produit (paramètre : id_produit). */
    public function supprimerProduit()
    {
        (new Panier())->supprimer($_GET['id_produit'] ?? 0);
        $this->retourAuPanier();
    }

    /** Vide le panier. */
    public function viderPanier()
    {
        (new Panier())->vider();
        $this->retourAuPanier();
    }

    private function retourAuPanier()
    {
        header('Location: index.php?controleur=Panier&action=afficher');
        exit;
    }
}
?>
