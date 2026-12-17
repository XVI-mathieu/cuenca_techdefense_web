<section>
    <div class="titre">
        📁 Gestion des catégories<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Ajouter une catégorie</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterCategorie">
            <label for="libelleCateg">Libellé :</label>
            <input type="text" name="libelleCateg" id="libelleCateg" placeholder="Ex : Informatique" required /><br/>
            <input type="submit" value="Ajouter" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Liste des catégories (<?php echo count(VariablesGlobales::$lesCategories); ?>)</legend>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libellé</th>
                    <th>Produits</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                <tr>
                    <td><?php echo $uneCateg->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCateg->libelle); ?></td>
                    <td><?php echo (int)$uneCateg->nbProduits; ?></td>
                    <td>
                        <form method="post" action="index.php?controleur=Admin&action=modifierCategorie">
                            <input type="hidden" name="idCateg" value="<?php echo $uneCateg->id; ?>" />
                            <input type="text" name="libelleCateg" value="<?php echo htmlspecialchars($uneCateg->libelle); ?>" style="width:130px; margin-bottom:0;" />
                            <input type="submit" value="OK" style="width:40px; margin:0;" />
                        </form>
                    </td>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerCategorie&idCateg=<?php echo $uneCateg->id; ?>"
                           onclick="return confirm('Supprimer la catégorie «<?php echo htmlspecialchars($uneCateg->libelle, ENT_QUOTES); ?>» ET ses <?php echo (int)$uneCateg->nbProduits; ?> produit(s) (avec leurs lignes de commande) ? Cette action est définitive.');">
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
