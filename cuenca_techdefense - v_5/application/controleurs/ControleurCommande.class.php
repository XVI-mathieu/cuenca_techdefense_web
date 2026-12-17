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

        // region Validation : commande et lignes de commande en une seule transaction
        try {
            $idCommande = ModeleCommande::enregistrer(date('Y-m-d H:i:s'), $idClient, $panier->getLignes());
        } catch (PDOException $e) {
            // Le TRIGGER de stock a refusé une ligne (quantité > stock) : rien n'est enregistré, le panier est conservé
            $refus = ModelePDO::messageRefusServeur($e);
            if ($refus === null) {
                throw $e;
            }
            return $this->afficherFormulaire($idClient, 'Commande refusée : ' . $refus
                . ' Corrigez les quantités dans votre panier puis validez à nouveau.');
        }
        // endregion

        // Le panier est mémorisé pour la page de confirmation, puis vidé
        VariablesGlobales::$panierCommande = $panier->getLignes();
        VariablesGlobales::$totalPanier    = $panier->getTotal();
        VariablesGlobales::$idCommande     = $idCommande;
        VariablesGlobales::$prenomClient   = $infos['prenom'];
        $panier->vider();

        require Chemins::VUES . 'v_commande_confirmee.inc.php';
    }

    /** Liste des commandes du client connecté (procédure stockée sp_commandes_client). */
    public function mesCommandes()
    {
        $idClient = $this->exigerClientConnecte();
        VariablesGlobales::$lesCommandes = ModeleCommande::getDuClient($idClient);
        require Chemins::VUES . 'v_mes_commandes.inc.php';
    }

    /** Détail d'une commande du client connecté (paramètre : idCommande). Les commandes des autres sont inaccessibles. */
    public function detail()
    {
        $idClient  = $this->exigerClientConnecte();
        $commande  = ModeleCommande::getAvecClient($_GET['idCommande'] ?? 0);
        if ($commande === false || (int)$commande->idClient !== $idClient) {
            header('Location: index.php?controleur=Commande&action=mesCommandes');
            exit;
        }
        VariablesGlobales::$commande       = $commande;
        VariablesGlobales::$lignesCommande = ModeleCommande::getLignes($commande->id);
        VariablesGlobales::$detailAdmin    = false;
        VariablesGlobales::$lienRetour     = 'index.php?controleur=Commande&action=mesCommandes';
        require Chemins::VUES . 'v_detail_commande.inc.php';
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
