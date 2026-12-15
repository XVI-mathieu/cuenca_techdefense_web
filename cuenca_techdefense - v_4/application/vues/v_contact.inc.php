<section id="contact">
    <h1>✉️ Nous contacter</h1>

    <?php if (VariablesGlobales::$erreurContact !== '') : ?>
    <p class="message"><?php echo htmlspecialchars(VariablesGlobales::$erreurContact); ?></p>
    <?php endif; ?>

    <?php if (!empty(VariablesGlobales::$messageContact)) : ?>
        <div style="
            padding:14px 20px; margin-bottom:24px;
            background:#edfaf1; border-left:4px solid #27ae60;
            font-size:14px; color:#1a7a40; font-weight:600;
            border-radius:0 4px 4px 0;
        ">
            ✅ <?php echo htmlspecialchars(VariablesGlobales::$messageContact); ?>
        </div>
    <?php endif; ?>

    <div style="display:flex; gap:32px; align-items:flex-start; flex-wrap:wrap;">

        <!-- Formulaire de contact -->
        <div style="flex:1; min-width:300px;">
            <form class="controle" novalidate method="post" action="index.php?controleur=Contact&action=envoyerMessage">

                <fieldset>
                    <legend>Vos coordonnées</legend>

                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" data-controle="texte"
                           value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"
                           placeholder="Votre nom complet" required>
                    <br style="clear:both;">

                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" data-controle="email"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           placeholder="votre@email.fr" required>
                    <br style="clear:both;">

                    <label for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" data-controle="tel" data-optionnel
                           value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>"
                           placeholder="06 xx xx xx xx">
                    <br style="clear:both;">
                </fieldset>

                <fieldset>
                    <legend>Votre message</legend>

                    <label for="sujet">Sujet *</label>
                    <select id="sujet" name="sujet" data-controle="texte">
                        <option value="">— Choisir un sujet —</option>
                        <option value="commande"   <?php echo (($_POST['sujet'] ?? '') === 'commande'   ? 'selected' : ''); ?>>📦 Ma commande</option>
                        <option value="produit"    <?php echo (($_POST['sujet'] ?? '') === 'produit'    ? 'selected' : ''); ?>>🛒 Question produit</option>
                        <option value="retour"     <?php echo (($_POST['sujet'] ?? '') === 'retour'     ? 'selected' : ''); ?>>↩️ Retour / remboursement</option>
                        <option value="livraison"  <?php echo (($_POST['sujet'] ?? '') === 'livraison'  ? 'selected' : ''); ?>>🚚 Livraison</option>
                        <option value="autre"      <?php echo (($_POST['sujet'] ?? '') === 'autre'      ? 'selected' : ''); ?>>💬 Autre demande</option>
                    </select>
                    <br style="clear:both;">

                    <label for="message">Message *</label>
                    <br style="clear:both;">
                    <textarea id="message" name="message" rows="6" data-controle="texte"
                              placeholder="Décrivez votre demande en détail…"
                              required
                              style="width:100%; margin-top:4px; resize:vertical;"
                    ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </fieldset>

                <fieldset class="sansBordure">
                    <p style="font-size:12px; color:var(--gris-moyen); margin-bottom:6px;">
                        * Champs obligatoires. Nous répondons sous 24 h ouvrées.
                    </p>
                    <input type="submit" value="📨 Envoyer le message">
                </fieldset>

            </form>
        </div>

        <!-- Bloc infos pratiques -->
        <div style="width:220px; flex-shrink:0;">

            <div style="background:var(--bleu); color:var(--blanc); padding:18px 20px; margin-bottom:14px;
                        border-bottom:4px solid var(--rouge); border-radius:0 0 4px 4px; box-shadow:var(--ombre);">
                <p style="font-family:'Playfair Display',serif; font-size:15px; font-weight:700; margin-bottom:14px;">
                    📍 Coordonnées
                </p>
                <p style="font-size:13px; margin-bottom:8px; color:rgba(255,255,255,0.88);">
                    🏢 TechDefense SAS<br>
                    12 avenue de la République<br>
                    75011 Paris — France
                </p>
                <p style="font-size:13px; margin-bottom:6px; color:rgba(255,255,255,0.88);">
                    📞 <a href="tel:+33100000000" style="color:rgba(255,255,255,0.88); text-decoration:none;">
                        01 00 00 00 00
                    </a>
                </p>
                <p style="font-size:13px; color:rgba(255,255,255,0.88);">
                    ✉️ <a href="mailto:contact@techdefense.fr" style="color:rgba(255,255,255,0.88); text-decoration:none;">
                        contact@techdefense.fr
                    </a>
                </p>
            </div>

            <div style="background:var(--blanc); border:1px solid var(--bleu-clair); border-top:3px solid var(--bleu);
                        padding:16px 18px; box-shadow:var(--ombre);">
                <p style="font-family:'Playfair Display',serif; font-size:14px; font-weight:700;
                           color:var(--bleu); margin-bottom:12px;">🕐 Horaires</p>
                <table style="font-size:12px; width:100%;">
                    <tr>
                        <td style="padding:4px 0; color:#555;">Lun – Ven</td>
                        <td style="padding:4px 0; font-weight:600; text-align:right;">9h – 18h</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0; color:#555;">Samedi</td>
                        <td style="padding:4px 0; font-weight:600; text-align:right;">10h – 14h</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0; color:#aaa;">Dimanche</td>
                        <td style="padding:4px 0; color:#aaa; text-align:right;">Fermé</td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</section>
