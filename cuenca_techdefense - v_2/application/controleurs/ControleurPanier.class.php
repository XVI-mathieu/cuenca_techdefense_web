<?php
class ControleurPanier
{
    /**
     * Affiche le contenu du panier
     */
    public function afficherPanier()
    {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
        require Chemins::VUES . 'v_panier.inc.php';
    }

    /**
     * Ajoute un produit au panier (ou incrémente sa quantité)
     * Paramètres POST/GET : id_produit, quantite (optionnel, défaut 1)
     */
    public function ajouterProduit()
    {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        $idProduit = (int)($_REQUEST['id_produit'] ?? 0);
        $quantite  = max(1, (int)($_REQUEST['quantite'] ?? 1));

        if ($idProduit > 0) {
            $produit = GestionBoutique::getProduitById($idProduit);
            if ($produit) {
                if (isset($_SESSION['panier'][$idProduit])) {
                    $_SESSION['panier'][$idProduit]['quantite'] += $quantite;
                } else {
                    $_SESSION['panier'][$idProduit] = [
                        'nom'      => $produit->nom,
                        'prix'     => (float)$produit->prix,
                        'quantite' => $quantite,
                        'image'    => $produit->image ?? '',
                    ];
                }
            }
        }

        header('Location: index.php?controleur=Panier&action=afficherPanier');
        exit;
    }

    /**
     * Met à jour la quantité d'un produit
     * Paramètres POST : id_produit, quantite
     */
    public function modifierQuantite()
    {
        $idProduit = (int)($_POST['id_produit'] ?? 0);
        $quantite  = (int)($_POST['quantite'] ?? 1);

        if ($idProduit > 0 && isset($_SESSION['panier'][$idProduit])) {
            if ($quantite < 1) {
                unset($_SESSION['panier'][$idProduit]);
            } else {
                $_SESSION['panier'][$idProduit]['quantite'] = $quantite;
            }
        }

        header('Location: index.php?controleur=Panier&action=afficherPanier');
        exit;
    }

    /**
     * Retire un produit du panier
     * Paramètre GET : id_produit
     */
    public function supprimerProduit()
    {
        $idProduit = (int)($_GET['id_produit'] ?? 0);

        if ($idProduit > 0 && isset($_SESSION['panier'][$idProduit])) {
            unset($_SESSION['panier'][$idProduit]);
        }

        header('Location: index.php?controleur=Panier&action=afficherPanier');
        exit;
    }

    /**
     * Vide complètement le panier
     */
    public function viderPanier()
    {
        $_SESSION['panier'] = [];
        header('Location: index.php?controleur=Panier&action=afficherPanier');
        exit;
    }
}
?>
