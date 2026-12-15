<section>
    <div class="titre">Administration — Accès réservé</div>
    <form method="post" action="index.php?controleur=Admin&action=verifierConnexion">
        <fieldset>
            <legend>Identification</legend>
            <label for="login">Votre login :</label>
            <input type="text" name="login" id="login" required /><br/>
            <label for="passe">Votre mot de passe :</label>
            <input type="password" name="passe" id="passe" required /><br/>
            <input type="checkbox" name="connexion_auto" id="connexion_auto" />
            <label for="connexion_auto" class="enligne"> Connexion automatique</label><br/>
            <input type="submit" value="Connexion" />
        </fieldset>
    </form>
</section>
