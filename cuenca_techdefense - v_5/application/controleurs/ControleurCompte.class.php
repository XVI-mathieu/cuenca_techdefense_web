<?php
/**
 * Création d'un compte client (inscription). Le visiteur renseigne sa fiche (nom, adresse...) et choisit un login
 * et un mot de passe : le modèle crée la fiche client ET le compte de connexion, puis le client est connecté
 * directement et peut commander.
 */
class ControleurCompte
{
    /** Champs de la fiche client demandés à l'inscription */
    const CHAMPS = ['prenom', 'nom', 'email', 'tel', 'rue', 'codePostal', 'ville'];

    /** Longueur minimale du mot de passe */
    const MOT_DE_PASSE_MIN = 6;

    // region Actions

    /** Affiche le formulaire d'inscription (un client déjà connecté est renvoyé vers l'accueil). */
    public function afficherInscription()
    {
        $this->refuserSiConnecte();
        $this->afficherFormulaire('');
    }

    /** Contrôle les données reçues, crée le compte puis connecte le nouveau client. */
    public function inscrire()
    {
        $this->refuserSiConnecte();

        $login     = trim($_POST['login'] ?? '');
        $passe     = $_POST['passe'] ?? '';
        $confirmer = $_POST['passe2'] ?? '';
        $fiche     = [];
        foreach (self::CHAMPS as $champ) {
            $fiche[$champ] = trim($_POST[$champ] ?? '');
        }

        $erreur = $this->controler($login, $passe, $confirmer, $fiche);
        if ($erreur !== '') {
            return $this->afficherFormulaire($erreur);
        }

        // Un champ facultatif laissé vide devient NULL en base
        $fiche['tel']        = $fiche['tel'] === '' ? null : $fiche['tel'];
        $fiche['rue']        = $fiche['rue'] === '' ? null : $fiche['rue'];
        try {
            $idClient = ModeleUtilisateur::inscrireClient($login, $passe, $fiche);
        } catch (PDOException $e) {
            // 1062 : le login (ou l'e-mail) vient d'être pris par quelqu'un d'autre entre le contrôle et l'enregistrement
            $message = (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062)
                ? 'Ce login est déjà utilisé, choisissez-en un autre.'
                : 'Le compte n\'a pas pu être créé : ' . $e->getMessage();
            return $this->afficherFormulaire($message);
        }

        // Le nouveau client est connecté tout de suite (même mécanisme que ControleurAdmin::verifierConnexion)
        session_regenerate_id(true);
        $_SESSION['id_client']     = $idClient;
        $_SESSION['prenom_client'] = $fiche['prenom'];
        $suite = (new Panier())->estVide() ? 'index.php' : 'index.php?controleur=Commande&action=afficher';
        header('Location:' . $suite);
        exit;
    }

    // endregion

    // region Outils

    /** Un client déjà connecté (ou un administrateur) n'a pas besoin de s'inscrire. */
    private function refuserSiConnecte()
    {
        if (isset($_SESSION['id_client']) || isset($_SESSION['login_admin'])) {
            header('Location:index.php');
            exit;
        }
    }

    /** Affiche le formulaire ; les valeurs déjà saisies sont conservées (sauf les mots de passe). */
    private function afficherFormulaire($erreur)
    {
        VariablesGlobales::$message = $erreur;
        VariablesGlobales::$saisie  = $_POST;
        require Chemins::VUES . 'v_inscription.inc.php';
    }

    /**
     * Contrôles côté serveur (ceux du JavaScript peuvent être contournés).
     * @return string Message d'erreur, ou chaîne vide si tout est correct
     */
    private function controler($login, $passe, $confirmer, $f)
    {
        if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $login)) {
            return 'Le login comporte 3 à 30 caractères : lettres, chiffres, point, tiret ou souligné.';
        }
        if (ModeleUtilisateur::loginExiste($login)) {
            return 'Ce login est déjà utilisé, choisissez-en un autre.';
        }
        if (strlen($passe) < self::MOT_DE_PASSE_MIN) {
            return 'Le mot de passe doit comporter au moins ' . self::MOT_DE_PASSE_MIN . ' caractères.';
        }
        if ($passe !== $confirmer) {
            return 'Les deux mots de passe ne sont pas identiques.';
        }
        if ($f['nom'] === '' || $f['prenom'] === '' || $f['ville'] === '') {
            return 'Nom, prénom et ville sont obligatoires.';
        }
        if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) {
            return 'L\'adresse e-mail n\'est pas valide.';
        }
        if (ModeleClient::emailExiste($f['email'])) {
            return 'Cet e-mail est déjà utilisé par un autre client.';
        }
        if (!preg_match('/^\d{5}$/', $f['codePostal'])) {
            return 'Le code postal doit contenir 5 chiffres.';
        }
        if ($f['tel'] !== '' && !preg_match('/^(\+33|0)[1-9]([ .-]?\d{2}){4}$/', $f['tel'])) {
            return 'Le numéro de téléphone n\'est pas valide (ex : 06 12 34 56 78).';
        }
        return '';
    }

    // endregion
}
?>
