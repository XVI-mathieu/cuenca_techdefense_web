<?php
/**
 * Vue : récapitulatif du panier (quantités modifiables, suppression d'un produit, panier vidable).
 * Les données viennent du contrôleur : VariablesGlobales::$lesLignesPanier et $totalPanier.
 */
?>
<section id="panier">
    <h1>🛒 Mon Panier</h1>

    <?php if (empty(VariablesGlobales::$lesLignesPanier)) : ?>
        <div class="panier-vide">
            <p class="panier-vide-icone">🛒</p>
            <p>Votre panier est vide.</p>
            <p><small>Naviguez par catégorie pour ajouter des produits.</small></p>
            <a class="btn" href="index.php">🏠 Retour à l'accueil</a>
        </div>

    <?php else : ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (VariablesGlobales::$lesLignesPanier as $idProduit => $ligne) : ?>
                <tr>
                    <td><strong class="nom-produit"><?php echo htmlspecialchars($ligne['nom']); ?></strong></td>
                    <td><?php echo number_format($ligne['prix'], 2, ',', ' '); ?> €</td>
                    <td>
                        <form class="form-quantite" method="post" action="index.php?controleur=Panier&action=modifierQuantite">
                            <input type="hidden" name="id_produit" value="<?php echo (int)$idProduit; ?>">
                            <input type="number" name="quantite" value="<?php echo (int)$ligne['quantite']; ?>" min="1" max="99">
                            <input type="submit" value="✓" title="Mettre à jour la quantité">
                        </form>
                    </td>
                    <td><strong class="prix"><?php echo number_format($ligne['prix'] * $ligne['quantite'], 2, ',', ' '); ?> €</strong></td>
                    <td>
                        <a class="supprimer"
                           href="index.php?controleur=Panier&action=supprimerProduit&id_produit=<?php echo (int)$idProduit; ?>"
                           onclick="return confirm('Retirer ce produit du panier ?');">🗑 Retirer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total-libelle">Total de la commande :</td>
                    <td colspan="2" class="total-montant"><?php echo number_format(VariablesGlobales::$totalPanier, 2, ',', ' '); ?> €</td>
                </tr>
            </tfoot>
        </table>
        </div>

        <div class="actions-panier">
            <a class="supprimer" href="index.php?controleur=Panier&action=viderPanier"
               onclick="return confirm('Vider entièrement votre panier ?');">🗑 Vider le panier</a>
            <div>
                <a class="btn btn-contour" href="index.php">← Continuer mes achats</a>
                <a class="btn" href="index.php?controleur=Commande&action=afficher">✅ Passer la commande</a>
            </div>
        </div>

        <p class="info-livraison">
            🚚 <strong>Livraison gratuite</strong> en France métropolitaine dès 50 € d'achat.
            &nbsp;|&nbsp; 🔒 Paiement <strong>100 % sécurisé</strong>.
        </p>
    <?php endif; ?>
</section>
