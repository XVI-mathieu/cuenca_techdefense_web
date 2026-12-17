<?php
/**
 * Vue : création d'un compte client. Les contrôles JavaScript (validation.js) et la vérification Ajax du login
 * (ajax.js) s'appliquent grâce à la classe « controle » et aux attributs data-controle.
 * Les valeurs saisies sont ré-affichées après une erreur (jamais les mots de passe).
 */
$saisie = VariablesGlobales::$saisie;
$valeur = function ($champ) use ($saisie) {
    return htmlspecialchars($saisie[$champ] ?? '');
};
?>
<section id="inscription">
    <h1>📝 Créer un compte</h1>
    <p class="aide">Un compte client vous permet de passer commande et de suivre vos commandes. Les champs marqués * sont obligatoires.</p>

    <?php if (VariablesGlobales::$message !== '') : ?>
        <p class="message"><?php echo htmlspecialchars(VariablesGlobales::$message); ?></p>
    <?php endif; ?>

    <form class="controle" method="post" action="index.php?controleur=Compte&action=inscrire" novalidate>

        <fieldset>
            <legend>Vos identifiants</legend>

            <label for="login">Login *</label>
            <input type="text" id="login" name="login" data-controle="login" placeholder="3 à 30 caractères"
                   value="<?php echo $valeur('login'); ?>" autocomplete="username">
            <span id="etat-login"></span>
            <br style="clear:both;">

            <label for="passe">Mot de passe *</label>
            <input type="password" id="passe" name="passe" data-controle="mdp" placeholder="6 caractères minimum"
                   autocomplete="new-password">
            <br style="clear:both;">

            <label for="passe2">Confirmation *</label>
            <input type="password" id="passe2" name="passe2" data-controle="confirmation" data-identique="passe"
                   placeholder="Répétez le mot de passe" autocomplete="new-password">
            <br style="clear:both;">
        </fieldset>

        <fieldset>
            <legend>Vos coordonnées</legend>

            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" data-controle="texte" placeholder="Prénom"
                   value="<?php echo $valeur('prenom'); ?>">
            <br style="clear:both;">

            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" data-controle="texte" placeholder="Nom de famille"
                   value="<?php echo $valeur('nom'); ?>">
            <br style="clear:both;">

            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" data-controle="email" placeholder="votre@email.fr"
                   value="<?php echo $valeur('email'); ?>">
            <span id="etat-email"></span>
            <br style="clear:both;">

            <label for="tel">Téléphone</label>
            <input type="text" id="tel" name="tel" data-controle="tel" data-optionnel placeholder="06 12 34 56 78"
                   value="<?php echo $valeur('tel'); ?>">
            <br style="clear:both;">
        </fieldset>

        <fieldset>
            <legend>Adresse de livraison</legend>

            <label for="rue">Rue</label>
            <input type="text" id="rue" name="rue" class="champ-large" placeholder="N° et nom de rue"
                   value="<?php echo $valeur('rue'); ?>">
            <br style="clear:both;">

            <label for="codePostal">Code postal *</label>
            <input type="text" id="codePostal" name="codePostal" data-controle="cp" placeholder="75000"
                   value="<?php echo $valeur('codePostal'); ?>">
            <br style="clear:both;">

            <label for="ville">Ville *</label>
            <input type="text" id="ville" name="ville" data-controle="texte" placeholder="Paris"
                   value="<?php echo $valeur('ville'); ?>">
            <br style="clear:both;">
        </fieldset>

        <fieldset class="sansBordure actions-formulaire">
            <a class="btn btn-contour" href="index.php">← Annuler</a>
            <input type="submit" value="✅ Créer mon compte">
        </fieldset>
    </form>

    <p class="info-livraison">Déjà inscrit ? <a href="index.php?controleur=Admin&action=afficherIndexAdmin">Connectez-vous</a>.
        🔒 Votre mot de passe est enregistré sous forme chiffrée (SHA-1).</p>
</section>
