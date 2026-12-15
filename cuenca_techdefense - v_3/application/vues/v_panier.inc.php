<section id="panier">
    <h1>🛒 Mon Panier</h1>

    <?php if (empty($_SESSION['panier'])) : ?>
        <div style="text-align:center; padding:40px 20px; color:var(--gris-moyen);">
            <p style="font-size:48px; margin-bottom:16px;">🛒</p>
            <p style="font-size:16px; margin-bottom:8px;">Votre panier est vide.</p>
            <p style="font-size:13px;">Naviguez par catégorie pour ajouter des produits.</p>
            <a href="index.php" style="
                display:inline-block; margin-top:20px;
                background-color:var(--bleu); color:var(--blanc);
                padding:10px 24px; text-decoration:none;
                font-size:13px; font-weight:700; letter-spacing:0.08em;
                text-transform:uppercase; border-radius:3px;
                border-bottom:3px solid var(--rouge);
            ">🏠 Retour à l'accueil</a>
        </div>

    <?php else : ?>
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
                <?php
                $total = 0;
                foreach ($_SESSION['panier'] as $idProduit => $ligne) :
                    $sousTotal = $ligne['prix'] * $ligne['quantite'];
                    $total += $sousTotal;
                ?>
                <tr>
                    <td>
                        <strong style="color:var(--bleu);">
                            <?php echo htmlspecialchars($ligne['nom']); ?>
                        </strong>
                    </td>
                    <td><?php echo number_format($ligne['prix'], 2, ',', ' '); ?> €</td>
                    <td>
                        <form method="post" action="index.php?controleur=Panier&action=modifierQuantite" style="display:inline;">
                            <input type="hidden" name="id_produit" value="<?php echo (int)$idProduit; ?>">
                            <input type="number" name="quantite" value="<?php echo (int)$ligne['quantite']; ?>"
                                   min="1" max="99"
                                   style="width:60px; text-align:center; padding:4px 6px; font-size:13px;
                                          border:1px solid var(--bleu-clair); border-bottom:2px solid var(--bleu);
                                          border-radius:2px;">
                            <input type="submit" value="✓" title="Mettre à jour"
                                   style="padding:4px 8px; font-size:12px; margin-top:0; margin-left:4px;">
                        </form>
                    </td>
                    <td><strong style="color:var(--rouge);"><?php echo number_format($sousTotal, 2, ',', ' '); ?> €</strong></td>
                    <td>
                        <a href="index.php?controleur=Panier&action=supprimerProduit&id_produit=<?php echo (int)$idProduit; ?>"
                           class="supprimer"
                           onclick="return confirm('Retirer ce produit du panier ?');">
                            🗑 Retirer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color:var(--bleu-pale);">
                    <td colspan="3" style="text-align:right; font-weight:700; font-size:14px; padding:12px;">
                        Total de la commande :
                    </td>
                    <td colspan="2" style="font-family:'Playfair Display',serif; font-size:20px;
                                           font-weight:700; color:var(--rouge); padding:12px;">
                        <?php echo number_format($total, 2, ',', ' '); ?> €
                    </td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top:28px; display:flex; gap:12px; justify-content:space-between; align-items:center;">
            <a href="index.php?controleur=Panier&action=viderPanier"
               onclick="return confirm('Vider entièrement votre panier ?');"
               style="color:var(--rouge); font-size:13px; font-weight:600; text-decoration:none;">
                🗑 Vider le panier
            </a>
            <div style="display:flex; gap:12px;">
                <a href="index.php" style="
                    display:inline-block;
                    background-color:var(--blanc); color:var(--bleu);
                    border:2px solid var(--bleu);
                    padding:10px 22px; text-decoration:none;
                    font-size:13px; font-weight:700; letter-spacing:0.08em;
                    text-transform:uppercase; border-radius:3px;
                    transition:background 0.16s, color 0.16s;
                    onmouseover="this.style.background='var(--bleu-pale)'"
                ">← Continuer mes achats</a>
                <a href="index.php?controleur=Commande&action=passerCommande" style="
                    display:inline-block;
                    background-color:var(--bleu); color:var(--blanc);
                    padding:10px 28px; text-decoration:none;
                    font-size:13px; font-weight:700; letter-spacing:0.08em;
                    text-transform:uppercase; border-radius:3px;
                    border-bottom:3px solid var(--rouge);
                ">✅ Passer la commande</a>
            </div>
        </div>

        <div style="margin-top:20px; padding:14px 18px; background:var(--bleu-pale);
                    border-left:4px solid var(--bleu); font-size:13px; color:#555;">
            🚚 <strong style="color:var(--bleu);">Livraison gratuite</strong> en France métropolitaine dès 50 € d'achat.
            &nbsp;|&nbsp;
            🔒 Paiement <strong style="color:var(--bleu);">100 % sécurisé</strong>.
        </div>
    <?php endif; ?>
</section>
