<?php
/**
 * Entrées de menu liées au compte :
 *  - visiteur            : « Se connecter » et « Créer un compte » ;
 *  - administrateur      : « Administration » ;
 *  - client connecté     : « Mes commandes » et son prénom avec la déconnexion.
 * Le séparateur « | » n'est visible que dans le pied de page (voir style.css).
 */
?>
<?php if (VariablesGlobales::$loginAdmin !== '') : ?>
    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin">⚙️ Administration</a></li>
<?php elseif (VariablesGlobales::$prenomConnecte !== '') : ?>
    <li><a href="index.php?controleur=Commande&action=mesCommandes">📦 Mes commandes</a></li>
    <li class="separateur-pied">|</li>
    <li><a href="index.php?controleur=Admin&action=seDeconnecter" title="Se déconnecter">👤 <?php echo htmlspecialchars(VariablesGlobales::$prenomConnecte); ?> · Déconnexion</a></li>
<?php else : ?>
    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin">🔑 Se connecter</a></li>
    <li class="separateur-pied">|</li>
    <li><a href="index.php?controleur=Compte&action=afficherInscription">📝 Créer un compte</a></li>
<?php endif; ?>
