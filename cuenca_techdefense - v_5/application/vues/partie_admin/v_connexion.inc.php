<section>
    <div class="titre">Connexion — Administrateurs et clients</div>

    <?php if (VariablesGlobales::$message !== '') : ?>
        <p class="message"><?php echo htmlspecialchars(VariablesGlobales::$message); ?></p>
    <?php endif; ?>

    <form class="controle" method="post" action="index.php?controleur=Admin&action=verifierConnexion" novalidate>
        <fieldset>
            <legend>Identification</legend>
            <label for="login">Votre login :</label>
            <input type="text" name="login" id="login" data-controle="texte"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$loginMemorise); ?>" /><br/>
            <label for="passe">Votre mot de passe :</label>
            <input type="password" name="passe" id="passe" data-controle="texte" /><br/>
            <input type="checkbox" name="memoriser_login" id="memoriser_login"
                   <?php echo VariablesGlobales::$loginMemorise !== '' ? 'checked' : ''; ?> />
            <label for="memoriser_login" class="enligne"> Mémoriser mon login (cookie 30 jours)</label><br/>
            <input type="submit" value="Connexion" />
        </fieldset>
    </form>

    <p class="info-livraison">Pas encore de compte ? <a href="index.php?controleur=Compte&action=afficherInscription">📝 Créer un compte client</a></p>
</section>
