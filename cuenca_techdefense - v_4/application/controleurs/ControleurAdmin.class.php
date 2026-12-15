<?php
/**
 * Connexion (session + cookie) des administrateurs ET des clients, puis gestion des catégories, produits,
 * fournisseurs, clients et commandes (ajout / modification / suppression).
 * Chaque action de gestion commence par verifierAdmin() : sans connexion, l'accès est refusé.
 */
class ControleurAdmin
{
    /** Nombre d'échecs de connexion autorisés par session */
    const MAX_ECHECS = 5;

    /** Durée de mémorisation du login dans le cookie : 30 jours */
    const DUREE_COOKIE = 2592000;

    // region Connexion, session et cookie

    /** Page d'accueil de l'administration, ou formulaire de connexion si aucun administrateur n'est connecté. */
    public function afficherIndexAdmin()
    {
        if (!isset($_SESSION['login_admin'])) {
            return $this->afficherConnexion(isset($_SESSION['id_client']) ? 'Cette page est réservée aux administrateurs.' : '');
        }
        VariablesGlobales::$statistiques = [
            'Produits'     => ModeleProduit::getNb(),
            'Catégories'   => ModeleCategorie::getNb(),
            'Clients'      => ModeleClient::getNb(),
            'Fournisseurs' => ModeleFournisseur::getNb(),
            'Commandes'    => ModeleCommande::getNb(),
        ];
        require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
    }

    /** Formulaire de connexion proposé à un visiteur qui veut commander sans être connecté. */
    public function connecterPourCommander()
    {
        $this->afficherConnexion('Connectez-vous avec votre compte client pour passer commande.');
    }

    /** Contrôle le login / mot de passe reçus du formulaire. */
    public function verifierConnexion()
    {
        if (($_SESSION['echecs_connexion'] ?? 0) >= self::MAX_ECHECS) {
            return $this->refuserAcces('Trop de tentatives : fermez le navigateur puis réessayez.');
        }

        $login  = trim($_POST['login'] ?? '');
        $compte = ModeleUtilisateur::authentifier($login, $_POST['passe'] ?? '');
        if ($compte === false) {
            $_SESSION['echecs_connexion'] = ($_SESSION['echecs_connexion'] ?? 0) + 1;
            return $this->refuserAcces('Login ou mot de passe incorrect.');
        }

        session_regenerate_id(true);   // nouvel identifiant de session : protège du vol de session
        // on repart d'une session sans rôle : pas de cumul administrateur + client
        unset($_SESSION['echecs_connexion'], $_SESSION['login_admin'], $_SESSION['id_client'], $_SESSION['prenom_client']);
        $this->memoriserLogin($login, isset($_POST['memoriser_login']));

        // Un compte client (typeCompte = client) peut commander ; un employé administrateur accède à la gestion
        if ($compte->typeCompte === 'client' && $compte->idClient !== null) {
            $client = ModeleClient::getById($compte->idClient);
            $_SESSION['id_client']     = (int)$compte->idClient;
            $_SESSION['prenom_client'] = $client->prenom;
            $suite = (new Panier())->estVide() ? 'index.php' : 'index.php?controleur=Commande&action=afficher';
        } elseif ($compte->isAdmin == 1) {
            $_SESSION['login_admin'] = $login;
            $suite = 'index.php?controleur=Admin&action=afficherIndexAdmin';
        } else {
            return $this->refuserAcces('Ce compte n\'a pas accès au site.');
        }
        // Redirection : la page suivante affiche le bon menu et un F5 ne renvoie pas le formulaire
        header('Location:' . $suite);
        exit;
    }

    /** Détruit la session (administrateur ou client) ; le cookie du login mémorisé est conservé (c'est son rôle). */
    public function seDeconnecter()
    {
        $_SESSION = [];
        session_destroy();
        setcookie(session_name(), '', time() - 3600, '/');
        header('Location:index.php');
        exit;
    }

    private function afficherConnexion($message)
    {
        VariablesGlobales::$message       = $message;
        VariablesGlobales::$loginMemorise = $_COOKIE['login_memorise'] ?? '';
        require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
    }

    private function refuserAcces($message)
    {
        VariablesGlobales::$message = $message;
        require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
    }

