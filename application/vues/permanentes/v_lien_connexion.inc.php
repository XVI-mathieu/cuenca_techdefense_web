<?php
/** Entrée de menu liée à la connexion : « Se connecter », « Administration » (administrateur) ou le prénom du client avec sa déconnexion. */
?>
<?php if (VariablesGlobales::$loginAdmin !== '') : ?>
    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin">⚙️ Administration</a></li>
<?php elseif (VariablesGlobales::$prenomConnecte !== '') : ?>
    <li><a href="index.php?controleur=Admin&action=seDeconnecter" title="Se déconnecter">👤 <?php echo htmlspecialchars(VariablesGlobales::$prenomConnecte); ?> · Déconnexion</a></li>
<?php else : ?>
    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin">🔑 Se connecter</a></li>
<?php endif; ?>
