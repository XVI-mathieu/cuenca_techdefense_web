<section>
    <div class="titre">
        📦 Gestion des produits<br/>
        <small>— Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> —</small>
    </div>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Ajouter un produit</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterProduit">
            <label for="nomProduit">Nom :</label>
            <input type="text" name="nomProduit" id="nomProduit" placeholder="Ex : Laptop Pro" required /><br/>
            <label for="descProduit">Description :</label>
            <input type="text" name="descProduit" id="descProduit" placeholder="Courte description" /><br/>
            <label for="prixProduit">Prix (€) :</label>
            <input type="text" name="prixProduit" id="prixProduit" placeholder="Ex : 99.99" /><br/>
            <label for="stockProduit">Stock :</label>
            <input type="number" name="stockProduit" id="stockProduit" value="20" min="0" /><br/>
            <label for="imageProduit">Image (fichier) :</label>
            <input type="text" name="imageProduit" id="imageProduit" placeholder="Ex : image.jpg" /><br/>
            <label for="idCateg">Catégorie :</label>
            <select name="idCateg" id="idCateg">
                <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                    <option value="<?php echo $uneCateg->id; ?>">
                        <?php echo htmlspecialchars($uneCateg->libelle); ?>
                    </option>
                <?php endforeach; ?>
            </select><br/>
            <label for="idFourn">Fournisseur :</label>
            <select name="idFourn" id="idFourn">
                <option value="">— Aucun —</option>
                <?php foreach (VariablesGlobales::$lesFournisseurs as $unFourn) : ?>
                    <option value="<?php echo $unFourn->id; ?>">
                        <?php echo htmlspecialchars($unFourn->nom); ?>
                    </option>
                <?php endforeach; ?>
            </select><br/>
            <input type="submit" value="Ajouter le produit" />
        </form>
    </fieldset>

    <fieldset>
        <legend>Liste des produits (<?php echo count(VariablesGlobales::$lesProduits); ?>)</legend>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <tr>
                    <td><?php echo $unProduit->id; ?></td>
                    <form method="post" action="index.php?controleur=Admin&action=modifierProduit">
                        <input type="hidden" name="idProduit" value="<?php echo $unProduit->id; ?>" />
                        <td><input type="text" name="nomProduit"   value="<?php echo htmlspecialchars($unProduit->nom); ?>"         style="width:110px;margin:0;" /></td>
                        <td><input type="text" name="descProduit"  value="<?php echo htmlspecialchars($unProduit->description); ?>" style="width:110px;margin:0;" /></td>
                        <td><input type="text" name="prixProduit"  value="<?php echo $unProduit->prix; ?>"                          style="width:60px;margin:0;"  /></td>
                        <td><input type="number" name="stockProduit" value="<?php echo (int)($unProduit->stock ?? 0); ?>" min="0" style="width:60px;margin:0;" /></td>
                        <td><input type="text" name="imageProduit" value="<?php echo htmlspecialchars($unProduit->image); ?>"       style="width:100px;margin:0;" /></td>
                        <td>
                            <select name="idCateg" style="width:90px;margin:0;">
                                <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                                    <option value="<?php echo $uneCateg->id; ?>"
                                        <?php if ($uneCateg->id == $unProduit->idCategorie) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($uneCateg->libelle); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="idFourn" style="width:90px;margin:0;">
                                <option value="">—</option>
                                <?php foreach (VariablesGlobales::$lesFournisseurs as $unFourn) : ?>
                                    <option value="<?php echo $unFourn->id; ?>"
                                        <?php if ($unFourn->id == $unProduit->idFournisseur) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($unFourn->nom); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="submit" value="OK" style="width:40px;margin:0;" /></td>
                    </form>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Admin&action=supprimerProduit&idProduit=<?php echo $unProduit->id; ?>"
                           onclick="return confirm('Supprimer «<?php echo htmlspecialchars($unProduit->nom, ENT_QUOTES); ?>» ? Ses lignes de commande et son historique de prix sont supprimés aussi.');">
                            ✖
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </fieldset>

    <!-- Rempli automatiquement par le trigger trg_produit_prix_historique à chaque changement de prix -->
    <fieldset>
        <legend>Historique des modifications de prix (trigger)</legend>
        <?php if (empty(VariablesGlobales::$historiquePrix)) : ?>
            <p>Aucune modification de prix : changez le prix d'un produit ci-dessus pour voir le trigger agir.</p>
        <?php else : ?>
            <div class="table-responsive">
            <table>
                <thead><tr><th>Date</th><th>Produit</th><th>Ancien prix</th><th>Nouveau prix</th><th>Compte MySQL</th></tr></thead>
                <tbody>
                <?php foreach (VariablesGlobales::$historiquePrix as $h) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($h->dateModif); ?></td>
                        <td><?php echo htmlspecialchars($h->nom); ?></td>
                        <td><?php echo number_format($h->ancienPrix, 2, ',', ' '); ?> €</td>
                        <td><strong class="prix"><?php echo number_format($h->nouveauPrix, 2, ',', ' '); ?> €</strong></td>
                        <td><?php echo htmlspecialchars($h->utilisateur); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>
