<?php
class ControleurCommande
{
    /**
     * Affiche le formulaire de passage de commande avec la liste des clients
     */
    public function passerCommande()
    {
        if (empty($_SESSION['panier'])) {
            header('Location: index.php?controleur=Panier&action=afficherPanier');
            exit;
        }

        VariablesGlobales::$lesClients = GestionBoutique::getLesClients();
        VariablesGlobales::$message    = '';
        require Chemins::VUES . 'v_commande.inc.php';
    }

    /**
     * Valide et enregistre la commande en base de données
     */
    public function confirmerCommande()
    {
        if (empty($_SESSION['panier'])) {
            header('Location: index.php?controleur=Panier&action=afficherPanier');
            exit;
        }

        $idClient = (int)($_POST['id_client'] ?? 0);

        // Si aucun client existant sélectionné, on tente de créer un nouveau client
        if ($idClient === 0) {
            $prenom     = trim($_POST['prenom']     ?? '');
            $nom        = trim($_POST['nom']        ?? '');
            $email      = trim($_POST['email']      ?? '');
            $tel        = trim($_POST['tel']        ?? '');
            $rue        = trim($_POST['rue']        ?? '');
            $codePostal = trim($_POST['codePostal'] ?? '');
            $ville      = trim($_POST['ville']      ?? '');

            if (empty($prenom) || empty($nom) || empty($ville)) {
                // Données insuffisantes — retour au formulaire
                VariablesGlobales::$lesClients = GestionBoutique::getLesClients();
                VariablesGlobales::$message    = '';
                require Chemins::VUES . 'v_commande.inc.php';
                return;
            }

            GestionBoutique::ajouterClient($nom, $prenom, $rue, $codePostal, $ville, $tel, $email);
            $idClient   = GestionBoutique::getDernierIdClient();
            $prenomAff  = $prenom;
        } else {
            $client    = GestionBoutique::getClientById($idClient);
            $prenomAff = $client ? $client->prenom : 'Client';
        }

        // Créer la commande
        $date = date('Y-m-d H:i:s');
        GestionBoutique::ajouterCommande($date, $idClient);
        $idCommande = GestionBoutique::getDerniereIdCommande();

        // Enregistrer les lignes de commande
        foreach ($_SESSION['panier'] as $idProduit => $ligne) {
            GestionBoutique::ajouterLigneCommande($idCommande, (int)$idProduit, (int)$ligne['quantite']);
        }

        // Sauvegarder le panier pour la vue de confirmation, puis vider
        VariablesGlobales::$panierCommande = $_SESSION['panier'];
        VariablesGlobales::$idCommande     = $idCommande;
        VariablesGlobales::$prenomClient   = $prenomAff;

        $_SESSION['panier'] = [];

        require Chemins::VUES . 'v_commande_confirmee.inc.php';
    }
}
?>
