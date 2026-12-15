    <nav id="menu_gauche">
        <h1>🔍 Catégories</h1>
        <ul>
            <?php foreach (VariablesGlobales::$lesCategories as $uneCategorie) : ?>
                <li>
                    <a href="index.php?controleur=Produit&action=afficher&categorie=<?php echo urlencode($uneCategorie->libelle); ?>">
                        <?php echo htmlspecialchars($uneCategorie->libelle); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
