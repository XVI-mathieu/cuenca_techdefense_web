    </div><!-- fin .contenu-principal -->
    <footer>
        <nav id="menu_bas">
            <ul>
                <li><a href="index.php">🏠 Accueil</a></li>
                <li>|</li>
                <li><a href="index.php?controleur=Panier&action=afficher">🛒 Panier</a></li>
                <li>|</li>
                <li><a href="index.php?controleur=Contact&action=afficherContact">✉️ Contact</a></li>
                <li>|</li>
                <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin"><?php echo VariablesGlobales::$loginAdmin === '' ? '🔑 Se connecter' : '⚙️ Administration'; ?></a></li>
            </ul>
        </nav>
        <p>TechDefense — Votre boutique en ligne de confiance &copy; <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>
