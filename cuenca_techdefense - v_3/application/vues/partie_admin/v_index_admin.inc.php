<section>
    <div class="titre">
        ⚙️ Administration — TechDefense<br/>
        <small style="font-size:16px;">— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="nb"><?php echo GestionBoutique::getNbProduits(); ?></div>
            <div class="label">Produits</div>
        </div>
        <div class="stat-box">
            <div class="nb"><?php echo GestionBoutique::getNbCategories(); ?></div>
            <div class="label">Catégories</div>
        </div>
        <div class="stat-box">
            <div class="nb"><?php echo GestionBoutique::getNbClients(); ?></div>
            <div class="label">Clients</div>
        </div>
        <div class="stat-box">
            <div class="nb"><?php echo GestionBoutique::getNbFournisseurs(); ?></div>
            <div class="label">Fournisseurs</div>
        </div>
        <div class="stat-box">
            <div class="nb"><?php echo GestionBoutique::getNbCommandes(); ?></div>
            <div class="label">Commandes</div>
        </div>
    </div>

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

    <p><a href="index.php?controleur=Admin&action=seDeconnecter">🚪 Déconnexion (<?php echo htmlspecialchars($_SESSION['login_admin']); ?>)</a></p>
</section>
