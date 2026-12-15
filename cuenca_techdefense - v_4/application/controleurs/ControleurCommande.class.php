<?php
/**
 * Passage de la commande. Par sécurité, seul un CLIENT CONNECTÉ peut commander, et uniquement pour lui-même :
 * le client est toujours celui de la session, jamais un identifiant reçu du formulaire.
 */
class ControleurCommande
{
    /** Champs de la fiche client modifiables depuis le formulaire de commande */
    const CHAMPS = ['nom', 'prenom', 'rue', 'codePostal', 'ville', 'tel', 'email'];

    /** Affiche le formulaire, pré-rempli avec la fiche du client connecté (le panier ne doit pas être vide). */
    public function afficher()
    {
        $idClient = $this->exigerClientConnecte();
        $this->exigerPanierNonVide();
        $this->afficherFormulaire($idClient, '');
    }

    /** Valide le formulaire, met à jour la fiche du client puis enregistre la commande et ses lignes. */
    public function confirmer()
    {
        $idClient = $this->exigerClientConnecte();
        $panier   = $this->exigerPanierNonVide();

        // region Informations du client : contrôles puis mise à jour de sa fiche
        if ($panier->actualiser()) {
            if ($panier->estVide()) {
                header('Location: index.php?controleur=Panier&action=afficher');
                exit;
            }
            return $this->afficherFormulaire($idClient,
                'Un prix a changé ou un produit n\'est plus vendu : vérifiez le récapitulatif puis confirmez.');
        }

        $infos = [];
        foreach (self::CHAMPS as $champ) {
            $infos[$champ] = trim($_POST[$champ] ?? '');
        }
        $erreur = $this->controlerClient($infos, $idClient);
        if ($erreur !== '') {
            return $this->afficherFormulaire($idClient, $erreur);
        }
        ModeleClient::modifier($infos + ['id' => $idClient]);
        // endregion

        // region Commande et lignes de commande
        $idCommande = ModeleCommande::creerAvecLignes(date('Y-m-d H:i:s'), $idClient, $panier->getLignes());
        // endregion

        // Le panier est mémorisé pour la page de confirmation, puis vidé
        VariablesGlobales::$panierCommande = $panier->getLignes();
        VariablesGlobales::$totalPanier    = $panier->getTotal();
        VariablesGlobales::$idCommande     = $idCommande;
        VariablesGlobales::$prenomClient   = $infos['prenom'];
        $panier->vider();

        require Chemins::VUES . 'v_commande_confirmee.inc.php';
    }

    /** @return int Identifiant du client connecté ; sans connexion, redirige vers le formulaire de connexion. */
    private function exigerClientConnecte()
    {
        $idClient = (int)($_SESSION['id_client'] ?? 0);
        if ($idClient === 0) {
            header('Location: index.php?controleur=Admin&action=connecterPourCommander');
            exit;
        }
        return $idClient;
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

    /** Affiche le formulaire : fiche du client en base, remplacée par les valeurs saisies après une erreur. */
    private function afficherFormulaire($idClient, $erreur)
    {
        $client = ModeleClient::getById($idClient);
        foreach (self::CHAMPS as $champ) {
            if (isset($_POST[$champ])) {
                $client->$champ = $_POST[$champ];
            }
        }
        $panier = new Panier();
        VariablesGlobales::$client          = $client;
        VariablesGlobales::$lesLignesPanier = $panier->getLignes();
        VariablesGlobales::$totalPanier     = $panier->getTotal();
        VariablesGlobales::$message         = $erreur;
        require Chemins::VUES . 'v_commande.inc.php';
    }

    /**
     * Contrôles côté serveur (ceux du JavaScript peuvent être contournés).
     * @return string Message d'erreur, ou chaîne vide si tout est correct
     */
    private function controlerClient($c, $idClient)
    {
        if ($c['nom'] === '' || $c['prenom'] === '' || $c['ville'] === '') {
            return 'Nom, prénom et ville sont obligatoires.';
        }
        $longueurs = ['nom' => 30, 'prenom' => 30, 'rue' => 255, 'ville' => 255, 'tel' => 20, 'email' => 50];
        foreach ($longueurs as $champ => $max) {
            if (mb_strlen($c[$champ], 'UTF-8') > $max) {
                return 'Le champ « ' . $champ . ' » dépasse ' . $max . ' caractères.';
            }
        }
        if (!filter_var($c['email'], FILTER_VALIDATE_EMAIL)) {
            return 'L\'adresse e-mail n\'est pas valide.';
        }
        if (ModeleClient::emailExiste($c['email'], $idClient)) {
            return 'Cet e-mail est déjà utilisé par un autre client.';
        }
        if (!preg_match('/^\d{5}$/', $c['codePostal'])) {
            return 'Le code postal doit contenir 5 chiffres.';
        }
        return '';
    }
}
?>
