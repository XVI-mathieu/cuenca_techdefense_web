<section>
    <div class="titre">
        🛒 Gestion des commandes<br/>
        <small style="font-size:16px;">— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <fieldset>
        <legend>Ajouter une commande</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterCommande">
            <label for="dateCommande">Date :</label>
            <input type="text" name="dateCommande" id="dateCommande" placeholder="Ex : 2024-06-15" required /><br/>
            <label for="idClient">Client :</label>
            <select name="idClient" id="idClient">
                <option value="">— Sélectionner —</option>
                <?php foreach (VariablesGlobales::$lesClients as $unClient) : ?>
                    <option value="<?php echo $unClient->id; ?>">
                        <?php echo htmlspecialchars($unClient->prenom . ' ' . $unClient->nom); ?>
                    </option>
                <?php endforeach; ?>
            </select><br/>
            <input type="submit" value="Ajouter la commande" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Liste des commandes (<?php echo count(VariablesGlobales::$lesCommandes); ?>)</legend>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                <tr>
                    <td><?php echo $uneCommande->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->date); ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->nomClient ?? '—'); ?></td>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerCommande&idCommande=<?php echo $uneCommande->id; ?>"
                           onclick="return confirm('Supprimer la commande n°<?php echo $uneCommande->id; ?> ?');">
                            ✖ Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>
