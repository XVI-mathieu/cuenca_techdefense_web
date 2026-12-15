<!DOCTYPE html>
<html lang="fr">
<head>
    <title>TechDefense — Votre boutique en ligne</title>
    <meta http-equiv="Content-Language" content="fr">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width">
    <link href="<?php echo Chemins::STYLES . 'style.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo Chemins::STYLES . 'styleform.css'; ?>" rel="stylesheet" type="text/css">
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
            <nav id="menu_haut">
                <ul>
                    <li><a href="index.php">🏠 Accueil</a></li>
                    <li><a href="index.php?controleur=Panier&action=afficherPanier">🛒 Panier
                        <?php if (!empty($_SESSION['panier'])) : ?>
                            <span style="
                                background:var(--rouge); color:var(--blanc);
                                font-size:10px; font-weight:700;
                                padding:1px 6px; border-radius:10px;
                                vertical-align:middle; margin-left:3px;
                            "><?php echo array_sum(array_column($_SESSION['panier'], 'quantite')); ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="index.php?controleur=Contact&action=afficherContact">✉️ Contact</a></li>
                    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin">⚙️ Administration</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="contenu-principal">
