<section>
    <div class="titre">
        🏭 Gestion des fournisseurs<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Ajouter un fournisseur</legend>
        <form class="controle" novalidate method="post" action="index.php?controleur=Admin&action=ajouterFournisseur">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" data-controle="texte" placeholder="Société XYZ" required /><br/>
            <label for="rue">Rue :</label>
            <input type="text" name="rue" id="rue" placeholder="10 avenue de la Tech" /><br/>
            <label for="codePostal">Code postal :</label>
            <input type="text" name="codePostal" id="codePostal" data-controle="cp" data-optionnel placeholder="69000" /><br/>
            <label for="ville">Ville :</label>
            <input type="text" name="ville" id="ville" placeholder="Lyon" /><br/>
            <label for="tel">Téléphone :</label>
            <input type="text" name="tel" id="tel" data-controle="tel" data-optionnel placeholder="0400000000" /><br/>
            <label for="email">Email :</label>
            <input type="text" data-controle="email" data-optionnel name="email" id="email" placeholder="contact@xyz.com" /><br/>
            <input type="submit" value="Ajouter le fournisseur" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Liste des fournisseurs (<?php echo count(VariablesGlobales::$lesFournisseurs); ?>)</legend>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Nom</th><th>Rue</th><th>CP</th>
                    <th>Ville</th><th>Tél</th><th>Email</th>
                    <th>Modifier</th><th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesFournisseurs as $unFourn) : ?>
                <tr>
                    <td><?php echo $unFourn->id; ?></td>
                    <form method="post" action="index.php?controleur=Admin&action=modifierFournisseur">
                        <input type="hidden" name="idFourn" value="<?php echo $unFourn->id; ?>" />
                        <td><input type="text" name="nom"        value="<?php echo htmlspecialchars($unFourn->nom); ?>"        style="width:100px;margin:0;" /></td>
                        <td><input type="text" name="rue"        value="<?php echo htmlspecialchars($unFourn->rue); ?>"        style="width:120px;margin:0;" /></td>
                        <td><input type="text" name="codePostal" value="<?php echo htmlspecialchars($unFourn->codePostal); ?>" style="width:55px;margin:0;"  /></td>
                        <td><input type="text" name="ville"      value="<?php echo htmlspecialchars($unFourn->ville); ?>"      style="width:80px;margin:0;"  /></td>
                        <td><input type="text" name="tel"        value="<?php echo htmlspecialchars($unFourn->tel); ?>"        style="width:90px;margin:0;"  /></td>
                        <td><input type="text" name="email"      value="<?php echo htmlspecialchars($unFourn->email); ?>"      style="width:130px;margin:0;" /></td>
                        <td><input type="submit" value="OK" style="width:40px;margin:0;" /></td>
                    </form>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerFournisseur&idFourn=<?php echo $unFourn->id; ?>"
                           onclick="return confirm('Supprimer le fournisseur «<?php echo htmlspecialchars($unFourn->nom, ENT_QUOTES); ?>» ? Ses produits sont conservés (sans fournisseur).');">
                            ✖
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>
