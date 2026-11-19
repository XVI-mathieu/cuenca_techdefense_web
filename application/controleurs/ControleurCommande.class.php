<?php
/** Passage de la commande : choix ou création du client, puis enregistrement du panier en base. */
class ControleurCommande
{
    /** Affiche le formulaire de commande (le panier ne doit pas être vide). */
    public function afficher()
    {
        $this->exigerPanierNonVide();
        $this->afficherFormulaire('');
    }

    /** Valide le formulaire puis enregistre la commande et ses lignes. */
    public function confirmer()
    {
        $panier = $this->exigerPanierNonVide();

        // region Client : existant (liste déroulante) ou nouveau (champs saisis)
        $idClient = (int)($_POST['id_client'] ?? 0);
        if ($idClient > 0) {
            $client = ModeleClient::getById($idClient);
            if (!$client) {
                return $this->afficherFormulaire('Ce client n\'existe pas.');
            }
            $prenom = $client->prenom;
        } else {
            $nouveau = [];
            foreach (['nom', 'prenom', 'rue', 'codePostal', 'ville', 'tel', 'email'] as $champ) {
                $nouveau[$champ] = trim($_POST[$champ] ?? '');
            }
            $erreur = $this->controlerNouveauClient($nouveau);
            if ($erreur !== '') {
                return $this->afficherFormulaire($erreur);
            }
            $idClient = ModeleClient::ajouter($nouveau);
            $prenom   = $nouveau['prenom'];
        }
        // endregion

        // region Commande et lignes de commande
        $idCommande = ModeleCommande::ajouter(date('Y-m-d H:i:s'), $idClient);
        foreach ($panier->getLignes() as $idProduit => $ligne) {
            ModeleCommande::ajouterLigne($idCommande, $idProduit, $ligne['quantite']);
        }
        // endregion

        // Le panier est mémorisé pour la page de confirmation, puis vidé
        VariablesGlobales::$panierCommande = $panier->getLignes();
        VariablesGlobales::$totalPanier    = $panier->getTotal();
        VariablesGlobales::$idCommande     = $idCommande;
        VariablesGlobales::$prenomClient   = $prenom;
        $panier->vider();

        require Chemins::VUES . 'v_commande_confirmee.inc.php';
    }

    /** @return Panier Le panier ; redirige vers l'affichage du panier s'il est vide. */
    private function exigerPanierNonVide()
    {
        $panier = new Panier();
        if ($panier->estVide()) {
            header('Location: index.php?controleur=Panier&action=afficher');
            exit;
        }
        return $panier;
    }

    private function afficherFormulaire($erreur)
    {
        $panier = new Panier();
        VariablesGlobales::$lesLignesPanier = $panier->getLignes();
        VariablesGlobales::$totalPanier     = $panier->getTotal();
        VariablesGlobales::$lesClients      = ModeleClient::getLesTuples();
        VariablesGlobales::$message         = $erreur;
        require Chemins::VUES . 'v_commande.inc.php';
    }

    /**
     * Contrôles côté serveur (ceux du JavaScript peuvent être contournés).
     * @return string Message d'erreur, ou chaîne vide si tout est correct
     */
    private function controlerNouveauClient($c)
    {
        if ($c['nom'] === '' || $c['prenom'] === '' || $c['ville'] === '') {
            return 'Nom, prénom et ville sont obligatoires pour un nouveau client.';
        }
        if (!filter_var($c['email'], FILTER_VALIDATE_EMAIL)) {
            return 'L\'adresse e-mail n\'est pas valide.';
        }
        if (!preg_match('/^\d{5}$/', $c['codePostal'])) {
            return 'Le code postal doit contenir 5 chiffres.';
        }
        return '';
    }
}
?>
