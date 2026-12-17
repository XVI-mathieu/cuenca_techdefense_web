<?php
/**
 * Vue : commandes du client connecté (liste obtenue par la procédure stockée sp_commandes_client).
 * Les données viennent du contrôleur : VariablesGlobales::$lesCommandes.
 */
?>
<section id="mes-commandes">
    <h1>📦 Mes commandes</h1>

    <?php if (empty(VariablesGlobales::$lesCommandes)) : ?>
        <div class="panier-vide">
            <p class="panier-vide-icone">📦</p>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a class="btn" href="index.php">🏠 Découvrir la boutique</a>
        </div>
    <?php else : ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr><th>N°</th><th>Date</th><th>Total</th><th>Détail</th></tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                <tr>
                    <td><?php echo (int)$uneCommande->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->date); ?></td>
                    <td><strong class="prix"><?php echo number_format($uneCommande->total, 2, ',', ' '); ?> €</strong></td>
                    <td><a href="index.php?controleur=Commande&action=detail&idCommande=<?php echo (int)$uneCommande->id; ?>">🔎 Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</section>
