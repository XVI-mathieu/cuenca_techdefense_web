<?php
/**
 * Vue : formulaire de commande, pré-rempli avec la fiche du client connecté. Les contrôles JavaScript (validation.js) et la vérification Ajax
 * de l'e-mail (ajax.js) s'appliquent grâce à la classe « controle » et aux attributs data-controle.
 */
?>
<section id="commande">
    <h1>✅ Validation de la commande</h1>

    <?php if (VariablesGlobales::$message !== '') : ?>
        <p class="message"><?php echo htmlspecialchars(VariablesGlobales::$message); ?></p>
    <?php endif; ?>

    <h2 class="titre-section">📦 Récapitulatif de votre commande</h2>
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
            <?php foreach (VariablesGlobales::$lesLignesPanier as $ligne) : ?>
            <tr>
                <td><strong class="nom-produit"><?php echo htmlspecialchars($ligne['nom']); ?></strong></td>
                <td><?php echo number_format($ligne['prix'], 2, ',', ' '); ?> €</td>
                <td><?php echo (int)$ligne['quantite']; ?></td>
                <td><strong class="prix"><?php echo number_format($ligne['prix'] * $ligne['quantite'], 2, ',', ' '); ?> €</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total-libelle">Total :</td>
                <td class="total-montant"><?php echo number_format(VariablesGlobales::$totalPanier, 2, ',', ' '); ?> €</td>
            </tr>
        </tfoot>
    </table>
    </div>

    <h2 class="titre-section">👤 Vos informations</h2>
    <p class="aide">Connecté en tant que <strong><?php echo htmlspecialchars(VariablesGlobales::$prenomConnecte); ?></strong> :
       la commande est enregistrée sur votre compte. Vérifiez vos informations, vous pouvez les corriger.</p>
    <form class="controle" method="post" action="index.php?controleur=Commande&action=confirmer" novalidate>

        <fieldset>
            <legend>Vos coordonnées</legend>

            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" data-controle="texte" placeholder="Prénom"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->prenom); ?>">
            <br style="clear:both;">

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" data-controle="texte" placeholder="Nom de famille"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->nom); ?>">
            <br style="clear:both;">

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" data-controle="email" placeholder="votre@email.fr"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->email); ?>">
            <span id="etat-email"></span>
            <br style="clear:both;">

            <label for="tel">Téléphone</label>
            <input type="text" id="tel" name="tel" data-controle="tel" data-optionnel placeholder="06 12 34 56 78"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->tel); ?>">
            <br style="clear:both;">
        </fieldset>

        <fieldset>
            <legend>Adresse de livraison</legend>

            <label for="rue">Rue</label>
            <input type="text" id="rue" name="rue" class="champ-large" placeholder="N° et nom de rue"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->rue); ?>">
            <br style="clear:both;">

            <label for="codePostal">Code postal</label>
            <input type="text" id="codePostal" name="codePostal" data-controle="cp" placeholder="75000"
                   value="<?php echo htmlspecialchars(str_pad(VariablesGlobales::$client->codePostal, 5, '0', STR_PAD_LEFT)); ?>">
            <br style="clear:both;">

            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" data-controle="texte" placeholder="Paris"
                   value="<?php echo htmlspecialchars(VariablesGlobales::$client->ville); ?>">
            <br style="clear:both;">
        </fieldset>

        <fieldset class="sansBordure actions-formulaire">
            <a class="btn btn-contour" href="index.php?controleur=Panier&action=afficher">← Retour au panier</a>
            <input type="submit" value="✅ Valider la commande">
        </fieldset>
    </form>

    <p class="info-livraison">🔒 Vos données sont protégées · 🚚 Livraison sous 3–5 jours ouvrés · 📞 SAV 01 00 00 00 00</p>
</section>
