<?php
/**
 * Réponses aux requêtes Ajax (appelées par public/js/ajax.js). Chaque action renvoie du JSON.
 * Exemple : index.php?controleur=Ajax&action=suggererProduits&terme=dro
 */
class ControleurAjax
{
    /** Autocomplétion de la recherche : noms des produits contenant le terme saisi. */
    public function suggererProduits()
    {
        $terme = trim($_GET['terme'] ?? '');
        $noms  = [];
        if (strlen($terme) >= 2) {
            foreach (ModeleProduit::rechercher($terme, 8) as $produit) {
                $noms[] = $produit->nom;
            }
        }
        $this->repondre($noms);
    }

    /** Vérifie en direct si un e-mail est déjà utilisé par un AUTRE client (formulaire de commande). */
    public function verifierEmail()
    {
        $this->repondre(['existe' => ModeleClient::emailExiste(trim($_GET['email'] ?? ''), (int)($_SESSION['id_client'] ?? 0))]);
    }

    /** Vérifie en direct si un login est déjà pris (formulaire d'inscription). */
    public function verifierLogin()
    {
        $this->repondre(['existe' => ModeleUtilisateur::loginExiste(trim($_GET['login'] ?? ''))]);
    }

    private function repondre($donnees)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees);
    }
}
?>
