# TechDefense : boutique en ligne (site web)

Site de e-commerce de **TechDefense**, une boutique de matériel technologique et de défense (drones, cyber et IA, optique…). Il est écrit en **PHP MVC** avec une base **MySQL** accédée par PDO, sans framework.

Les visiteurs parcourent le catalogue par catégories, remplissent un panier et, une fois connectés avec un compte client, passent commande. Les administrateurs disposent d'une zone de gestion du catalogue, des clients, des fournisseurs et des commandes.

Le back office Windows (C#) qui gère la même base se trouve dans le dépôt `cuenca_techdefense_windows`.

## Fonctionnalités

**Côté boutique**
- Catalogue par catégories, avec recherche et autocomplétion (Ajax)
- Panier
- Commande réservée aux clients connectés, qui commandent uniquement pour eux-mêmes
- Récapitulatif de confirmation de commande
- Formulaire de contact
- Visionneuses 3D (Three.js) de modèles `.glb` : Rafale, Mirage, FAMAS, Haas, radar
- Historique des modifications de prix d'un produit

**Côté administration**
- Connexion par session et cookie, limitée à 5 échecs par session
- Gestion des catégories, produits, fournisseurs, clients et commandes (ajout, modification, suppression)
- Tableau de bord avec statistiques
- Téléchargement de l'installateur du back office Windows, réservé aux administrateurs

## Architecture

Un **point d'entrée unique**, `index.php`, reçoit toutes les requêtes sous la forme `index.php?controleur=Xxx&action=yyy`. Sans paramètre, la page d'accueil s'affiche.

```
navigateur ──► index.php ──► contrôleur ──► modèle ──► MySQL
                                 │
                                 └──► vue ──► navigateur
```

Règle du MVC respectée : une vue n'appelle jamais un modèle. Le contrôleur remplit `VariablesGlobales`, la vue ne fait que l'afficher.

```
.
├── index.php                  Point d'entrée et routage (liste blanche de contrôleurs)
├── application/
│   ├── controleurs/           Accueil, Produit, Panier, Commande, Contact, Admin, Ajax
│   ├── modeles/               ModelePDO (classe mère), Categorie, Produit, Client, Fournisseur, Commande, Utilisateur, Panier
│   └── vues/
│       ├── permanentes/       Entête, menu des catégories, connexion, pied de page, visionneuse 3D
│       ├── partie_admin/      Pages d'administration
│       └── *.inc.php          Pages publiques (accueil, produits, panier, commande, contact…)
├── configs/
│   ├── chemins.class.php          Chemins de l'application
│   ├── mysql_config.class.php     Connexion MySQL
│   ├── variables_globales.class.php  Données échangées entre contrôleurs et vues
│   └── *.sql                      Scripts de la base (voir ci-dessous)
├── installateur/              Installateur du back office, accès direct interdit par .htaccess
└── public/
    ├── js/                    ajax.js (autocomplétion, vérification d'e-mail) et validation.js (contrôle des formulaires)
    ├── models/                Modèles 3D .glb
    └── styles/                Feuilles de style
```

### Sécurité

- Seuls les contrôleurs de la liste blanche sont chargés : le nom reçu dans l'URL n'est jamais utilisé tel quel.
- Les méthodes privées ne sont pas appelables par l'URL.
- Chaque action d'administration commence par une vérification de la session.
- Les identifiants MySQL ne sont pas dans le dépôt : ils viennent de variables d'environnement ou de `configs/config.local.php`, fichier ignoré par Git.
- L'installateur n'est servi que par l'administration.

## Base de données

| Fichier (dans `configs/`) | Rôle |
|---|---|
| `cuenca_techdefense.sql` | Création de la base `cuenca_techdefense` avec des données d'exemple |
| `cuenca_techdefense_serveur.sql` | Traitements côté serveur : table d'historique, fonction `fn_total_commande`, procédures `sp_produits_par_categorie`, `sp_commandes_client`, `sp_ajouter_ligne_commande`, triggers `trg_produit_prix_historique`, `trg_ligne_quantite_valide` |
| `hostinger_1_…` à `hostinger_4_…` | Mise en place sur l'hébergement Hostinger, à importer dans l'ordre : tables, procédures, triggers, comptes utilisateurs (employés ou clients), comptes clients |

À importer dans l'ordre, dans phpMyAdmin. Sur un hébergement qui interdit les triggers (erreur 1419), le site fonctionne quand même avec du SQL équivalent.

## Installation en local

### Prérequis

- PHP 7 ou plus
- WampServer ou XAMPP, avec MySQL

### Étapes

1. Copier le dépôt dans le dossier web du serveur (par exemple `www/cuenca_techdefense_web`).
2. Dans phpMyAdmin, importer `configs/cuenca_techdefense.sql`, puis `configs/cuenca_techdefense_serveur.sql`.
3. Vérifier la connexion MySQL. Par défaut : serveur `localhost`, base `cuenca_techdefense`, utilisateur `root` sans mot de passe (valeurs de WampServer).
4. Ouvrir <http://localhost/cuenca_techdefense_web/>.

### Sur un hébergement

Créer le fichier `configs/config.local.php` (ignoré par Git) avec les identifiants MySQL de l'hébergeur :

```php
<?php
return [
    'serveur'      => '...',
    'base'         => '...',
    'utilisateur'  => '...',
    'mot_de_passe' => '...',
];
```

On peut aussi les fournir avec les variables d'environnement `TD_SERVEUR`, `TD_BASE`, `TD_UTILISATEUR` et `TD_MOT_DE_PASSE`.

## Technologies

PHP · MVC · POO · PDO · MySQL · JavaScript (Ajax, validation de formulaires) · Three.js · HTML5 · CSS3

## Auteur

**Mathieu Cuenca** · [GitHub](https://github.com/XVI-mathieu)
