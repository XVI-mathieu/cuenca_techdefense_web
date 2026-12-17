<section>
    <div class="titre">
        🛒 Gestion des commandes<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Ajouter une commande</legend>
        <form class="controle" method="post" action="index.php?controleur=Admin&action=ajouterCommande" novalidate>
            <label for="dateCommande">Date :</label>
            <input type="text" name="dateCommande" id="dateCommande" data-controle="texte" placeholder="Ex : 2026-06-15" /><br/>
            <label for="idClient">Client :</label>
            <select name="idClient" id="idClient">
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

        <!-- Filtre : la liste d'un client est obtenue par une procédure stockée (sp_commandes_client) -->
        <form method="get" action="index.php">
            <input type="hidden" name="controleur" value="Admin">
            <input type="hidden" name="action" value="afficherGestionCommandes">
            <label for="filtreClient">Commandes du client :</label>
            <select name="idClient" id="filtreClient" onchange="this.form.submit()">
                <option value="">— Tous les clients —</option>
                <?php foreach (VariablesGlobales::$lesClients as $unClient) : ?>
                    <option value="<?php echo $unClient->id; ?>"
                        <?php echo (($_GET['idClient'] ?? '') == $unClient->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($unClient->prenom . ' ' . $unClient->nom); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Détail</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                <tr>
                    <td><?php echo $uneCommande->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->date); ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->nomClient ?? '—'); ?></td>
                    <td><strong class="prix"><?php echo number_format($uneCommande->total, 2, ',', ' '); ?> €</strong></td>
                    <td><a href="index.php?controleur=Admin&action=afficherDetailCommande&idCommande=<?php echo (int)$uneCommande->id; ?>">🔎 Voir</a></td>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerCommande&idCommande=<?php echo $uneCommande->id; ?>"
                           onclick="return confirm('Supprimer la commande n°<?php echo (int)$uneCommande->id; ?> et ses lignes ? Les exemplaires retournent en stock.');">
                            ✖ Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>