    /** Écrit (ou efface) le cookie qui pré-remplit le login à la prochaine visite. */
    private function memoriserLogin($login, $memoriser)
    {
        setcookie('login_memorise', $memoriser ? $login : '', [
            'expires'  => $memoriser ? time() + self::DUREE_COOKIE : time() - 3600,
            'path'     => '/',
            'httponly' => true,      // illisible depuis JavaScript
            'samesite' => 'Lax',
        ]);
    }

    /** Interrompt l'action si l'utilisateur n'est pas connecté. */
    private function verifierAdmin()
    {
        if (!isset($_SESSION['login_admin'])) {
            $this->afficherConnexion('Accès réservé aux administrateurs : identifiez-vous.');
            require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
            exit;
        }
        // un autre site ne doit pas pouvoir déclencher une écriture avec la session de l'administrateur (CSRF)
        if (preg_match('/^(ajouter|modifier|supprimer)/i', $_REQUEST['action'] ?? '')
            && ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') {
            throw new InvalidArgumentException('Demande refusée : elle ne provient pas de ce site.');
        }
    }

    // endregion

    // region Catégories

    public function afficherGestionCategories()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesCategories = ModeleCategorie::getLesTuples();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }

    public function ajouterCategorie()
    {
        $this->verifierAdmin();
        ModeleCategorie::ajouter($this->libelleCategorie());
        $this->retourVers('GestionCategories');
    }

    public function modifierCategorie()
    {
        $this->verifierAdmin();
        ModeleCategorie::modifier($_POST['idCateg'] ?? 0, $this->libelleCategorie());
        $this->retourVers('GestionCategories');
    }

    public function supprimerCategorie()
    {
        $this->verifierAdmin();
        ModeleCategorie::supprimer($_GET['idCateg']);
        $this->retourVers('GestionCategories');
    }

    // endregion

    // region Produits

    public function afficherGestionProduits()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesProduits     = ModeleProduit::getLesProduitsComplets();
        VariablesGlobales::$lesCategories   = ModeleCategorie::getLesTuples();
        VariablesGlobales::$lesFournisseurs = ModeleFournisseur::getLesTuples();
        VariablesGlobales::$historiquePrix  = ModeleProduit::getHistoriquePrix();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }

    public function ajouterProduit()
    {
        $this->verifierAdmin();
        ModeleProduit::ajouter($this->champsProduit());
        $this->retourVers('GestionProduits');
    }

    public function modifierProduit()
    {
        $this->verifierAdmin();
        ModeleProduit::modifier($this->champsProduit() + ['id' => (int)$_POST['idProduit']]);
        $this->retourVers('GestionProduits');
    }

    public function supprimerProduit()
    {
        $this->verifierAdmin();
        ModeleProduit::supprimer($_GET['idProduit']);
        $this->retourVers('GestionProduits');
    }

    private function champsProduit()
    {
        $p = $this->champsPost(['nom' => 'nomProduit', 'description' => 'descProduit', 'prix' => 'prixProduit',
            'image' => 'imageProduit', 'idCategorie' => 'idCateg', 'idFournisseur' => 'idFourn']);
        $this->exiger($p['nom'] !== null, 'Le nom du produit est obligatoire.');
        $this->limiter($p, ['nom' => 50, 'description' => 100, 'image' => 100]);
        $p['prix'] = str_replace(',', '.', (string)$p['prix']);   // « 129,90 » et « 129.90 » acceptés
        $this->exiger(preg_match('/^\d{1,6}(\.\d{1,2})?$/', $p['prix']) === 1,
            'Prix invalide (ex : 129,90), inférieur à 1 000 000.');
        $this->exiger($p['image'] === null || preg_match('#[/\\\\]#', $p['image']) === 0,
            'Image : indiquez seulement le nom du fichier (ex : image.jpg).');
        return $p;
    }

    private function libelleCategorie()
    {
        $libelle = trim($_POST['libelleCateg'] ?? '');
        $this->exiger($libelle !== '' && mb_strlen($libelle, 'UTF-8') <= 20, 'Libellé obligatoire (20 caractères maximum).');
        return $libelle;
    }

    /** Refuse la saisie (message affiché par index.php) si la condition est fausse. */
    private function exiger($condition, $message)
    {
        if (!$condition) {
            throw new InvalidArgumentException($message);
        }
    }

    private function limiter($champs, $longueurs)
    {
        foreach ($longueurs as $champ => $max) {
            $this->exiger(mb_strlen((string)($champs[$champ] ?? ''), 'UTF-8') <= $max,
                'Le champ « ' . $champ . ' » dépasse ' . $max . ' caractères.');
        }
    }

    // endregion

    // region Clients

    public function afficherGestionClients()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesClients = ModeleClient::getLesTuples();
        require Chemins::VUES_ADMIN . 'v_gestion_clients.inc.php';
    }

    public function ajouterClient()
    {
        $this->verifierAdmin();
        ModeleClient::ajouter($this->champsPersonne(['nom', 'prenom']));
        $this->retourVers('GestionClients');
    }

    public function modifierClient()
    {
        $this->verifierAdmin();
        ModeleClient::modifier($this->champsPersonne(['nom', 'prenom']) + ['id' => (int)$_POST['idClient']]);
        $this->retourVers('GestionClients');
    }

    public function supprimerClient()
    {
        $this->verifierAdmin();
        ModeleClient::supprimer($_GET['idClient']);
        $this->retourVers('GestionClients');
    }

    // endregion

    // region Fournisseurs

    public function afficherGestionFournisseurs()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesFournisseurs = ModeleFournisseur::getLesTuples();
        require Chemins::VUES_ADMIN . 'v_gestion_fournisseurs.inc.php';
    }

    public function ajouterFournisseur()
    {
        $this->verifierAdmin();
        ModeleFournisseur::ajouter($this->champsPersonne(['nom']));
        $this->retourVers('GestionFournisseurs');
    }

    public function modifierFournisseur()
    {
        $this->verifierAdmin();
        ModeleFournisseur::modifier($this->champsPersonne(['nom']) + ['id' => (int)$_POST['idFourn']]);
        $this->retourVers('GestionFournisseurs');
    }

    public function supprimerFournisseur()
    {
        $this->verifierAdmin();
        ModeleFournisseur::supprimer($_GET['idFourn']);
        $this->retourVers('GestionFournisseurs');
    }

    // endregion

    // region Commandes

    /** Toutes les commandes, ou celles d'un client si idClient est fourni (procédure stockée). */
    public function afficherGestionCommandes()
    {
        $this->verifierAdmin();
        $idClient = (int)($_GET['idClient'] ?? 0);
        VariablesGlobales::$lesCommandes = $idClient > 0
            ? ModeleCommande::getDuClient($idClient)
            : ModeleCommande::getLesCommandesCompletes();
        VariablesGlobales::$lesClients = ModeleClient::getLesTuples();
        require Chemins::VUES_ADMIN . 'v_gestion_commandes.inc.php';
    }

    public function ajouterCommande()
    {
        $this->verifierAdmin();
        $date  = trim($_POST['dateCommande'] ?? '');
        $jour  = DateTime::createFromFormat('!Y-m-d', $date);
        $this->exiger($jour !== false && $jour->format('Y-m-d') === $date, 'Date invalide : format AAAA-MM-JJ (ex : 2026-06-15).');
        ModeleCommande::ajouter($date, $_POST['idClient'] ?? 0);
        $this->retourVers('GestionCommandes');
    }

    public function supprimerCommande()
    {
        $this->verifierAdmin();
        ModeleCommande::supprimer($_GET['idCommande']);
        $this->retourVers('GestionCommandes');
    }

    // endregion

    // region Téléchargement de l'application

    /**
     * true  : le ZIP contient configs/config.local.php (identifiants MySQL de l'hébergement),
     *         il fonctionne donc tel quel une fois dézippé sur l'hébergeur ;
     * false : ce fichier est exclu (à recréer à partir de config.local.php.example).
     * Le ZIP contient alors un mot de passe : ne jamais le publier (GitHub, mail...).
     */
    const INCLURE_CONFIG_LOCALE = true;

    /** Dossiers jamais placés dans le ZIP */
    const EXCLUS_ZIP = ['.git', '.vscode', '.idea', 'node_modules'];

    /** Extensions déjà compressées : stockées telles quelles dans le ZIP (plus rapide) */
    const EXTENSIONS_STOCKEES = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'glb', 'mp4'];

    /** Installateur de l'application Windows (Back Office), servi uniquement aux administrateurs. */
    const INSTALLATEUR = 'installateur/Setup_TechDefense.exe';

    /** Chemin complet de l'installateur sur le serveur. */
    private static function cheminInstallateur()
    {
        return realpath(__DIR__ . '/../..') . '/' . self::INSTALLATEUR;
    }

    /** Taille de l'installateur en Mo, ou null s'il n'est pas déposé sur le serveur (sert à afficher le lien). */
    public static function tailleInstallateurMo()
    {
        $chemin = self::cheminInstallateur();
        return is_file($chemin) ? round(filesize($chemin) / 1048576, 1) : null;
    }

    /**
     * Envoie Setup_TechDefense.exe au navigateur. Le dossier installateur/ est fermé par un .htaccess :
     * le fichier n'est donc accessible qu'ici, après le contrôle de connexion.
     */
    public function telechargerInstallateur()
    {
        $this->verifierAdmin();
        session_write_close();

        $chemin = self::cheminInstallateur();
        if (!is_file($chemin)) {
            return $this->erreurTelechargement("L'installateur n'est pas présent sur le serveur (dossier installateur/).");
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($chemin) . '"');
        header('Content-Length: ' . filesize($chemin));
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        readfile($chemin);
        exit;
    }

    /** Télécharge l'application complète en ZIP, prête à être déposée sur l'hébergeur. */
    public function telechargerApplication()
    {
        $this->verifierAdmin();
        session_write_close();                 // libère la session pendant la création du ZIP
        @set_time_limit(300);

        if (!class_exists('ZipArchive')) {
            return $this->erreurTelechargement("L'extension PHP « zip » n'est pas activée sur ce serveur.");
        }
        $racine     = realpath(__DIR__ . '/../..');     // dossier qui contient index.php
        $fichierZip = tempnam(sys_get_temp_dir(), 'tdzip');
        $zip        = new ZipArchive();
        if ($racine === false || $fichierZip === false
            || $zip->open($fichierZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return $this->erreurTelechargement("Impossible de créer l'archive temporaire sur le serveur.");
        }

        $parcours = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY);
        foreach ($parcours as $fichier) {
            if (!$fichier->isFile()) {
                continue;
            }
            $chemin = str_replace('\\', '/', substr($fichier->getPathname(), strlen($racine) + 1));
            if ($this->exclureDuZip($chemin)) {
                continue;
            }
            $zip->addFile($fichier->getPathname(), $chemin);
            if (in_array(strtolower($fichier->getExtension()), self::EXTENSIONS_STOCKEES, true)) {
                $zip->setCompressionName($chemin, ZipArchive::CM_STORE);
            }
        }
        $zip->addFromString('LISEZ-MOI-HEBERGEMENT.txt', $this->texteLisezMoi());

        if (!$zip->close()) {
            @unlink($fichierZip);
            return $this->erreurTelechargement("La création de l'archive a échoué (espace disque ou droits insuffisants).");
        }

        // On jette l'entête HTML déjà placé dans le tampon : seul le fichier ZIP doit être envoyé
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="techdefense_' . date('Ymd_His') . '.zip"');
        header('Content-Length: ' . filesize($fichierZip));
        header('Cache-Control: private, no-store');
        readfile($fichierZip);
        unlink($fichierZip);
        exit;
    }

    /** Vrai si le fichier (chemin relatif, séparateur « / ») ne doit pas figurer dans le ZIP. */
    private function exclureDuZip($chemin)
    {
        foreach (explode('/', $chemin) as $partie) {
            if (in_array($partie, self::EXCLUS_ZIP, true)) {
                return true;
            }
        }
        if (in_array(strtolower(substr($chemin, -4)), ['.zip', '.exe'], true)) {
            return true;                       // ni archive dans l'archive, ni installateur Windows (déposé à part)
        }
        if ($chemin === 'configs/config.local.php') {
            return !self::INCLURE_CONFIG_LOCALE;
        }
        return false;
    }

    private function erreurTelechargement($message)
    {
        echo '<section><div class="titre">Téléchargement impossible</div><p>'
            . htmlspecialchars($message)
            . '</p><p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">← Retour à l\'administration</a></p></section>';
    }

    /** Mode d'emploi placé à la racine du ZIP. */
    private function texteLisezMoi()
    {
        $config = self::INCLURE_CONFIG_LOCALE
            ? "configs/config.local.php est inclus : il contient les identifiants MySQL de l'hebergement.\r\n"
              . "   Ne partagez pas cette archive (mot de passe en clair dedans). Adaptez-le si la base change."
            : "configs/config.local.php n'est pas inclus : copiez configs/config.local.php.example en\r\n"
              . "   configs/config.local.php puis renseignez serveur, base, utilisateur et mot de passe MySQL.";
        return "TECHDEFENSE - application web (archive generee le " . date('d/m/Y H:i') . ")\r\n"
            . "==============================================================\r\n\r\n"
            . "1. Hostinger > Gestionnaire de fichiers (ou FTP) > public_html/ (ou un sous-dossier).\r\n"
            . "   Envoyez ce ZIP puis extrayez-le : index.php doit se trouver a la racine du site.\r\n\r\n"
            . "2. Identifiants MySQL :\r\n   " . $config . "\r\n\r\n"
            . "3. Base de donnees : si la base est vide, dans phpMyAdmin > onglet Importer, importez dans cet ordre :\r\n"
            . "   configs/cuenca_techdefense.sql, puis hostinger_1_table_fonction_procedures.sql,\r\n"
            . "   puis hostinger_2_triggers.sql.\r\n"
            . "   ATTENTION : cuenca_techdefense.sql supprime et recree les tables (les donnees actuelles sont perdues).\r\n\r\n"
            . "4. Prerequis : PHP 7.3 ou plus avec les extensions pdo_mysql et zip.\r\n\r\n"
            . "5. Installateur Windows : le fichier .exe n'est pas dans ce ZIP (trop lourd). Envoyez Setup_TechDefense.exe\r\n"
            . "   dans le dossier installateur/ du site : le lien de telechargement de l'administration apparait alors.\r\n"
            . "   Le fichier installateur/.htaccess (present dans ce ZIP) bloque l'acces direct a l'exe.\r\n";
    }

    // endregion

    // region Outils

    /**
     * Récupère des champs POST dont le nom du formulaire diffère du nom de colonne.
     * Un champ laissé vide devient NULL en base (utile pour le code postal, une colonne numérique).
     * @param array $correspondance ['colonne' => 'nomChampFormulaire']
     */
    private function champsPost($correspondance)
    {
        $champs = [];
        foreach ($correspondance as $colonne => $nomChamp) {
            $valeur = trim($_POST[$nomChamp] ?? '');
            $champs[$colonne] = ($valeur === '') ? null : $valeur;
        }
        return $champs;
    }

    /** Champs communs aux clients et aux fournisseurs (les champs propres sont ajoutés avec $propres). */
    private function champsPersonne($propres)
    {
        $noms = array_merge($propres, ['rue', 'codePostal', 'ville', 'tel', 'email']);
        $champs = $this->champsPost(array_combine($noms, $noms));
        foreach ($propres as $obligatoire) {
            $this->exiger($champs[$obligatoire] !== null, 'Le champ « ' . $obligatoire . ' » est obligatoire.');
        }
        $this->limiter($champs, ['nom' => 30, 'prenom' => 30, 'rue' => 255, 'ville' => 255, 'tel' => 20, 'email' => 50]);
        $this->exiger($champs['codePostal'] === null || preg_match('/^\d{5}$/', $champs['codePostal']) === 1,
            'Le code postal doit contenir 5 chiffres.');
        $this->exiger($champs['email'] === null || filter_var($champs['email'], FILTER_VALIDATE_EMAIL) !== false,
            'L\'adresse e-mail n\'est pas valide.');
        return $champs;
    }

    /** Redirige vers une page de gestion (évite de renvoyer le formulaire en actualisant). */
    private function retourVers($page)
    {
        header('Location:index.php?controleur=Admin&action=afficher' . $page);
        exit;
    }

    // endregion
}
?>
