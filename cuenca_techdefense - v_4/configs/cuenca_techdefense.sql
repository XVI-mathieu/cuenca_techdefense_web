-- ============================================
-- BASE DE DONNÉES : cuenca_techdefense
-- TechDefense — Nouvelles Technologies Militaires & Civiles
-- VERSION ÉTENDUE : 100 clients, 90 produits, commandes
-- ============================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS historique_prix;
DROP TABLE IF EXISTS lignedecommande;
DROP TABLE IF EXISTS commande;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS client;
DROP TABLE IF EXISTS fournisseur;
DROP TABLE IF EXISTS utilisateur;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- TABLE : categorie
-- ============================================
CREATE TABLE categorie (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- ============================================
-- TABLE : fournisseur
-- ============================================
CREATE TABLE fournisseur (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(30),
    rue         VARCHAR(255),
    codePostal  INT,
    ville       VARCHAR(255),
    tel         VARCHAR(20),
    email       VARCHAR(50)
) ENGINE=InnoDB;

-- ============================================
-- TABLE : produit
-- ============================================
CREATE TABLE produit (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(50),
    description   VARCHAR(100),
    prix          DECIMAL(8,2),
    image         VARCHAR(100),
    idCategorie   INT,
    idFournisseur INT,
    FOREIGN KEY (idCategorie)   REFERENCES categorie(id),
    FOREIGN KEY (idFournisseur) REFERENCES fournisseur(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE : client
-- ============================================
CREATE TABLE client (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(30),
    prenom      VARCHAR(30),
    rue         VARCHAR(255),
    codePostal  INT,
    ville       VARCHAR(255),
    tel         VARCHAR(20),
    email       VARCHAR(50)
) ENGINE=InnoDB;

-- ============================================
-- TABLE : commande
-- ============================================
CREATE TABLE commande (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    date     VARCHAR(50),
    idClient INT,
    FOREIGN KEY (idClient) REFERENCES client(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE : lignedecommande
-- ============================================
CREATE TABLE lignedecommande (
    idCommande INT,
    idProduit  INT,
    quantite   INT,
    PRIMARY KEY (idCommande, idProduit),
    FOREIGN KEY (idCommande) REFERENCES commande(id),
    FOREIGN KEY (idProduit)  REFERENCES produit(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE : utilisateur
-- ============================================
CREATE TABLE utilisateur (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    login      VARCHAR(50) NOT NULL UNIQUE,
    passe      VARCHAR(40) NOT NULL,
    email      VARCHAR(100) NULL,
    isAdmin    TINYINT(1) DEFAULT 0,
    role       VARCHAR(20) NOT NULL DEFAULT 'lecteur',                 -- employé : lecteur, gestionnaire ou admin
    typeCompte ENUM('employe', 'client') NOT NULL DEFAULT 'employe',   -- un compte est celui d'un employé OU d'un client
    idClient   INT NULL,                                               -- renseigné seulement pour un compte client
    FOREIGN KEY (idClient) REFERENCES client(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- ADMIN (employé)  login: admin / mdp: admin123
-- ============================================
INSERT INTO utilisateur(login, passe, isAdmin, role, typeCompte)
VALUES('admin', 'f865b53623b121fd34ee5426c792e5c33af8c227', 1, 'admin', 'employe');

-- ============================================
-- CATÉGORIES
-- ============================================
INSERT INTO categorie(libelle) VALUES
('Drones'),
('Cyber & IA'),
('Vision & Optique'),
('Protection'),
('Comm. Tactique'),
('Robotique'),
('Energie'),
('Civil Tech');

-- ============================================
-- FOURNISSEURS
-- ============================================
INSERT INTO fournisseur(nom, rue, codePostal, ville, tel, email) VALUES
('Thales Group',      '4 av. du Recteur Poincaré', 75016, 'Paris',     '0157778888', 'contact@thalesgroup.com'),
('Safran Defense',    '2 bd du Général Martial', 92100, 'Boulogne',     '0146847700', 'info@safran.fr'),
('ArianeGroup',       '1 place de l''Europe',    78130, 'Les Mureaux', '0134607000', 'contact@ariane.group'),
('Nexter Systems',    '13 route de la Minière',  78034, 'Versailles',  '0139072000', 'info@nexter-group.fr'),
('Airbus Defence',    '2 rond-point Dewoitine',  31700, 'Toulouse',    '0561935000', 'defense@airbus.com'),
('MBDA France',       '1 av. Réaumur',           92350, 'Le Plessis',  '0146291000', 'contact@mbda.fr'),
('CivTech Solutions', '22 rue de la Innovation', 69007, 'Lyon',        '0472101515', 'sales@civtech.fr');

-- ============================================
-- PRODUITS ORIGINAUX — Drones (idCategorie=1)
-- ============================================
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('DroneSentinel X1',    'Drone de surveillance autonome, portée 15km, caméra 4K + IR',  4999.99, 'drone_sentinel_x1.jpg',    1, 1),
('SwarmBot Mini',       'Drone d''essaim micro, IA embarquée, déploiement en 30s',       1299.99, 'swarmbot_mini.jpg',        1, 5),
('AquaDrone D7',        'Drone sous-marin exploration, profondeur 200m, sonar HD',       8750.00, 'aquadrone_d7.jpg',         1, 2),
('VerticalStrike V2',   'VTOL furtif longue endurance, 6h de vol, charge utile 3kg',    15999.99,'verticalstrike_v2.jpg',    1, 5),
('MicroReco 360',       'Drone de reconnaissance poche, déploiement 10s, vision 360°',    899.00, 'microreco_360.jpg',        1, 7);

-- PRODUITS ORIGINAUX — Cyber & IA (idCategorie=2)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('CyberShield Pro',     'Système IA détection d''intrusion réseau en temps réel',        3499.99, 'cybershield_pro.jpg',      2, 1),
('QuantumCrypt Q5',     'Module chiffrement quantique, clés 256 qubits, certifié ANSSI', 12499.00,'quantumcrypt_q5.jpg',     2, 1),
('TacticalAI Core',     'Processeur IA edge computing militaire, -40°C à +85°C',         5999.00, 'tacticalai_core.jpg',     2, 3),
('DataVault X',         'Boîtier stockage chiffré AES-512, destruction auto en cas d''alerte', 799.99, 'datavault_x.jpg',    2, 7),
('NeuralScan Engine',   'IA reconnaissance faciale + comportementale, RGPD conforme',    2999.99, 'neuralscan_engine.jpg',   2, 7);

-- PRODUITS ORIGINAUX — Vision & Optique (idCategorie=3)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('NightHawk TH400',     'Caméra thermique militaire, portée 4km, détection humaine',     6800.00, 'nighthawk_th400.jpg',     3, 2),
('OptoSight 12x',       'Lunette de visée numérique 4K, calculateur balistique intégré', 2350.00, 'optosight_12x.jpg',       3, 4),
('HoloVisor MK3',       'Visière tête haute holographique, affichage AR tactique',        4100.00, 'holovisor_mk3.jpg',       3, 1),
('LiDAR Scout Pro',     'Capteur LiDAR 360° longue portée, cartographie 3D temps réel',  9999.00, 'lidar_scout_pro.jpg',     3, 5),
('MicroLens Spy',       'Caméra miniature sans fil 4K, autonomie 48h, résistante à l''eau', 449.99,'microlens_spy.jpg',      3, 7);

-- PRODUITS ORIGINAUX — Protection (idCategorie=4)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('ArmorPlex NanoSuit',  'Gilet balistique nanofibre NIJ IV, poids 3,2kg ultra-léger',    1899.00, 'armorplex_nanosuit.jpg',  4, 4),
('BlastShield v4',      'Bouclier antiexplosif composite, résiste IED jusqu''à 5kg',      3200.00, 'blastshield_v4.jpg',     4, 4),
('EMPGuard Cage',       'Cage de Faraday portable, protection EMP pour équipements',       599.99, 'empguard_cage.jpg',      4, 1),
('CBRNMask F3',         'Masque NRBC filtration P3+, protection agents chimiques & bio',   399.00, 'cbrnmask_f3.jpg',        4, 6),
('ArmorBot Shield',     'Bouclier robotisé télécommandé, résistance 7.62mm, caméra HD',  7500.00, 'armorbot_shield.jpg',    4, 4);

-- PRODUITS ORIGINAUX — Communication Tactique (idCategorie=5)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('TacRadio ST8',        'Radio tactique chiffrée OTAN, portée 50km, brouillage anti-jam', 1499.99,'tacradio_st8.jpg',       5, 1),
('MeshNet Node X',      'Nœud réseau maillé militaire, déploiement 60s, WiFi 6E chiffré',  899.00, 'meshnet_node_x.jpg',    5, 1),
('SatComm Micro',       'Terminal communication satellitaire de poche, Starlink + milsec', 2199.00,'satcomm_micro.jpg',     5, 3),
('JammerStop J9',       'Détecteur et neutraliseur de brouillage RF, gamme 20MHz-6GHz',   3750.00, 'jammerstop_j9.jpg',    5, 6),
('CryptoPhone TD1',     'Smartphone durci chiffrement bout en bout, IP68, certifié DGA',   1650.00,'cryptophone_td1.jpg',   5, 7);

-- PRODUITS ORIGINAUX — Robotique (idCategorie=6)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('GroundBot RX3',       'Robot terrestre déminage télécommandé, bras manipulateur 6-axes', 18500.00,'groundbot_rx3.jpg',   6, 4),
('ExoSkel Cargo v2',    'Exosquelette logistique, charge max 80kg, autonomie 8h',          9800.00, 'exoskel_cargo_v2.jpg',6, 2),
('NanoBot Med',         'Micro-robot chirurgie d''urgence téléguidée sur le terrain',      22000.00,'nanobot_med.jpg',     6, 7),
('SpiderDrone R6',      'Robot araignée 6 pattes exploration terrain accidenté, IA',       6400.00, 'spiderdrone_r6.jpg',  6, 5),
('LogiArm Pro',         'Bras robotique autonome logistique, tri et transport de caisses',  4200.00,'logiarm_pro.jpg',     6, 7);

-- PRODUITS ORIGINAUX — Energie (idCategorie=7)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('SolarPack Tactical',  'Panneau solaire pliable militaire 300W, charge USB-C & 12V',      349.99, 'solarpack_tactical.jpg', 7, 7),
('PowerCell H2 Pro',    'Pile à combustible hydrogène portable 1kW, 72h d''autonomie',    2499.00, 'powercell_h2_pro.jpg',   7, 3),
('EMP Pulse Shield',    'Générateur protection EMP actif, rayon 50m, déclenchement 0.1s', 8900.00, 'emp_pulse_shield.jpg',   7, 6),
('ThermoGen X',         'Générateur thermoélectrique corporal, recharge devices via chaleur', 199.99,'thermogen_x.jpg',     7, 7),
('BattleBank 50k',      'Batterie externe ultra robuste 50000mAh, IP67, choc résistant',    149.99, 'battlebank_50k.jpg',    7, 7);

-- PRODUITS ORIGINAUX — Civil Tech (idCategorie=8)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('SmartHelmet Pro',     'Casque connecté chantier : IA détection danger, GPS, WiFi',       899.00, 'smarthelmet_pro.jpg',    8, 7),
('BodyCam 4K Ultra',    'Caméra corporelle police/sécurité, 4K HDR, GPS, 12h batterie',    599.99, 'bodycam_4k_ultra.jpg',   8, 7),
('DriveShield DAS',     'Système anticollision véhicule civil, IA prédictive, LiDAR',     1299.00, 'driveshield_das.jpg',   8, 7),
('AirPure CBR',         'Purificateur d''air CBRN portable, alarme détection gaz toxiques', 399.00, 'airpure_cbr.jpg',      8, 7),
('MediScan AI',         'Scanner diagnostic IA portable, ECG + O2 + glycémie en 30s',      749.99, 'mediscan_ai.jpg',       8, 7);

-- ============================================
-- 50 NOUVEAUX PRODUITS
-- ============================================

-- Nouveaux Drones (idCategorie=1)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('StealthWing S3',      'Drone ailé furtif, signature radar minimale, portée 80km',       24999.99,'stealthwing_s3.jpg',     1, 5),
('OctoSurveillance',    'Drone octorotor surveillance urbaine, 8h vol, zoom 30x optique',  6200.00, 'octo_surveillance.jpg', 1, 1),
('IceDrone Arctic',     'Drone opérations polaires, résistant -50°C, dégivrage actif',    11500.00, 'icedrone_arctic.jpg',   1, 2),
('SwarmCommander SC1',  'Hub de contrôle essaim jusqu''à 50 drones simultanés',            8800.00, 'swarmcommander_sc1.jpg',1, 1),
('CargoLift CL5',       'Drone cargo VTOL, charge utile 10kg, livraison tactique 20km',    9400.00, 'cargolift_cl5.jpg',     1, 5),
('NanoFly NF1',         'Drone de poche 50g, déploiement 5s, caméra 1080p, autonomie 20min', 299.00,'nanofly_nf1.jpg',     1, 7);

-- Nouveaux Cyber & IA (idCategorie=2)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('PenTest AI Suite',    'Suite de test de pénétration IA automatisé, certifiée ANSSI',    7499.00, 'pentest_ai_suite.jpg',   2, 1),
('SentinelNode MK2',    'Serveur edge sécurisé IA, traitement 10Gbps, chiffrement HW',    9200.00, 'sentinelnode_mk2.jpg',   2, 3),
('DeepFake Detector',   'Détecteur IA deepfake audio/vidéo, précision 99.2%',             1800.00, 'deepfake_detector.jpg',  2, 7),
('CyberHunter Pro',     'Plateforme chasse aux menaces APT, corrélation SIEM intégrée',   5500.00, 'cyberhunter_pro.jpg',    2, 1),
('AIThreat Analyzer',   'Analyseur de menaces IA, ingestion 1M events/sec, alertes ML',   4300.00, 'aithreat_analyzer.jpg',  2, 7);

-- Nouveaux Vision & Optique (idCategorie=3)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('ThermoSight T800',    'Bi-oculaire thermique, fusion visible/IR, portée détection 6km',  9800.00, 'thermosight_t800.jpg',  3, 2),
('NightScope NS5',      'Lunette vision nocturne Gen3+, gain 50000x, auto-brillance',      3600.00, 'nightscope_ns5.jpg',    3, 2),
('LaserRange LR3',      'Télémètre laser militaire, portée 10km, précision ±1m, IP67',    2100.00, 'laserrange_lr3.jpg',    3, 4),
('SpectroEye SE2',      'Caméra hyperspectrale portable, détection matières dangereuses',  14500.00,'spectroeye_se2.jpg',    3, 1),
('DroneEye Tracker',    'Système poursuite automatique drones hostiles, IA, 360°',         6700.00, 'droneeye_tracker.jpg',  3, 1);

-- Nouvelles Protection (idCategorie=4)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('HelmShield HX2',      'Casque balistique intégral IIIA+ avec visière AR intégrée',      2400.00, 'helmshield_hx2.jpg',    4, 4),
('FireStop Suit F2',    'Combinaison anti-feu militaire, résistance 1000°C, 30 min',       1750.00, 'firestop_suit_f2.jpg',  4, 6),
('KneePad Tactique',    'Genouillères tactiques renforcées, absorption choc 5kJ',            89.99, 'kneepad_tactique.jpg',  4, 7),
('AntiDrone Shield',    'Bouclier électronique anti-drone, brouillage ciblé 500m',         4950.00, 'antidrone_shield.jpg',  4, 1),
('CamoSuit Adaptive',   'Combinaison camouflage adaptatif thermique, 8 profils terrain',   3300.00, 'camosuit_adaptive.jpg', 4, 2);

-- Nouvelles Communication Tactique (idCategorie=5)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('TacRepeater TR3',     'Répéteur tactique portable, extension portée radio ×10, IP68',   1250.00, 'tacrepeater_tr3.jpg',   5, 1),
('SkyLink HAPS',        'Terminal liaison stratosphérique HAPS, débit 100Mbps',           18000.00, 'skylink_haps.jpg',      5, 3),
('SecureMesh Pro',      'Kit réseau maillé sécurisé 16 nœuds, chiffrement AES-256',       6800.00, 'securemesh_pro.jpg',    5, 1),
('DataBurst Micro',     'Émetteur burst données chiffré, transmission 1Go en 2s',          2900.00, 'databurst_micro.jpg',   5, 3),
('VoiceShield VS1',     'Module chiffrement vocal temps réel, compatible tous radios',      750.00, 'voiceshield_vs1.jpg',   5, 7);

-- Nouvelles Robotique (idCategorie=6)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('AquaBot Rescue',      'Robot nageur secours autonome, portée 2km, capteurs vitaux',     12500.00, 'aquabot_rescue.jpg',    6, 2),
('SerpentBot SB2',      'Robot serpentin infiltration, diamètre 5cm, caméra HD, 4h',       7800.00, 'serpentbot_sb2.jpg',    6, 7),
('CargoMule CM4',       'Robot mule logistique quadrupède, charge 150kg, terrain 45°',    28000.00, 'cargomule_cm4.jpg',     6, 2),
('MedBot Field',        'Robot médical terrain, défibrillateur + bandage auto + IA diag', 16000.00, 'medbot_field.jpg',      6, 7),
('SurveillanceBot SB3', 'Robot de patrouille autonome, IA détection intrusion, 12h',      11200.00, 'surveillancebot_sb3.jpg',6, 4);

-- Nouvelles Energie (idCategorie=7)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('WindGen Micro',       'Éolienne portable 200W, déploiement 5min, charge USB et 12V',     480.00, 'windgen_micro.jpg',     7, 7),
('NuclearCell NC1',     'Cellule isotopique longue durée 10W, autonomie 10 ans, blindée',  9900.00, 'nuclearcell_nc1.jpg',   7, 3),
('SuperCap Pack',       'Pack supercondensateurs 5kJ, recharge 10s, 1M cycles, IP67',     1200.00, 'supercap_pack.jpg',     7, 7),
('HydroPack HP3',       'Générateur hydrogène électrolyseur, prod 50L H2/h, portable',    3800.00, 'hydropack_hp3.jpg',     7, 3),
('SolarFlex SF1',       'Film solaire flexible 150W/m², adhésif, découpe sur mesure',      220.00, 'solarflex_sf1.jpg',     7, 7);

-- Nouvelles Civil Tech (idCategorie=8)
INSERT INTO produit(nom, description, prix, image, idCategorie, idFournisseur) VALUES
('FireAlert FA2',       'Détecteur incendie IA multi-capteurs, alerte sous 3s, IP65',      180.00, 'firealert_fa2.jpg',     8, 7),
('CrowdControl CC1',    'Système gestion foule IA, comptage, flux, détection anomalie',   3400.00, 'crowdcontrol_cc1.jpg',  8, 7),
('TacticStretch TS1',   'Brancard tactique ultra-léger 1,8kg, charge 200kg, pliable 30s',  220.00, 'tacticstretch_ts1.jpg', 8, 6),
('EchoLocator EL1',     'Détecteur victimes sous décombres, radar UWB, portée 5m',        4200.00, 'echolocator_el1.jpg',   8, 1),
('SafeZone Beacon',     'Balise sécurité zone sinistrée, GPS + LoRa, autonomie 30j',       350.00, 'safezone_beacon.jpg',   8, 7);

-- ============================================
-- 100 CLIENTS
-- ============================================
INSERT INTO client(nom, prenom, rue, codePostal, ville, tel, email) VALUES
('Dupont',      'Jean',       '12 rue de la Paix',            75001, 'Paris',          '0600000001', 'jean.dupont@email.fr'),
('Martin',      'Sophie',     '5 avenue Foch',                69006, 'Lyon',           '0600000002', 'sophie.martin@email.fr'),
('Bernard',     'Pierre',     '8 boulevard Victor Hugo',      13001, 'Marseille',      '0600000003', 'pierre.bernard@email.fr'),
('Leroy',       'Claire',     '3 place du Capitole',          31000, 'Toulouse',       '0600000004', 'claire.leroy@email.fr'),
('Moreau',      'Luc',        '17 rue de la République',      59000, 'Lille',          '0600000005', 'luc.moreau@email.fr'),
('Girard',      'Isabelle',   '22 rue Nationale',             67000, 'Strasbourg',     '0600000006', 'isabelle.girard@email.fr'),
('Rousseau',    'Thomas',     '9 allée des Roses',            44000, 'Nantes',         '0600000007', 'thomas.rousseau@email.fr'),
('Petit',       'Marie',      '34 avenue Gambetta',           33000, 'Bordeaux',       '0600000008', 'marie.petit@email.fr'),
('Durand',      'Nicolas',    '7 rue du Commerce',            06000, 'Nice',           '0600000009', 'nicolas.durand@email.fr'),
('Laurent',     'Céline',     '19 rue des Fleurs',            76000, 'Rouen',          '0600000010', 'celine.laurent@email.fr'),
('Fontaine',    'Julien',     '45 boulevard Haussmann',       75009, 'Paris',          '0600000011', 'julien.fontaine@email.fr'),
('Chevalier',   'Aurélie',    '11 rue Pasteur',               38000, 'Grenoble',       '0600000012', 'aurelie.chevalier@email.fr'),
('Garnier',     'Maxime',     '6 place Bellecour',            69002, 'Lyon',           '0600000013', 'maxime.garnier@email.fr'),
('Faure',       'Sandrine',   '3 avenue de la Mer',           34000, 'Montpellier',    '0600000014', 'sandrine.faure@email.fr'),
('Blanc',       'Antoine',    '88 rue de la Liberté',         21000, 'Dijon',          '0600000015', 'antoine.blanc@email.fr'),
('Morel',       'Émilie',     '14 rue du Général de Gaulle',  57000, 'Metz',           '0600000016', 'emilie.morel@email.fr'),
('Simon',       'François',   '2 allée du Lac',               74000, 'Annecy',         '0600000017', 'francois.simon@email.fr'),
('Michel',      'Laetitia',   '30 boulevard Michelet',        13008, 'Marseille',      '0600000018', 'laetitia.michel@email.fr'),
('Lefebvre',    'Romain',     '18 rue des Alpes',             73000, 'Chambéry',       '0600000019', 'romain.lefebvre@email.fr'),
('Robert',      'Nathalie',   '55 rue du Moulin',             29000, 'Quimper',        '0600000020', 'nathalie.robert@email.fr'),
('Richard',     'Damien',     '8 avenue de la Gare',          87000, 'Limoges',        '0600000021', 'damien.richard@email.fr'),
('Marchand',    'Hélène',     '27 rue des Minimes',           31000, 'Toulouse',       '0600000022', 'helene.marchand@email.fr'),
('Clement',     'Sébastien',  '5 impasse de la Source',       63000, 'Clermont-Ferrand','0600000023','sebastien.clement@email.fr'),
('Gauthier',    'Véronique',  '33 avenue Carnot',             21000, 'Dijon',          '0600000024', 'veronique.gauthier@email.fr'),
('Dumont',      'Alexis',     '12 rue de la Forêt',           54000, 'Nancy',          '0600000025', 'alexis.dumont@email.fr'),
('Lemaire',     'Stéphanie',  '9 avenue du Parc',             69003, 'Lyon',           '0600000026', 'stephanie.lemaire@email.fr'),
('Giraud',      'Christophe', '44 rue des Lilas',             93100, 'Montreuil',      '0600000027', 'christophe.giraud@email.fr'),
('Bonnet',      'Mathilde',   '21 route de la Côte',          06400, 'Cannes',         '0600000028', 'mathilde.bonnet@email.fr'),
('Renard',      'Kevin',      '16 rue de la Tour',            75004, 'Paris',          '0600000029', 'kevin.renard@email.fr'),
('Gilles',      'Patricia',   '3 chemin des Vignes',          33250, 'Pauillac',       '0600000030', 'patricia.gilles@email.fr'),
('Roux',        'Olivier',    '7 rue du Stade',               45000, 'Orléans',        '0600000031', 'olivier.roux@email.fr'),
('Perrin',      'Agnès',      '52 avenue Jean Jaurès',        31200, 'Toulouse',       '0600000032', 'agnes.perrin@email.fr'),
('Charrier',    'Guillaume',  '18 rue de la Croix',           49000, 'Angers',         '0600000033', 'guillaume.charrier@email.fr'),
('Lacroix',     'Morgane',    '1 place du Marché',            68000, 'Colmar',         '0600000034', 'morgane.lacroix@email.fr'),
('Guerin',      'Edouard',    '10 rue des Artisans',          35000, 'Rennes',         '0600000035', 'edouard.guerin@email.fr'),
('Masson',      'Virginie',   '25 rue du Port',               56100, 'Lorient',        '0600000036', 'virginie.masson@email.fr'),
('Picard',      'Fabien',     '4 avenue Faidherbe',           59800, 'Lille',          '0600000037', 'fabien.picard@email.fr'),
('Collet',      'Laura',      '38 rue de la Poste',           37000, 'Tours',          '0600000038', 'laura.collet@email.fr'),
('Arnaud',      'Bertrand',   '6 allée des Cerisiers',        86000, 'Poitiers',       '0600000039', 'bertrand.arnaud@email.fr'),
('Bourgeois',   'Sylvie',     '17 rue des Écoles',            80000, 'Amiens',         '0600000040', 'sylvie.bourgeois@email.fr'),
('Carpentier',  'Benoît',     '29 boulevard de la Marne',     02100, 'Saint-Quentin',  '0600000041', 'benoit.carpentier@email.fr'),
('Lebrun',      'Marine',     '8 rue du Château',             76200, 'Dieppe',         '0600000042', 'marine.lebrun@email.fr'),
('Aubert',      'Frédéric',   '13 avenue de la Paix',         51100, 'Reims',          '0600000043', 'frederic.aubert@email.fr'),
('Maillard',    'Coralie',    '5 passage de l''Avenir',       75011, 'Paris',          '0600000044', 'coralie.maillard@email.fr'),
('Tessier',     'Thierry',    '41 rue Ampère',                69100, 'Villeurbanne',   '0600000045', 'thierry.tessier@email.fr'),
('Guillot',     'Lucie',      '14 avenue des Sports',         38400, 'Saint-Martin',   '0600000046', 'lucie.guillot@email.fr'),
('Favre',       'Pascal',     '3 chemin du Moulin',           74100, 'Annemasse',      '0600000047', 'pascal.favre@email.fr'),
('Hubert',      'Noemie',     '22 rue des Peupliers',         54500, 'Vandœuvre',      '0600000048', 'noemie.hubert@email.fr'),
('Breton',      'Eric',       '9 rue des Jardins',            44300, 'Nantes',         '0600000049', 'eric.breton@email.fr'),
('Leger',       'Amandine',   '7 impasse du Bois',            85000, 'La Roche-sur-Yon','0600000050','amandine.leger@email.fr'),
('Muller',      'Stephan',    '33 rue du Rhin',               67100, 'Strasbourg',     '0600000051', 'stephan.muller@email.fr'),
('Schmitt',     'Elodie',     '18 route du Vin',              68250, 'Rouffach',       '0600000052', 'elodie.schmitt@email.fr'),
('Wagner',      'Ludovic',    '5 rue de la Cathédrale',       67000, 'Strasbourg',     '0600000053', 'ludovic.wagner@email.fr'),
('Adam',        'Camille',    '12 avenue du Général Leclerc', 14000, 'Caen',           '0600000054', 'camille.adam@email.fr'),
('Millet',      'Sylvain',    '26 rue de l''Église',          72000, 'Le Mans',        '0600000055', 'sylvain.millet@email.fr'),
('Brun',        'Nadège',     '4 avenue des Pins',            83000, 'Toulon',         '0600000056', 'nadege.brun@email.fr'),
('Henry',       'Joachim',    '11 rue Victor Hugo',           76600, 'Le Havre',       '0600000057', 'joachim.henry@email.fr'),
('Lefranc',     'Pauline',    '8 route de Lyon',              01000, 'Bourg-en-Bresse','0600000058', 'pauline.lefranc@email.fr'),
('Vidal',       'Quentin',    '3 avenue de l''Europe',        34500, 'Béziers',        '0600000059', 'quentin.vidal@email.fr'),
('Mercier',     'Isabeau',    '17 rue des Lilas',             42000, 'Saint-Étienne',  '0600000060', 'isabeau.mercier@email.fr'),
('Barbier',     'Arnaud',     '20 chemin des Pins',           06560, 'Valbonne',       '0600000061', 'arnaud.barbier@email.fr'),
('Dupuis',      'Cindy',      '6 rue du Moulin à Vent',       59300, 'Valenciennes',   '0600000062', 'cindy.dupuis@email.fr'),
('Fournier',    'Adrien',     '15 avenue des Fleurs',         83600, 'Fréjus',         '0600000063', 'adrien.fournier@email.fr'),
('Roy',         'Angélique',  '29 rue du Bac',                75007, 'Paris',          '0600000064', 'angelique.roy@email.fr'),
('Lemoine',     'Charles',    '41 chemin des Oliviers',       13300, 'Salon-de-Pce',   '0600000065', 'charles.lemoine@email.fr'),
('Pelletier',   'Doriane',    '7 allée des Mimosas',          06600, 'Antibes',        '0600000066', 'doriane.pelletier@email.fr'),
('Gerard',      'Florian',    '14 rue du Stade',              60000, 'Beauvais',        '0600000067', 'florian.gerard@email.fr'),
('Andre',       'Eva',        '3 place des Vosges',           75003, 'Paris',          '0600000068', 'eva.andre@email.fr'),
('Perrot',      'Grégory',    '52 avenue Joffre',             18000, 'Bourges',        '0600000069', 'gregory.perrot@email.fr'),
('Denis',       'Inès',       '9 rue Émile Zola',             94000, 'Créteil',        '0600000070', 'ines.denis@email.fr'),
('Thomas',      'Jonathan',   '23 boulevard des Maréchaux',   92200, 'Neuilly-s-Seine','0600000071', 'jonathan.thomas@email.fr'),
('Colin',       'Karine',     '16 rue de la Moselle',         57200, 'Sarreguemines',  '0600000072', 'karine.colin@email.fr'),
('Riviere',     'Laurent',    '8 avenue du Lac',              73100, 'Aix-les-Bains',  '0600000073', 'laurent.riviere@email.fr'),
('Schneider',   'Mélanie',    '5 rue du Palais',              68100, 'Mulhouse',       '0600000074', 'melanie.schneider@email.fr'),
('Boucher',     'Noé',        '37 rue de la Bonne Mère',      13002, 'Marseille',      '0600000075', 'noe.boucher@email.fr'),
('Gros',        'Ophélie',    '12 chemin de la Fontaine',     84000, 'Avignon',        '0600000076', 'ophelie.gros@email.fr'),
('Morin',       'Philippe',   '4 allée des Charmes',          28000, 'Chartres',       '0600000077', 'philippe.morin@email.fr'),
('Jacquet',     'Quitterie',  '18 rue des Capucins',          33000, 'Bordeaux',       '0600000078', 'quitterie.jacquet@email.fr'),
('Benoit',      'Raphaël',    '7 avenue de la République',    94200, 'Ivry-sur-Seine', '0600000079', 'raphael.benoit@email.fr'),
('Bertrand',    'Sandrine',   '25 rue Molière',               78000, 'Versailles',     '0600000080', 'sandrine.bertrand@email.fr'),
('Prevost',     'Timothée',   '11 route de Brest',            56000, 'Vannes',         '0600000081', 'timothee.prevost@email.fr'),
('Poulain',     'Ursula',     '33 rue Saint-Jean',            76130, 'Mont-Saint-Aignan','0600000082','ursula.poulain@email.fr'),
('Aubry',       'Vincent',    '6 allée des Saules',           77000, 'Melun',          '0600000083', 'vincent.aubry@email.fr'),
('Bourdin',     'Wendy',      '14 rue des Capucines',         75002, 'Paris',          '0600000084', 'wendy.bourdin@email.fr'),
('Vallet',      'Xavier',     '9 avenue du Président Wilson', 68200, 'Mulhouse',       '0600000085', 'xavier.vallet@email.fr'),
('Sauvage',     'Yasmine',    '2 passage des Arts',           69007, 'Lyon',           '0600000086', 'yasmine.sauvage@email.fr'),
('Barre',       'Zacharie',   '17 rue de la Grange',          61000, 'Alençon',        '0600000087', 'zacharie.barre@email.fr'),
('Caron',       'Alexia',     '28 rue des Remparts',          64100, 'Bayonne',        '0600000088', 'alexia.caron@email.fr'),
('Poirier',     'Baptiste',   '5 avenue de la Côte',          17000, 'La Rochelle',    '0600000089', 'baptiste.poirier@email.fr'),
('Grondin',     'Chloé',      '13 rue des Palmiers',          97400, 'Saint-Denis',    '0600000090', 'chloe.grondin@email.fr'),
('Tanguy',      'David',      '7 avenue Aristide Briand',     22000, 'Saint-Brieuc',   '0600000091', 'david.tanguy@email.fr'),
('Bisson',      'Elisa',      '30 rue du Général Foy',        75008, 'Paris',          '0600000092', 'elisa.bisson@email.fr'),
('Chollet',     'Florent',    '4 chemin de la Reine',         91000, 'Évry',           '0600000093', 'florent.chollet@email.fr'),
('Drouet',      'Gaelle',     '21 rue des Fontaines',         72200, 'La Flèche',      '0600000094', 'gaelle.drouet@email.fr'),
('Evrard',      'Hugo',       '8 allée du Château',           10000, 'Troyes',         '0600000095', 'hugo.evrard@email.fr'),
('Favier',      'Ingrid',     '16 avenue des Monts',          73000, 'Moûtiers',       '0600000096', 'ingrid.favier@email.fr'),
('Guertin',     'Joao',       '11 rue de la Seine',           75015, 'Paris',          '0600000097', 'joao.guertin@email.fr'),
('Hamelin',     'Kristina',   '3 rue du Commerce',            50000, 'Saint-Lô',       '0600000098', 'kristina.hamelin@email.fr'),
('Imbert',      'Loïc',       '19 avenue des Alpes',          04000, 'Digne-les-Bains','0600000099', 'loic.imbert@email.fr'),
('Jacobs',      'Myriam',     '6 place Stanislas',            54000, 'Nancy',          '0600000100', 'myriam.jacobs@email.fr');

-- ============================================
-- COMPTES DES CLIENTS : un compte utilisateur (typeCompte = client) par client
--   login        = nom de famille du client
--   mot de passe = prénom + identifiant du client   (ex. Jean1, Sophie2), stocké en SHA-1
-- Ils permettent de commander sur le site : le formulaire de commande est pré-rempli.
-- Un nom déjà utilisé par un autre compte est ignoré (login unique).
-- ============================================
INSERT IGNORE INTO utilisateur(login, passe, email, isAdmin, role, typeCompte, idClient)
SELECT nom, SHA1(CONCAT(prenom, id)), email, 0, 'lecteur', 'client', id
FROM client
WHERE id NOT IN (SELECT idClient FROM utilisateur WHERE idClient IS NOT NULL);

-- ============================================
-- COMMANDES (150 commandes)
-- ============================================
INSERT INTO commande(date, idClient) VALUES
('2024-01-05', 1),  ('2024-01-08', 2),  ('2024-01-12', 3),  ('2024-01-15', 4),  ('2024-01-18', 5),
('2024-01-22', 6),  ('2024-01-25', 7),  ('2024-01-28', 8),  ('2024-02-02', 9),  ('2024-02-05', 10),
('2024-02-08', 11), ('2024-02-12', 12), ('2024-02-15', 13), ('2024-02-18', 14), ('2024-02-22', 15),
('2024-02-25', 16), ('2024-02-28', 17), ('2024-03-03', 18), ('2024-03-06', 19), ('2024-03-10', 20),
('2024-03-13', 21), ('2024-03-17', 22), ('2024-03-20', 23), ('2024-03-24', 24), ('2024-03-27', 25),
('2024-04-01', 26), ('2024-04-04', 27), ('2024-04-08', 28), ('2024-04-11', 29), ('2024-04-15', 30),
('2024-04-18', 31), ('2024-04-22', 32), ('2024-04-25', 33), ('2024-04-29', 34), ('2024-05-02', 35),
('2024-05-06', 36), ('2024-05-09', 37), ('2024-05-13', 38), ('2024-05-16', 39), ('2024-05-20', 40),
('2024-05-23', 41), ('2024-05-27', 42), ('2024-05-30', 43), ('2024-06-03', 44), ('2024-06-06', 45),
('2024-06-10', 46), ('2024-06-13', 47), ('2024-06-17', 48), ('2024-06-20', 49), ('2024-06-24', 50),
('2024-06-27', 51), ('2024-07-01', 52), ('2024-07-04', 53), ('2024-07-08', 54), ('2024-07-11', 55),
('2024-07-15', 56), ('2024-07-18', 57), ('2024-07-22', 58), ('2024-07-25', 59), ('2024-07-29', 60),
('2024-08-01', 61), ('2024-08-05', 62), ('2024-08-08', 63), ('2024-08-12', 64), ('2024-08-15', 65),
('2024-08-19', 66), ('2024-08-22', 67), ('2024-08-26', 68), ('2024-08-29', 69), ('2024-09-02', 70),
('2024-09-05', 71), ('2024-09-09', 72), ('2024-09-12', 73), ('2024-09-16', 74), ('2024-09-19', 75),
('2024-09-23', 76), ('2024-09-26', 77), ('2024-09-30', 78), ('2024-10-03', 79), ('2024-10-07', 80),
('2024-10-10', 81), ('2024-10-14', 82), ('2024-10-17', 83), ('2024-10-21', 84), ('2024-10-24', 85),
('2024-10-28', 86), ('2024-10-31', 87), ('2024-11-04', 88), ('2024-11-07', 89), ('2024-11-11', 90),
('2024-11-14', 91), ('2024-11-18', 92), ('2024-11-21', 93), ('2024-11-25', 94), ('2024-11-28', 95),
('2024-12-02', 96), ('2024-12-05', 97), ('2024-12-09', 98), ('2024-12-12', 99), ('2024-12-16', 100),
('2024-12-19', 1),  ('2024-12-23', 2),  ('2025-01-06', 3),  ('2025-01-09', 4),  ('2025-01-13', 5),
('2025-01-16', 6),  ('2025-01-20', 7),  ('2025-01-23', 8),  ('2025-01-27', 9),  ('2025-01-30', 10),
('2025-02-03', 11), ('2025-02-06', 12), ('2025-02-10', 13), ('2025-02-13', 14), ('2025-02-17', 15),
('2025-02-20', 16), ('2025-02-24', 17), ('2025-02-27', 18), ('2025-03-03', 19), ('2025-03-06', 20),
('2025-03-10', 21), ('2025-03-13', 22), ('2025-03-17', 23), ('2025-03-20', 24), ('2025-03-24', 25),
('2025-03-27', 26), ('2025-03-31', 27), ('2025-04-03', 28), ('2025-04-07', 29), ('2025-04-10', 30),
('2025-04-14', 31), ('2025-04-17', 32), ('2025-04-21', 33), ('2025-04-24', 34), ('2025-04-28', 35),
('2025-05-01', 36), ('2025-05-05', 37), ('2025-05-08', 38), ('2025-05-12', 39), ('2025-05-15', 40),
('2025-05-19', 41), ('2025-05-22', 42), ('2025-05-26', 43), ('2025-05-29', 44), ('2025-06-02', 45),
('2025-06-05', 46), ('2025-06-09', 47), ('2025-06-12', 48), ('2025-06-16', 49), ('2025-06-19', 50);

-- ============================================
-- LIGNES DE COMMANDE
-- ============================================
INSERT IGNORE INTO lignedecommande(idCommande, idProduit, quantite) VALUES
(1,  1,  1), (1,  19, 2),
(2,  6,  1), (2,  9,  1),
(3,  11, 1), (3,  32, 1),
(4,  16, 1), (4,  17, 1),
(5,  21, 1), (5,  36, 1),
(6,  26, 1), (6,  37, 1),
(7,  31, 2), (7,  38, 1),
(8,  35, 1), (8,  39, 1),
(9,  2,  3), (9,  18, 1),
(10, 7,  1), (10, 40, 1),
(11, 12, 1), (11, 41, 2),
(12, 22, 1), (12, 42, 1),
(13, 27, 1), (13, 43, 1),
(14, 33, 1), (14, 44, 1),
(15, 34, 2), (15, 45, 1),
(16, 3,  1), (16, 23, 1),
(17, 8,  1), (17, 46, 1),
(18, 13, 1), (18, 47, 2),
(19, 28, 1), (19, 48, 1),
(20, 4,  1), (20, 49, 1),
(21, 14, 1), (21, 50, 1),
(22, 24, 1), (22, 51, 1),
(23, 29, 1), (23, 52, 1),
(24, 5,  2), (24, 53, 1),
(25, 10, 1), (25, 54, 2),
(26, 15, 1), (26, 55, 1),
(27, 20, 1), (27, 56, 1),
(28, 25, 1), (28, 57, 1),
(29, 30, 1), (29, 58, 1),
(30, 35, 2), (30, 59, 1),
(31, 1,  1), (31, 60, 1),
(32, 6,  1), (32, 61, 2),
(33, 11, 1), (33, 62, 1),
(34, 16, 1), (34, 63, 1),
(35, 21, 2), (35, 64, 1),
(36, 26, 1), (36, 65, 1),
(37, 31, 1), (37, 66, 1),
(38, 36, 1), (38, 67, 1),
(39, 41, 1), (39, 68, 1),
(40, 46, 2), (40, 69, 1),
(41, 2,  1), (41, 70, 1),
(42, 7,  1), (42, 71, 1),
(43, 12, 1), (43, 72, 2),
(44, 17, 1), (44, 73, 1),
(45, 22, 1), (45, 74, 1),
(46, 27, 1), (46, 75, 1),
(47, 32, 1), (47, 76, 1),
(48, 37, 2), (48, 77, 1),
(49, 42, 1), (49, 78, 1),
(50, 47, 1), (50, 79, 1),
(51, 3,  1), (51, 80, 2),
(52, 8,  1), (52, 81, 1),
(53, 13, 1), (53, 82, 1),
(54, 18, 2), (54, 83, 1),
(55, 23, 1), (55, 84, 1),
(56, 28, 1), (56, 85, 1),
(57, 33, 1), (57, 86, 1),
(58, 38, 1), (58, 87, 2),
(59, 43, 1), (59, 88, 1),
(60, 48, 1), (60, 89, 1),
(61, 4,  1), (61, 90, 1),
(62, 9,  1), (62, 51, 1),
(63, 14, 1), (63, 52, 2),
(64, 19, 1), (64, 53, 1),
(65, 24, 1), (65, 54, 1),
(66, 29, 2), (66, 55, 1),
(67, 34, 1), (67, 56, 1),
(68, 39, 1), (68, 57, 1),
(69, 44, 1), (69, 58, 2),
(70, 49, 1), (70, 59, 1),
(71, 5,  1), (71, 60, 1),
(72, 10, 1), (72, 61, 1),
(73, 15, 1), (73, 62, 1),
(74, 20, 2), (74, 63, 1),
(75, 25, 1), (75, 64, 1),
(76, 30, 1), (76, 65, 2),
(77, 35, 1), (77, 66, 1),
(78, 40, 1), (78, 67, 1),
(79, 45, 1), (79, 68, 1),
(80, 50, 1), (80, 69, 2),
(81, 1,  2), (81, 70, 1),
(82, 6,  1), (82, 71, 1),
(83, 11, 1), (83, 72, 1),
(84, 16, 1), (84, 73, 2),
(85, 21, 1), (85, 74, 1),
(86, 26, 1), (86, 75, 1),
(87, 31, 2), (87, 76, 1),
(88, 36, 1), (88, 77, 1),
(89, 41, 1), (89, 78, 1),
(90, 46, 1), (90, 79, 2),
(91, 2,  1), (91, 80, 1),
(92, 7,  1), (92, 81, 1),
(93, 12, 2), (93, 82, 1),
(94, 17, 1), (94, 83, 1),
(95, 22, 1), (95, 84, 1),
(96, 27, 1), (96, 85, 2),
(97, 32, 1), (97, 86, 1),
(98, 37, 1), (98, 87, 1),
(99, 42, 1), (99, 88, 1),
(100,47, 1), (100,89, 2),
(101, 3, 1), (101,53, 1),
(102, 8, 1), (102,58, 1),
(103,13, 1), (103,63, 2),
(104,18, 1), (104,68, 1),
(105,23, 1), (105,73, 1),
(106,28, 2), (106,78, 1),
(107,33, 1), (107,83, 1),
(108,38, 1), (108,88, 1),
(109,43, 1), (109,52, 2),
(110,48, 1), (110,57, 1),
(111, 4, 1), (111,62, 1),
(112, 9, 2), (112,67, 1),
(113,14, 1), (113,72, 1),
(114,19, 1), (114,77, 2),
(115,24, 1), (115,82, 1),
(116,29, 1), (116,87, 1),
(117,34, 1), (117,51, 1),
(118,39, 2), (118,56, 1),
(119,44, 1), (119,61, 1),
(120,49, 1), (120,66, 2),
(121, 5, 1), (121,71, 1),
(122,10, 1), (122,76, 1),
(123,15, 2), (123,81, 1),
(124,20, 1), (124,86, 1),
(125,25, 1), (125,54, 1),
(126,30, 1), (126,59, 2),
(127,35, 1), (127,64, 1),
(128,40, 1), (128,69, 1),
(129,45, 2), (129,74, 1),
(130,50, 1), (130,79, 1),
(131, 1, 1), (131,84, 1),
(132, 6, 2), (132,89, 1),
(133,11, 1), (133,53, 1),
(134,16, 1), (134,68, 2),
(135,21, 1), (135,73, 1),
(136,26, 1), (136,78, 1),
(137,31, 1), (137,83, 2),
(138,36, 1), (138,88, 1),
(139,41, 2), (139,52, 1),
(140,46, 1), (140,57, 1),
(141, 2, 1), (141,62, 1),
(142, 7, 1), (142,67, 2),
(143,12, 1), (143,72, 1),
(144,17, 2), (144,77, 1),
(145,22, 1), (145,82, 1),
(146,27, 1), (146,87, 2),
(147,32, 1), (147,51, 1),
(148,37, 1), (148,56, 1),
(149,42, 2), (149,61, 1),
(150,47, 1), (150,66, 1);
