<?php
class ControleurContact
{
    /**
     * Affiche le formulaire de contact (vierge)
     */
    public function afficherContact()
    {
        VariablesGlobales::$messageContact = '';
        require Chemins::VUES . 'v_contact.inc.php';
    }

    /**
     * Traite l'envoi du formulaire de contact
     * Paramètres POST : nom, email, telephone, sujet, message
     */
    public function envoyerMessage()
    {
        $nom       = trim($_POST['nom']       ?? '');
        $email     = trim($_POST['email']     ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $sujet     = trim($_POST['sujet']     ?? '');
        $message   = trim($_POST['message']   ?? '');

        // Validation basique
        if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
            VariablesGlobales::$erreurContact = 'Remplissez le nom, l\'e-mail, le sujet et le message.';
            // On réaffiche le formulaire avec les données saisies (conservées via $_POST)
            require Chemins::VUES . 'v_contact.inc.php';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            VariablesGlobales::$erreurContact = 'L\'adresse e-mail n\'est pas valide.';
            require Chemins::VUES . 'v_contact.inc.php';
            return;
        }

        // --- Envoi de l'e-mail (décommentez et adaptez si mail() est disponible) ---
        /*
        $destinataire = 'contact@techdefense.fr';
        $sujetMail    = '[TechDefense] ' . htmlspecialchars($sujet) . ' — ' . htmlspecialchars($nom);
        $corps        = "Nom : $nom\nEmail : $email\nTéléphone : $telephone\n\nMessage :\n$message";
        $headers      = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=utf-8";
        mail($destinataire, $sujetMail, $corps, $headers);
        */

        // --- Enregistrement en base (optionnel) ---
        // ModeleContact::enregistrer($nom, $email, $telephone, $sujet, $message);

        VariablesGlobales::$messageContact = 'Votre message a bien été envoyé. Nous vous répondrons sous 24 h ouvrées.';

        // On vide $_POST pour ne pas réafficher les données
        $_POST = [];

        require Chemins::VUES . 'v_contact.inc.php';
    }
}
?>
