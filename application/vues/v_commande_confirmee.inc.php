<section id="commande-confirmee">
    <h1>🎉 Commande confirmée !</h1>

    <div class="confirmation">
        <div class="confirmation-pastille">✅</div>
        <h2>Merci pour votre commande, <?php echo htmlspecialchars(VariablesGlobales::$prenomClient); ?> !</h2>
        <p>
            Votre commande n° <strong class="prix"><?php echo (int)VariablesGlobales::$idCommande; ?></strong>
            a bien été enregistrée le <strong><?php echo date('d/m/Y à H:i'); ?></strong>.
        </p>
    </div>

    <h2 class="titre-section">📋 Détail de la commande</h2>
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>Produit</th><th>Qté</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
            <?php foreach (VariablesGlobales::$panierCommande as $ligne) : ?>
            <tr>
                <td><?php echo htmlspecialchars($ligne['nom']); ?></td>
                <td><?php echo (int)$ligne['quantite']; ?></td>
                <td><strong class="prix"><?php echo number_format($ligne['prix'] * $ligne['quantite'], 2, ',', ' '); ?> €</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="total-libelle">Total :</td>
                <td class="total-montant"><?php echo number_format(VariablesGlobales::$totalPanier, 2, ',', ' '); ?> €</td>
            </tr>
        </tfoot>
    </table>
    </div>

    <p class="centre"><a class="btn" href="index.php">🏠 Retour à l'accueil</a></p>
</section>
