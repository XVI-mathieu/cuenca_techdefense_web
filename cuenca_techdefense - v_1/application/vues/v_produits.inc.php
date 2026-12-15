<section id="produits">
    <h1>Produits — <?php echo htmlspecialchars(VariablesGlobales::$libelleCategorie); ?></h1>

    <?php if (count(VariablesGlobales::$lesProduits) == 0) : ?>
        <p>Aucun produit dans cette catégorie.</p>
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
                    <p><strong>Prix : <?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</strong></p>
                    <p style="margin-top:10px;">
                        <a href="index.php?controleur=Panier&action=ajouterProduit&id_produit=<?php echo (int)$unProduit->id; ?>"
                           style="
                               display:inline-block;
                               background-color:var(--bleu); color:var(--blanc);
                               padding:7px 18px; text-decoration:none;
                               font-size:12px; font-weight:700; letter-spacing:0.07em;
                               text-transform:uppercase; border-radius:3px;
                               border-bottom:3px solid var(--rouge);
                               transition:background 0.16s, transform 0.12s;
                           "
                           onmouseover="this.style.background='#001a6e'; this.style.transform='translateY(-1px)'"
                           onmouseout="this.style.background='var(--bleu)'; this.style.transform='none'"
                        >🛒 Ajouter au panier</a>
                    </p>
                </aside>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
