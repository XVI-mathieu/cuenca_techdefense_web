<?php
/**
 * Vue : détail d'une commande (lignes, total). Utilisée par le client (ses commandes) et par l'administrateur,
 * qui peut en plus retirer une ligne (VariablesGlobales::$detailAdmin). Aucun appel au modèle ici.
 */
$commande = VariablesGlobales::$commande;
$total    = 0;
foreach (VariablesGlobales::$lignesCommande as $ligne) {
    $total += $ligne->total;
}
?>
<section id="detail-commande">
    <h1>🧾 Commande n° <?php echo (int)$commande->id; ?></h1>

    <?php if (VariablesGlobales::$messageAdmin !== '') : ?>
        <p class="<?php echo VariablesGlobales::$erreurAdmin ? 'message' : 'message-ok'; ?>"><?php echo htmlspecialchars(VariablesGlobales::$messageAdmin); ?></p>
    <?php endif; ?>

    <p>Passée le <strong><?php echo htmlspecialchars($commande->date); ?></strong>
       par <strong><?php echo htmlspecialchars($commande->nomClient ?? '—'); ?></strong>.</p>

    <?php if (empty(VariablesGlobales::$lignesCommande)) : ?>
        <p>Cette commande ne contient aucun produit.</p>
    <?php else : ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th>
                    <?php if (VariablesGlobales::$detailAdmin) : ?><th>Retirer</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lignesCommande as $ligne) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($ligne->nom); ?></td>
                    <td><?php echo number_format($ligne->prix, 2, ',', ' '); ?> €</td>
                    <td><?php echo (int)$ligne->quantite; ?></td>
                    <td><strong class="prix"><?php echo number_format($ligne->total, 2, ',', ' '); ?> €</strong></td>
                    <?php if (VariablesGlobales::$detailAdmin) : ?>
                        <td>
                            <a class="supprimer"
                               href="index.php?controleur=Admin&action=supprimerLigneCommande&idCommande=<?php echo (int)$commande->id; ?>&idProduit=<?php echo (int)$ligne->idProduit; ?>"
                               onclick="return confirm('Retirer ce produit de la commande ? Les exemplaires retournent en stock.');">✖ Retirer</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total-libelle">Total :</td>
                    <td class="total-montant" <?php echo VariablesGlobales::$detailAdmin ? 'colspan="2"' : ''; ?>><?php echo number_format($total, 2, ',', ' '); ?> €</td>
                </tr>
            </tfoot>
        </table>
        </div>
    <?php endif; ?>

    <p><a class="btn btn-contour" href="<?php echo htmlspecialchars(VariablesGlobales::$lienRetour); ?>">← Retour</a></p>
</section>
