<section id="commande-confirmee">
    <h1>🎉 Commande confirmée !</h1>

    <div style="text-align:center; padding:32px 20px;">

        <div style="
            display:inline-block;
            background:var(--bleu); color:var(--blanc);
            width:80px; height:80px; border-radius:50%;
            line-height:80px; font-size:40px;
            border:4px solid var(--rouge);
            margin-bottom:20px;
            box-shadow:var(--ombre-forte);
        ">✅</div>

        <h2 style="font-family:'Playfair Display',serif; font-size:20px; color:var(--bleu); margin-bottom:10px;">
            Merci pour votre commande, <?php echo htmlspecialchars(VariablesGlobales::$prenomClient); ?> !
        </h2>
        <p style="font-size:14px; color:#555; margin-bottom:6px;">
            Votre commande n° <strong style="color:var(--rouge);"><?php echo (int)VariablesGlobales::$idCommande; ?></strong>
            a bien été enregistrée le <strong><?php echo date('d/m/Y à H:i'); ?></strong>.
        </p>
        <p style="font-size:13px; color:var(--gris-moyen);">
            Un récapitulatif vous sera envoyé par e-mail sous peu.
        </p>
    </div>

    <!-- Détail commande -->
    <div style="background:var(--bleu-pale); border:1px solid var(--bleu-clair);
                border-top:3px solid var(--bleu); padding:20px 24px; margin:16px 0 24px;">

        <p style="font-size:12px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase;
                   color:var(--bleu); margin-bottom:14px;">📋 Détail de la commande</p>

        <table>
            <thead>
                <tr><th>Produit</th><th>Qté</th><th>Sous-total</th></tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach (VariablesGlobales::$panierCommande as $ligne) :
                    $sousTotal = $ligne['prix'] * $ligne['quantite'];
                    $total += $sousTotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($ligne['nom']); ?></td>
                    <td style="text-align:center;"><?php echo (int)$ligne['quantite']; ?></td>
                    <td><strong style="color:var(--rouge);"><?php echo number_format($sousTotal, 2, ',', ' '); ?> €</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color:var(--blanc);">
                    <td colspan="2" style="text-align:right; font-weight:700; padding:10px;">Total :</td>
                    <td style="font-family:'Playfair Display',serif; font-size:18px;
                                font-weight:700; color:var(--rouge); padding:10px;">
                        <?php echo number_format($total, 2, ',', ' '); ?> €
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div style="text-align:center; margin-top:10px;">
        <a href="index.php" style="
            display:inline-block;
            background-color:var(--bleu); color:var(--blanc);
            padding:12px 32px; text-decoration:none;
            font-size:13px; font-weight:700; letter-spacing:0.08em;
            text-transform:uppercase; border-radius:3px;
            border-bottom:3px solid var(--rouge);
        ">🏠 Retour à l'accueil</a>
    </div>
</section>
