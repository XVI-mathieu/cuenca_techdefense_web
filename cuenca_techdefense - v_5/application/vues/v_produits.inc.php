<?php
/**
 * Vue : liste de produits (d'une catégorie ou résultat d'une recherche).
 * Chaque produit a un petit formulaire « quantité + ajouter au panier ».
 */
?>
<section id="produits">
    <h1>Produits — <?php echo htmlspecialchars(VariablesGlobales::$titrePage); ?></h1>

    <?php if (count(VariablesGlobales::$lesProduits) == 0) : ?>
        <p>Aucun produit trouvé.</p>
    <?php else : ?>
        <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
            <article class="produit">
                <aside>
                    <img src="public/images/produits/<?php echo htmlspecialchars($unProduit->image); ?>"
                         alt="<?php echo htmlspecialchars($unProduit->nom); ?>"
                         onerror="this.src='public/images/no_image.png'; this.onerror=null;">
                </aside>
                <aside>
                    <h1><?php echo htmlspecialchars($unProduit->nom); ?></h1>
                    <p><?php echo htmlspecialchars($unProduit->description); ?></p>
                    <p><strong>Prix : <?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</strong>
                    <?php if (isset($unProduit->stock)) : ?>
                        <?php if ((int)$unProduit->stock <= 0) : ?>
                            <span class="stock stock-rupture">❌ Rupture de stock</span>
                        <?php elseif ((int)$unProduit->stock <= 5) : ?>
                            <span class="stock stock-faible">⚠ Plus que <?php echo (int)$unProduit->stock; ?> en stock</span>
                        <?php else : ?>
                            <span class="stock stock-ok">✔ <?php echo (int)$unProduit->stock; ?> en stock</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    </p>
                    <?php if (isset($unProduit->stock) && (int)$unProduit->stock <= 0) : ?>
                        <p class="aide">Ce produit n'est plus disponible pour le moment.</p>
                    <?php else : ?>
                    <form class="ajout-panier" method="post" action="index.php?controleur=Panier&action=ajouterProduit">
                        <input type="hidden" name="id_produit" value="<?php echo (int)$unProduit->id; ?>">
                        <label for="qte<?php echo (int)$unProduit->id; ?>">Qté</label>
                        <input type="number" id="qte<?php echo (int)$unProduit->id; ?>" name="quantite"
                               value="1" min="1" max="99">
                        <button type="submit" class="btn">🛒 Ajouter au panier</button>
                    </form>
                    <?php endif; ?>
                </aside>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
