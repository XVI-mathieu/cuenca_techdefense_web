<!DOCTYPE html>
<html lang="fr">
<head>
    <title>TechDefense — Votre boutique en ligne</title>
    <meta http-equiv="Content-Language" content="fr">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo Chemins::STYLES . 'style.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo Chemins::STYLES . 'styleform.css'; ?>" rel="stylesheet" type="text/css">
    <!-- JavaScript : contrôles de saisie des formulaires et Ajax (autocomplétion, vérification d'e-mail) -->
    <script src="<?php echo Chemins::JS . 'validation.js'; ?>" defer></script>
    <script src="<?php echo Chemins::JS . 'ajax.js'; ?>" defer></script>
</head>
<body>


    <header>
        <div class="header-inner">
            <a href="index.php">
                <img src="<?php echo Chemins::IMAGES . 'logo.png'; ?>" alt="TechDefense"
                     title="Accueil" onerror="this.style.display='none'"/>
            </a>
            <h1>
                🛡️ TechDefense
                <span>Boutique en ligne · France</span>
            </h1>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav id="menu_haut">
                <ul>
                    <li><a href="index.php">🏠 Accueil</a></li>
                    <li><a href="index.php?controleur=Panier&action=afficher">🛒 Panier
                        <?php if (VariablesGlobales::$nbArticlesPanier > 0) : ?>
                            <span class="pastille-panier"><?php echo VariablesGlobales::$nbArticlesPanier; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="index.php?controleur=Contact&action=afficherContact">✉️ Contact</a></li>
                    <?php require Chemins::VUES_PERMANENTES . 'v_lien_connexion.inc.php'; ?>
                </ul>
            </nav>
        </div>
    </header>
    <div class="contenu-principal">

<script>
(function() {
    var btn = document.getElementById('burgerBtn');
    var nav = document.getElementById('menu_haut');
    if (!btn || !nav) return;
    btn.addEventListener('click', function() {
        var ouvert = nav.classList.toggle('ouvert');
        btn.classList.toggle('ouvert', ouvert);
        btn.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
    // Fermer en cliquant ailleurs
    document.addEventListener('click', function(e) {
        if (!btn.contains(e.target) && !nav.contains(e.target)) {
            nav.classList.remove('ouvert');
            btn.classList.remove('ouvert');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
    // Fermer après clic sur un lien
    nav.querySelectorAll('a').forEach(function(a) {
        a.addEventListener('click', function() {
            nav.classList.remove('ouvert');
            btn.classList.remove('ouvert');
            btn.setAttribute('aria-expanded', 'false');
        });
    });
})();
</script>
