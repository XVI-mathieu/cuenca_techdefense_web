# Manifeste des calques — « La base de nuit »

Dossier : `public/images/cinema/` · générés par `cinema_outils/generer_layers.py` (**tous sont des placeholders SVG dessinés par code**).

Règles communes : même caméra, même perspective, même direction de lumière (lueur chaude à l'horizon, ciel froid), même grade.
Ratio maître **16:9** avec **20 % de bleed** : la zone sûre 1920×1080 est centrée dans 2304×1296.
Aucun texte dans les images. `width`/`height` renseignés dans le HTML (aucun décalage de mise en page).
Pour remplacer un calque : garder le **nom de fichier**, le **ratio**, la **ligne d'horizon** et les **ancres** ci-dessous.

| N° | Fichier | Rôle | Dimensions (viewBox) | Ancre / repères | Profondeur (z, parallaxe, zoom caméra) |
|----|---------|------|----------------------|-----------------|-----------------------------------------|
| 00 | `00-ciel.svg` | Ciel de crépuscule, **opaque plein cadre** (remplace `banner.jpg`, un simple dégradé avec texte, inadapté) | 2304×1296 | Horizon à y = 742 (57,3 %) ; lueur chaude centrée sur x = 1152 | z 1 · parallaxe −6 px · zoom ×1,05 |
| 10 | `10-horizon.svg` | Crête lointaine + silhouette de ville + lumières. **Haut transparent**, bas opaque (sol) | 2304×1296 | Base des immeubles y = 782 ; balises rouges au sommet | z 2 · −10 px · zoom ×1,14 |
| 20 | `20-midground.svg` | Plateforme (pont), mâts d'antennes, conteneurs, lampadaires (la lumière chaude de la scène). **Haut transparent** | 2304×1296 | Bord de pont y = 905 ; point de fuite (1152, 782) ; piste d'atterrissage centrée en (1152, 1075) | z 3 · +7 px · zoom ×1,34 |
| 30 | `30-drone-corps.svg` | Drone héros, **corps seul** (isolé, marge pour le zoom) | 1200×800 | Nacelle caméra centrée en (600, 540) = origine du zoom ; centre du corps (600, 420) | z 4 · +16 px · échelle 0,42 → 1,0 → 4,2 |
| 31 | `31-drone-viseur.svg` | Cadre de viseur (coins, graduations, réticule), **séparé** du corps | 1600×1000 | **ANCRE du panneau A : zone centrale libre x = 400, y = 280, w = 800, h = 440** (commentaire `<!-- ANCHOR -->` dans le fichier) | z 5 · +9 px · échelle 1,5 → 1,0 |
| 40 | `40-battant-gauche.svg` | Battant gauche de la porte du hangar (occluder du premier plan) | 1260×1296 | Bord intérieur (liseré chaud) à x = 1236–1250, côté droit du fichier | z 6 · s'écarte de −104 % de sa largeur |
| 41 | `41-battant-droit.svg` | Battant droit (miroir du 40) | 1260×1296 | Liseré à x = 10–24, côté gauche | z 6 · s'écarte de +104 % |
| 50 | `50-vignette.svg` | Cadrage (optionnel) | 1920×1080, `preserveAspectRatio="none"` | — | z 11 |
| 60 | `60-grain.svg` | Grain (optionnel), tuile 256×256 | 256×256 | — | z 12 · opacité 0,35 |

## Bandes de z-index (voir l'en-tête de `cinema.css`)
0–9 monde · 10–19 teinte et cadrage · 20–29 texte narratif · 30–39 navigation et contrôles (en-tête persistant z 35) · 40+ overlays.

## Poids
Calques + CSS + JS : **≈ 26 Ko compressés** (gzip) au total ; HTML de la page ≈ 16 Ko.
