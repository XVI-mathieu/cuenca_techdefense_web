<section>
    <div class="titre">
        👤 Gestion des clients<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Ajouter un client</legend>
        <form class="controle" novalidate method="post" action="index.php?controleur=Admin&action=ajouterClient">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" data-controle="texte" placeholder="Dupont" required /><br/>
            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" placeholder="Jean" /><br/>
            <label for="rue">Rue :</label>
            <input type="text" name="rue" id="rue" placeholder="12 rue de la Paix" /><br/>
            <label for="codePostal">Code postal :</label>
            <input type="text" name="codePostal" id="codePostal" data-controle="cp" data-optionnel placeholder="75001" /><br/>
            <label for="ville">Ville :</label>
            <input type="text" name="ville" id="ville" placeholder="Paris" /><br/>
            <label for="tel">Téléphone :</label>
            <input type="text" name="tel" id="tel" data-controle="tel" data-optionnel placeholder="0600000000" /><br/>
            <label for="email">Email :</label>
            <input type="text" data-controle="email" data-optionnel name="email" id="email" placeholder="jean@example.com" /><br/>
            <input type="submit" value="Ajouter le client" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Liste des clients (<?php echo count(VariablesGlobales::$lesClients); ?>)</legend>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Nom</th><th>Prénom</th><th>Rue</th>
                    <th>CP</th><th>Ville</th><th>Tél</th><th>Email</th>
                    <th>Modifier</th><th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesClients as $unClient) : ?>
                <tr>
                    <td><?php echo $unClient->id; ?></td>
                    <form method="post" action="index.php?controleur=Admin&action=modifierClient">
                        <input type="hidden" name="idClient" value="<?php echo $unClient->id; ?>" />
                        <td><input type="text" name="nom"        value="<?php echo htmlspecialchars($unClient->nom); ?>"        style="width:80px;margin:0;" /></td>
                        <td><input type="text" name="prenom"     value="<?php echo htmlspecialchars($unClient->prenom); ?>"     style="width:80px;margin:0;" /></td>
                        <td><input type="text" name="rue"        value="<?php echo htmlspecialchars($unClient->rue); ?>"        style="width:120px;margin:0;" /></td>
                        <td><input type="text" name="codePostal" value="<?php echo htmlspecialchars($unClient->codePostal); ?>" style="width:55px;margin:0;" /></td>
                        <td><input type="text" name="ville"      value="<?php echo htmlspecialchars($unClient->ville); ?>"      style="width:80px;margin:0;" /></td>
                        <td><input type="text" name="tel"        value="<?php echo htmlspecialchars($unClient->tel); ?>"        style="width:90px;margin:0;" /></td>
                        <td><input type="text" name="email"      value="<?php echo htmlspecialchars($unClient->email); ?>"      style="width:130px;margin:0;" /></td>
                        <td><input type="submit" value="OK" style="width:40px;margin:0;" /></td>
                    </form>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerClient&idClient=<?php echo $unClient->id; ?>"
                           onclick="return confirm('Supprimer le client «<?php echo htmlspecialchars($unClient->nom . ' ' . $unClient->prenom, ENT_QUOTES); ?>» avec toutes ses commandes et son compte de connexion ? Cette action est définitive.');">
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
