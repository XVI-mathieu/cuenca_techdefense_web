<section id="commande">
    <h1>✅ Passer la commande</h1>

    <?php if (!empty(VariablesGlobales::$message)) : ?>
        <div style="
            padding:14px 20px; margin-bottom:24px;
            background:#edfaf1; border-left:4px solid #27ae60;
            font-size:14px; color:#1a7a40; font-weight:600;
            border-radius:0 4px 4px 0;
        ">
            ✅ <?php echo htmlspecialchars(VariablesGlobales::$message); ?>
        </div>
    <?php endif; ?>

    <!-- Récapitulatif panier -->
    <h2 style="font-family:'Playfair Display',serif; font-size:16px; color:var(--bleu);
               border-bottom:1px solid var(--bleu-clair); padding-bottom:8px; margin-bottom:14px;">
        📦 Récapitulatif de votre commande
    </h2>

    <table style="margin-bottom:24px;">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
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
                <td><strong style="color:var(--bleu);"><?php echo htmlspecialchars($ligne['nom']); ?></strong></td>
                <td><?php echo number_format($ligne['prix'], 2, ',', ' '); ?> €</td>
                <td style="text-align:center;"><?php echo (int)$ligne['quantite']; ?></td>
                <td><strong style="color:var(--rouge);"><?php echo number_format($sousTotal, 2, ',', ' '); ?> €</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color:var(--bleu-pale);">
                <td colspan="3" style="text-align:right; font-weight:700; font-size:14px; padding:12px;">
                    Total :
                </td>
                <td style="font-family:'Playfair Display',serif; font-size:18px;
                            font-weight:700; color:var(--rouge); padding:12px;">
                    <?php echo number_format($total, 2, ',', ' '); ?> €
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Formulaire sélection client -->
    <h2 style="font-family:'Playfair Display',serif; font-size:16px; color:var(--bleu);
               border-bottom:1px solid var(--bleu-clair); padding-bottom:8px; margin-bottom:14px;">
        👤 Vos informations
    </h2>

    <form method="post" action="index.php?controleur=Commande&action=confirmerCommande">

        <fieldset>
            <legend>Compte client</legend>

            <label for="id_client">Client existant</label>
            <select id="id_client" name="id_client">
                <option value="">— Nouveau client —</option>
                <?php foreach (VariablesGlobales::$lesClients as $unClient) : ?>
                    <option value="<?php echo (int)$unClient->id; ?>"
                        <?php echo ((($_POST['id_client'] ?? '') == $unClient->id) ? 'selected' : ''); ?>>
                        <?php echo htmlspecialchars($unClient->prenom . ' ' . $unClient->nom); ?>
                        — <?php echo htmlspecialchars($unClient->ville); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br style="clear:both;">

            <p style="font-size:12px; color:var(--gris-moyen); margin:4px 0 14px 0;">
                Ou remplissez les champs ci-dessous pour créer un nouveau compte :
            </p>

            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom"
                   value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>"
                   placeholder="Prénom">
            <br style="clear:both;">

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom"
                   value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"
                   placeholder="Nom de famille">
            <br style="clear:both;">

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                   placeholder="votre@email.fr">
            <br style="clear:both;">

            <label for="tel">Téléphone</label>
            <input type="text" id="tel" name="tel"
                   value="<?php echo htmlspecialchars($_POST['tel'] ?? ''); ?>"
                   placeholder="06 xx xx xx xx">
            <br style="clear:both;">
        </fieldset>

        <fieldset>
            <legend>Adresse de livraison</legend>

            <label for="rue">Rue</label>
            <input type="text" id="rue" name="rue"
                   value="<?php echo htmlspecialchars($_POST['rue'] ?? ''); ?>"
                   placeholder="N° et nom de rue" style="width:320px;">
            <br style="clear:both;">

            <label for="codePostal">Code postal</label>
            <input type="text" id="codePostal" name="codePostal"
                   value="<?php echo htmlspecialchars($_POST['codePostal'] ?? ''); ?>"
                   placeholder="75000" style="width:90px;">
            <br style="clear:both;">

            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville"
                   value="<?php echo htmlspecialchars($_POST['ville'] ?? ''); ?>"
                   placeholder="Paris">
            <br style="clear:both;">
        </fieldset>

        <fieldset class="sansBordure" style="display:flex; gap:12px; align-items:center;">
            <a href="index.php?controleur=Panier&action=afficherPanier"
               style="
                   display:inline-block;
                   background-color:var(--blanc); color:var(--bleu);
                   border:2px solid var(--bleu);
                   padding:10px 22px; text-decoration:none;
                   font-size:13px; font-weight:700; letter-spacing:0.08em;
                   text-transform:uppercase; border-radius:3px;
               ">← Retour au panier</a>
            <input type="submit" value="✅ Confirmer la commande">
        </fieldset>

    </form>

    <div style="margin-top:16px; padding:12px 16px; background:var(--bleu-pale);
                border-left:4px solid var(--bleu); font-size:13px; color:#555;">
        🔒 Vos données sont protégées · 🚚 Livraison sous 3–5 jours ouvrés · 📞 SAV 01 00 00 00 00
    </div>
</section>
