<?php
/**
 * Vue : Page d'accueil de TechDefense
 * Affiche la bannière, le héros et les statistiques de la boutique.
 */
?>
<section id="accueil">

    <!-- Bannière principale -->
    <div class="hero-banner">
        <img src="public/images/banner.jpg"
             alt="TechDefense — Technologies de Défense & Sécurité"
             onerror="this.style.display='none'">
        <div class="hero-overlay">
            <h1 class="hero-titre">🛡️ TechDefense</h1>
            <p class="hero-sous-titre">Technologies de Défense, Cybersécurité &amp; Innovation Tactique</p>
            <a href="index.php?controleur=Produit&action=afficher&categorie=Drones"
               class="hero-cta">Découvrir nos produits →</a>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="home-stats">
        <div class="home-stat">
            <span class="home-stat-nb"><?php echo GestionBoutique::getNbProduits(); ?></span>
            <span class="home-stat-label">Produits</span>
        </div>
        <div class="home-stat">
            <span class="home-stat-nb"><?php echo GestionBoutique::getNbCategories(); ?></span>
            <span class="home-stat-label">Catégories</span>
        </div>
        <div class="home-stat">
            <span class="home-stat-nb">🔒</span>
            <span class="home-stat-label">Paiement sécurisé</span>
        </div>
        <div class="home-stat">
            <span class="home-stat-nb">🚀</span>
            <span class="home-stat-label">Livraison rapide</span>
        </div>
    </div>

    <!-- Message de navigation -->
    <div class="home-tip">
        💡 Cliquez sur une catégorie dans le menu de gauche pour afficher les produits correspondants.
    </div>

    <!-- Catégories visuelles -->
    <h2 style="margin:28px 0 16px; font-family:'Playfair Display',serif; color:var(--bleu);">Nos catégories</h2>
    <div class="categorie-grid">
        <?php foreach (VariablesGlobales::$lesCategories as $cat) : ?>
            <a class="cat-card" href="index.php?controleur=Produit&action=afficher&categorie=<?php echo urlencode($cat->libelle); ?>">
                <span class="cat-icon">
                    <?php
                        $icons = [
                            'Drones'         => '🚁',
                            'Cyber & IA'     => '🔐',
                            'Vision & Optique'=> '👁️',
                            'Protection'     => '🛡️',
                            'Comm. Tactique' => '📡',
                            'Robotique'      => '🤖',
                            'Énergie'        => '⚡',
                            'Civil Pro'      => '🏭',
                        ];
                        echo $icons[$cat->libelle] ?? '📦';
                    ?>
                </span>
                <span class="cat-label"><?php echo htmlspecialchars($cat->libelle); ?></span>
            </a>
        <?php endforeach; ?>
    </div>

</section>
