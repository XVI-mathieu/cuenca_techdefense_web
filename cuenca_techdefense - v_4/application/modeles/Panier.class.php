<?php
/**
 * Panier d'achat. Les lignes sont conservées en SESSION : le panier survit au changement de page
 * mais disparaît à la fermeture du navigateur. Chaque ligne : idProduit => [nom, prix, quantite, image].
 */
class Panier
{
    /** Quantité maximale par produit */
    const QUANTITE_MAX = 99;

    /** Crée le panier en session s'il n'existe pas encore. */
    public function __construct()
    {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    // region Actions

    /**
     * Ajoute un produit ; s'il est déjà présent, la quantité est additionnée.
     * @param object $produit  Produit lu en base (id, nom, prix, image)
     * @param int    $quantite Quantité à ajouter (au moins 1)
     */
    public function ajouter($produit, $quantite = 1)
    {
        $id = (int)$produit->id;
        if (!isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id] = [
                'nom' => $produit->nom, 'prix' => (float)$produit->prix, 'image' => $produit->image, 'quantite' => 0,
            ];
        }
        $this->fixerQuantite($id, $_SESSION['panier'][$id]['quantite'] + max(1, (int)$quantite));
    }

    /** Change la quantité d'un produit ; une quantité inférieure à 1 le retire du panier. */
    public function modifierQuantite($idProduit, $quantite)
    {
        if (isset($_SESSION['panier'][(int)$idProduit])) {
            $this->fixerQuantite((int)$idProduit, (int)$quantite);
        }
    }

    /** Retire un produit du panier. */
    public function supprimer($idProduit)
    {
        unset($_SESSION['panier'][(int)$idProduit]);
    }

    /** Vide entièrement le panier. */
    /**
     * Compare le panier au catalogue : retire les produits supprimés et reprend les prix actuels.
     * @return bool true si quelque chose a changé (le client doit revérifier avant de confirmer)
     */
    public function actualiser()
    {
        $modifie = false;
        foreach ($_SESSION['panier'] as $id => $ligne) {
            $produit = ModeleProduit::getById($id);
            if ($produit === false) {
                $this->supprimer($id);
                $modifie = true;
            } elseif (abs((float)$produit->prix - $ligne['prix']) >= 0.005) {
                $_SESSION['panier'][$id]['prix'] = (float)$produit->prix;
                $modifie = true;
            }
        }
        return $modifie;
    }

    public function vider()
    {
        $_SESSION['panier'] = [];
    }

    // endregion

    // region Consultation

    /** @return array Lignes du panier (idProduit => [nom, prix, quantite, image]) */
    public function getLignes()
    {
        return $_SESSION['panier'];
    }

    /** @return float Total du panier en euros */
    public function getTotal()
    {
        $total = 0;
        foreach ($_SESSION['panier'] as $ligne) {
            $total += $ligne['prix'] * $ligne['quantite'];
        }
        return $total;
    }

    /** @return int Nombre d'articles (somme des quantités), affiché sur l'icône du panier */
    public function getNbArticles()
    {
        return array_sum(array_column($_SESSION['panier'], 'quantite'));
    }

    public function estVide()
    {
        return empty($_SESSION['panier']);
    }

    // endregion

    /** Enregistre la quantité en la bornant à QUANTITE_MAX ; moins de 1 = suppression de la ligne. */
    private function fixerQuantite($idProduit, $quantite)
    {
        if ($quantite < 1) {
            $this->supprimer($idProduit);
        } else {
            $_SESSION['panier'][$idProduit]['quantite'] = min($quantite, self::QUANTITE_MAX);
        }
    }
}
?>
