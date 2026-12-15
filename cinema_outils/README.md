# Accueil cinématique « La base de nuit » — TechDefense

Expérience 2.5D pilotée par le scroll, ajoutée **en amélioration progressive** à l'accueil de la boutique. L'accueil actuel n'est pas modifié :
la version cinématique est derrière un flag, `index.php?cinema=1`.

## Lancer en local

```bash
# 1. WampServer démarré, base importée (configs/cuenca_techdefense.sql), puis depuis le dossier du site :
php -S 127.0.0.1:8081            # serveur PHP intégré (PHP 8.x avec pdo_mysql)
# 2. ouvrir http://127.0.0.1:8081/index.php?cinema=1
```
(`configs/mysql_config.class.php` pointe vers l'hébergement : en local, mettre `localhost` / `root` / base `cuenca_techdefense`.)

Pour passer la version cinématique en page d'accueil par défaut, dans `index.php` remplacer
`isset($_GET['cinema'])` par `true` dans la ligne `$modeCinema = …`.

## Ce qui a été ajouté (rien d'autre n'est touché)

| Fichier | Rôle |
|---------|------|
| `application/controleurs/ControleurAccueil.class.php` | Charge les données serveur (nb produits, nb catégories, liste des catégories) |
| `application/vues/v_accueil_cinema.inc.php` | Tout le contenu en HTML sémantique, échappé (`htmlspecialchars`) |
| `application/vues/permanentes/v_cinema_head.inc.php` | CSS, préchargement des battants, activation progressive |
| `public/styles/cinema.css` | Tokens, mode statique, mode cinéma, rail, responsive (le CSS possède les transforms) |
| `public/js/cinema.js` | Moteur de scroll (helpers, timeline pure, rendu par variables CSS, rail, navigation) |
| `public/images/cinema/*.svg` | 9 calques placeholders (voir `MANIFESTE.md`) |
| `public/images/logo.png` | Logo (l'en-tête le référençait mais il n'existait pas : 404) |
| `index.php`, `v_entete.inc.php` | Le flag `$modeCinema` ; en mode cinéma pas de viewers 3D ni de menu gauche |

Modification hors périmètre mais nécessaire : dans `v_entete.inc.php`, le viewer 3D lisait un élément `#viewer3d-loading` qui n'existe pas encore à ce moment-là
(erreur JS `Cannot read properties of null`) ; un élément de repli évite l'erreur. Les viewers 3D (Three.js déjà présent) sont inchangés sur les autres pages ; la page cinématique n'en charge aucun et n'ajoute **aucune dépendance**.

## Modes
* **Cinéma** (`html.cine-on`) : scroll virtuel 4 000 px (2 800 px sous 900 px), stage `sticky`, un seul monde.
* **Statique** : sans JS, `prefers-reduced-motion`, ou navigateur sans unités de conteneur → hero statique (ciel, ville, drone) puis panneaux et catégories en flux normal. Aucun lien « Passer l'animation » (inutile).
* Repli automatique : si `cinema.js` ne démarre pas en 4 s, la page revient au mode statique.

## Données
Compteurs, catégories, libellés et liens viennent du serveur (`GestionBoutique::getNbProduits / getNbCategories / getLesCategories`) et sont dans le HTML. Mêmes liens que le menu actuel
(`index.php?controleur=Produit&action=afficher&categorie=<urlencode(libellé)>`, donc « Cyber & IA » → `Cyber+%26+IA`).
Le nombre de produits par catégorie n'est pas fourni par le serveur : il est omis.
Le titre du panneau A (« … huit catégories ») est calculé depuis le nombre réel de catégories.

## Placeholders à remplacer par des illustrations de production
Les 9 SVG de `public/images/cinema/` : `00-ciel`, `10-horizon`, `20-midground`, `30-drone-corps`, `31-drone-viseur`, `40-battant-gauche`, `41-battant-droit`, `50-vignette`, `60-grain`.
Régénérables (`python cinema_outils/generer_layers.py <dossier>`) ou remplaçables fichier par fichier en respectant `MANIFESTE.md`.
Aussi : `banner.jpg` (dégradé avec texte) n'est pas réutilisé ; il reste utilisé par l'accueil actuel.

## Vérifications effectuées
Banc de test : PHP 8.2 intégré + base locale (81 produits, 8 catégories), Chrome headless à `p` fixé (`?cinemaP=`), 8 points de contrôle.

| Contrôle | Résultat |
|----------|----------|
| p = 0, 0,18, 0,27, 0,33, 0,40, 0,44, 0,58, 0,74, 0,90, 1 à 1440×900 | Aucun trou ni bord non peint, z-order correct, pas de collision de textes, drone jamais recadré, pas de saut d'opacité |
| Tailles : 1440×900, 1280×720, 1024×768, 768×1024, 390×844 (viewport réel via iframe), 720×450 (≈ zoom 200 %) | Pas de débordement horizontal (`scrollWidth − clientWidth = 0`), textes lisibles, rail et boutons utilisables |
| Scroll montant et descendant | Fonctions pures de `p` : états identiques dans les deux sens |
| Console navigateur (page cinéma, onglet neuf) | Aucun message |
| Clavier | Tab : en-tête → « Passer l'animation » → CTA ; beats cachés non focusables (`visibility:hidden`) ; flèches / Début / Fin dans le rail ; focus visible (contour blanc + halo accent) |
| Rail | Flèches désactivées aux extrémités, « Catégorie i sur 8 » en `aria-live="polite"`, drag souris, swipe tactile (scroll-snap natif), cartes = vrais liens |
| `prefers-reduced-motion` (forcé) et JS coupé | Contenu complet et actions disponibles, aucun lissage ni parallaxe |
| Routes existantes | `/`, `Produit/afficher?categorie=Drones`, `Panier/afficherPanier`, `Contact/afficherContact`, `Admin/afficherIndexAdmin` : toutes 200, accueil actuel inchangé |
| Poids | Calques + CSS + JS ≈ 26 Ko gzip ; HTML ≈ 16 Ko ; aucune image raster |

Non mesuré : fluidité sur un téléphone physique (le volet de test ne fait pas tourner `requestAnimationFrame` en continu).

## Points de sécurité repérés (non corrigés dans cette tâche)
1. **Routage dynamique** (`index.php`) : `'Controleur' . $_REQUEST['controleur']` est passé à `require_once` et `$_REQUEST['action']` appelé tel quel → inclusion de fichier / appel de méthode arbitraire. À remplacer par une liste blanche contrôleur → actions.
2. **Identifiants MySQL en clair** dans `configs/mysql_config.class.php` (hébergement de production) : à sortir du dépôt (fichier non versionné).
3. **Suppressions par lien GET** dans l'administration (`supprimerProduit`, etc.) sans jeton : exposé au CSRF.
4. **Cookie `login_admin`** : posé avec le login en clair, jamais relu (« connexion automatique » inopérante).
5. Mots de passe **hachés en SHA-1 sans sel**.
6. L'administration n'est protégée que si chaque action appelle `verifierAdmin()` : c'est bien le cas aujourd'hui, mais `afficherIndexAdmin` affiche le formulaire de connexion plutôt qu'un refus, et rien n'empêche d'oublier l'appel sur une future action.
