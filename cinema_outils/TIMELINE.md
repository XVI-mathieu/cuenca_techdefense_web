# Timeline map

`p` = progression normalisée du scroll (0 → 1). Toutes les bornes sont dans l'objet `CONFIG.timeline` de `public/js/cinema.js` :
changer un nombre là suffit à retimer. Tout est une **fonction pure de p** : le scroll inverse restitue chaque état à l'identique.

Scroll virtuel : **4 000 px** (desktop) · **2 800 px** (≤ 900 px) — variable CSS `--cine-scroll-distance`.

| p | Beat | Variables CSS pilotées (0 → 1) | Ce qu'on voit |
|---|------|-------------------------------|---------------|
| 0,00–0,03 | Hero fixe | `--intro` = 1 | Logo, « TechDefense », accroche, compteurs (produits, catégories), « Paiement sécurisé » / « Livraison rapide », bouton « Découvrir nos produits », lien « Passer l'animation » |
| 0,03–0,16 | L'intro sort | `--intro` 1 → 0 | Titre et intro montent et s'effacent ; la caméra avance (`--push` 0 → ) |
| 0,00–0,25 | Push-in | `--push` 0 → 1 | Lent zoom différencié : ciel ×1,05 · horizon ×1,14 · plateforme ×1,34 |
| 0,10–0,25 | Les battants s'écartent | `--door` 0 → 1 | Les deux battants sortent de chaque côté |
| 0,14–0,28 | Le drone s'approche | `--approach` 0 → 1 | Échelle 0,42 → 1,0 |
| 0,18–0,28 | Le viseur remplit l'écran | `--finder` / `--finder-vis` | Le cadre se referme sur le drone (échelle 1,5 → 1,0) |
| 0,24–0,29 | Le drone s'assombrit | `--drone-op` 1 → 0,3 | Il devient le fond du panneau A |
| 0,25–0,35 | **Panneau A** « Un univers, huit catégories » | `--a` : entrée 0,25–0,29 · tient · sortie 0,35–0,40 | Texte dans la zone centrale du viseur |
| 0,35–0,44 | Le drone passe devant la caméra | `--pass` (accélère), `--drone-op` → 0 (0,38–0,44) | Il grossit ×4 et s'efface ; le viseur disparaît (0,35–0,40) |
| 0,44–0,48 | Panorama propre | `--push` 1,25 → 0,35 | Recul : plateforme, ville, ciel, sans trou |
| 0,46–0,52 | Voile | `--veil` 0 → 1 | Flou (≤ 6 px, desktop) + teinte ; teinte seule sur mobile / pointeur grossier |
| 0,48–0,58 | **Panneau B** « Acheter en confiance » (entrée) | `--b` 0 → 1 | Promesses déjà présentes sur le site + liens Panier / Contact |
| 0,58–0,69 | B tient | `--b` = 1 | |
| 0,69–0,74 | B sort, le monde reprend sa netteté | `--b`, `--veil` → 0 | |
| 0,75–0,96 | Le rail des 8 catégories entre | `--rail` 0 → 1 | Glisse horizontalement depuis la droite |
| 0,91–1,00 | Contrôles et accès | `--ctrl` 0 → 1 | Flèches du rail, boutons Panier / Contact ; l'état final reste interactif |

Moteur : `scroll` / `resize` / `pointermove` ne font que demander une frame ; la boucle `requestAnimationFrame` lisse le playhead (sauf `prefers-reduced-motion`), écrit les variables CSS uniquement quand elles changent, et **s'arrête dès la convergence**.
Contrôle qualité : `index.php?cinema=1&cinemaP=0.58` fige la progression (pour inspecter un point précis).
