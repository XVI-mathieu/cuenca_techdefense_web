<?php
/**
 * Vue : recherche d'administration. Un mot-clé est cherché dans les commandes, les produits et les clients.
 * Les résultats viennent du contrôleur (VariablesGlobales::$lesCommandes, $lesProduits, $lesClients).
 */
$terme = VariablesGlobales::$titrePage;
?>
<section>
    <div class="titre">
        🔍 Recherche<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <fieldset>
        <legend>Rechercher une commande, un produit ou un client</legend>
        <form method="get" action="index.php">
            <input type="hidden" name="controleur" value="Admin">
            <input type="hidden" name="action" value="afficherRecherche">
            <label for="terme-admin">Mot-clé :</label>
            <input type="search" id="terme-admin" name="terme" value="<?php echo htmlspecialchars($terme); ?>"
                   placeholder="N° de commande, client, produit, ville..." required /><br/>
            <input type="submit" value="Rechercher" />
        </form>
    </fieldset>

    <?php if ($terme !== '') : ?>
    <fieldset>
        <legend>Commandes (<?php echo count(VariablesGlobales::$lesCommandes); ?>)</legend>
        <?php if (empty(VariablesGlobales::$lesCommandes)) : ?>
            <p>Aucune commande trouvée.</p>
        <?php else : ?>
        <div class="table-responsive"><table>
            <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Total</th><th>Détail</th></tr></thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCommandes as $c) : ?>
                <tr>
                    <td><?php echo (int)$c->id; ?></td>
                    <td><?php echo htmlspecialchars($c->date); ?></td>
                    <td><?php echo htmlspecialchars($c->nomClient ?? '—'); ?></td>
                    <td><strong class="prix"><?php echo number_format($c->total, 2, ',', ' '); ?> €</strong></td>
                    <td><a href="index.php?controleur=Admin&action=afficherDetailCommande&idCommande=<?php echo (int)$c->id; ?>">🔎 Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </fieldset>

    <fieldset>
        <legend>Produits (<?php echo count(VariablesGlobales::$lesProduits); ?>)</legend>
        <?php if (empty(VariablesGlobales::$lesProduits)) : ?>
            <p>Aucun produit trouvé.</p>
        <?php else : ?>
        <div class="table-responsive"><table>
            <thead><tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesProduits as $p) : ?>
                <tr>
                    <td><?php echo (int)$p->id; ?></td>
                    <td><?php echo htmlspecialchars($p->nom); ?></td>
                    <td><?php echo htmlspecialchars($p->libelleCategorie ?? '—'); ?></td>
                    <td><?php echo number_format($p->prix, 2, ',', ' '); ?> €</td>
                    <td><?php echo isset($p->stock) ? (int)$p->stock : '—'; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </fieldset>

    <fieldset>
        <legend>Clients (<?php echo count(VariablesGlobales::$lesClients); ?>)</legend>
        <?php if (empty(VariablesGlobales::$lesClients)) : ?>
            <p>Aucun client trouvé.</p>
        <?php else : ?>
        <div class="table-responsive"><table>
            <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Ville</th><th>Téléphone</th><th>E-mail</th><th>Commandes</th></tr></thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesClients as $cl) : ?>
                <tr>
                    <td><?php echo (int)$cl->id; ?></td>
                    <td><?php echo htmlspecialchars($cl->nom); ?></td>
                    <td><?php echo htmlspecialchars($cl->prenom); ?></td>
                    <td><?php echo htmlspecialchars($cl->ville); ?></td>
                    <td><?php echo htmlspecialchars($cl->tel); ?></td>
                    <td><?php echo htmlspecialchars($cl->email); ?></td>
                    <td><a href="index.php?controleur=Admin&action=afficherGestionCommandes&idClient=<?php echo (int)$cl->id; ?>">📦 Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </fieldset>
    <?php endif; ?>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>
