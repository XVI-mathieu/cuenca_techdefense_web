<section>
    <div class="titre">
        ⚙️ Administration — TechDefense<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <div class="stats">
        <?php foreach (VariablesGlobales::$statistiques as $libelle => $nombre) : ?>
            <div class="stat-box">
                <div class="nb"><?php echo (int)$nombre; ?></div>
                <div class="label"><?php echo htmlspecialchars($libelle); ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <fieldset>
        <legend>Recherche</legend>
        <form method="get" action="index.php">
            <input type="hidden" name="controleur" value="Admin">
            <input type="hidden" name="action" value="afficherRecherche">
            <label for="terme-admin">Commande, produit ou client :</label>
            <input type="search" id="terme-admin" name="terme" placeholder="Mot-clé" required />
            <input type="submit" value="🔍 Rechercher" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Gestion du catalogue</legend>
        <p><a href="index.php?controleur=Admin&action=afficherGestionCategories">📁 Gestion des catégories</a></p>
        <p><a href="index.php?controleur=Admin&action=afficherGestionProduits">📦 Gestion des produits</a></p>
        <p><a href="index.php?controleur=Admin&action=afficherGestionFournisseurs">🏭 Gestion des fournisseurs</a></p>
    </fieldset>

    <fieldset>
        <legend>Gestion des commandes</legend>
        <p><a href="index.php?controleur=Admin&action=afficherGestionClients">👤 Gestion des clients</a></p>
        <p><a href="index.php?controleur=Admin&action=afficherGestionCommandes">🛒 Gestion des commandes</a></p>
    </fieldset>

    <fieldset>
        <legend>Application</legend>
        <p><a href="index.php?controleur=Admin&action=telechargerApplication">💾 Télécharger l'application (ZIP prêt pour l'hébergeur)</a></p>
        <?php $tailleInstallateur = ControleurAdmin::tailleInstallateurMo(); ?>
        <?php if ($tailleInstallateur !== null) : ?>
            <p><a href="index.php?controleur=Admin&action=telechargerInstallateur">🖥️ Installer le Back Office Windows (Setup_TechDefense.exe, <?php echo $tailleInstallateur; ?> Mo)</a><br/>
                <small>Téléchargez le fichier puis double-cliquez dessus pour lancer l'installation.</small></p>
        <?php endif; ?>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=seDeconnecter">🚪 Déconnexion (<?php echo htmlspecialchars($_SESSION['login_admin']); ?>)</a></p>
</section>
