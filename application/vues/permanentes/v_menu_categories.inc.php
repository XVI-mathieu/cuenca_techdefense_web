    <nav id="menu_gauche">
        <h1>🔍 Rechercher</h1>
        <!-- Autocomplétion Ajax : ajax.js remplit la liste « suggestions » pendant la frappe -->
        <form id="form-recherche" method="get" action="index.php">
            <input type="hidden" name="controleur" value="Produit">
            <input type="hidden" name="action" value="rechercher">
            <input type="search" name="terme" id="terme-recherche" list="suggestions"
                   placeholder="Nom d'un produit" autocomplete="off" required>
            <datalist id="suggestions"></datalist>
        </form>

        <h1>📂 Catégories</h1>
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
