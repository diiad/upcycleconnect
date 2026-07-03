

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS message_forum;
DROP TABLE IF EXISTS sujet_forum;
DROP TABLE IF EXISTS forum;
DROP TABLE IF EXISTS article;
DROP TABLE IF EXISTS facture;
DROP TABLE IF EXISTS `transaction`;
DROP TABLE IF EXISTS abonnement;
DROP TABLE IF EXISTS type_abonnement;
DROP TABLE IF EXISTS reservation;
DROP TABLE IF EXISTS activite;
DROP TABLE IF EXISTS recuperation_en_attente;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS objet;
DROP TABLE IF EXISTS conteneur;
DROP TABLE IF EXISTS user_session;
DROP TABLE IF EXISTS utilisateur;

SET FOREIGN_KEY_CHECKS = 1;

-- ==============================================
--  TABLES
-- ==============================================

CREATE TABLE utilisateur (
    id_user          CHAR(36)     PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    mdp              VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    upcycling_score  INT          NOT NULL DEFAULT 0,
    role             VARCHAR(20)  NOT NULL DEFAULT 'particulier' CHECK (role IN ('particulier', 'pro', 'salarie', 'admin')),
    statut           TINYINT      NOT NULL DEFAULT 1 COMMENT '1 = actif, 0 = désactivé',
    tutoriel_vu      TINYINT(1)   NOT NULL DEFAULT 0
);

CREATE TABLE user_session (
    id_session      CHAR(36)     PRIMARY KEY,
    token           VARCHAR(500) NOT NULL UNIQUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration TIMESTAMP    NOT NULL,
    id_user         CHAR(36)     NOT NULL,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user) ON DELETE CASCADE
);

CREATE TABLE conteneur (
    id_box       CHAR(36)     PRIMARY KEY,
    localisation VARCHAR(255) NOT NULL,
    etat         VARCHAR(20)  NOT NULL DEFAULT 'libre' CHECK (etat IN ('libre', 'occupe', 'reserve'))
);

CREATE TABLE objet (
    id_objet          CHAR(36)      PRIMARY KEY,
    titre             VARCHAR(150)  NOT NULL,
    description       TEXT,
    photo_url         VARCHAR(255),
    prix              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    type_transaction  VARCHAR(10)   NOT NULL CHECK (type_transaction IN ('don', 'vente')),
    statut_validation VARCHAR(20)   NOT NULL DEFAULT 'en_attente' CHECK (statut_validation IN ('en_attente', 'valide', 'rejete')),
    statut            ENUM('disponible', 'vendu', 'recupere') NOT NULL DEFAULT 'disponible',
    sponsorise        TINYINT(1)    NOT NULL DEFAULT 0,
    categorie         VARCHAR(50)   NOT NULL DEFAULT 'autre',
    etat              VARCHAR(20)   NOT NULL DEFAULT 'moyen',
    id_user           CHAR(36)      NOT NULL,
    id_box            CHAR(36),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_box)  REFERENCES conteneur(id_box)    ON DELETE SET NULL
);

CREATE TABLE depot (
    id_depot          CHAR(36)     PRIMARY KEY,
    code_barre_unique VARCHAR(100) NOT NULL UNIQUE,
    date_depot        TIMESTAMP    NULL,
    date_recuperation TIMESTAMP    NULL,
    id_box            CHAR(36)     NOT NULL,
    id_objet          CHAR(36)     NOT NULL,
    id_user_pro       CHAR(36)     NULL,
    FOREIGN KEY (id_box)      REFERENCES conteneur(id_box)     ON DELETE CASCADE,
    FOREIGN KEY (id_objet)    REFERENCES objet(id_objet)       ON DELETE CASCADE,
    FOREIGN KEY (id_user_pro) REFERENCES utilisateur(id_user)  ON DELETE SET NULL
);

CREATE TABLE activite (
    id_activite       CHAR(36)      PRIMARY KEY,
    titre             VARCHAR(150)  NOT NULL,
    description       TEXT,
    date_activite     TIMESTAMP     NOT NULL,
    lieu              VARCHAR(255),
    capacite_max      INT,
    prix              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    type_activite     VARCHAR(20)   NOT NULL CHECK (type_activite IN ('formation', 'atelier', 'evenement')),
    id_salarie        CHAR(36)      NOT NULL,
    statut_validation VARCHAR(20)   NOT NULL DEFAULT 'en_attente' CHECK (statut_validation IN ('en_attente', 'validee', 'refusee')),
    FOREIGN KEY (id_salarie) REFERENCES utilisateur(id_user) ON DELETE RESTRICT
);

CREATE TABLE reservation (
    id_reservation   CHAR(36)    PRIMARY KEY,
    date_reservation TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut_paiement  VARCHAR(20) NOT NULL DEFAULT 'en_attente' CHECK (statut_paiement IN ('en_attente', 'paye', 'echoue')),
    id_user          CHAR(36)    NOT NULL,
    id_activite      CHAR(36)    NOT NULL,
    FOREIGN KEY (id_user)     REFERENCES utilisateur(id_user)   ON DELETE CASCADE,
    FOREIGN KEY (id_activite) REFERENCES activite(id_activite)  ON DELETE CASCADE,
    UNIQUE (id_user, id_activite)
);

CREATE TABLE type_abonnement (
    id_type_abo     CHAR(36)      PRIMARY KEY,
    libelle         VARCHAR(100)  NOT NULL UNIQUE,
    prix            DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description     TEXT,
    quota_mensuel   INT           NOT NULL DEFAULT 1,
    taux_commission DECIMAL(5,2)  NOT NULL DEFAULT 5.00 COMMENT 'Taux de commission prélevé sur chaque transaction (%)'
);

CREATE TABLE abonnement (
    id_abo      CHAR(36) PRIMARY KEY,
    date_debut  DATE     NOT NULL,
    date_fin    DATE     NOT NULL,
    id_user_pro CHAR(36) NOT NULL,
    id_type_abo CHAR(36) NOT NULL,
    FOREIGN KEY (id_user_pro) REFERENCES utilisateur(id_user)         ON DELETE CASCADE,
    FOREIGN KEY (id_type_abo) REFERENCES type_abonnement(id_type_abo) ON DELETE RESTRICT
);

CREATE TABLE `transaction` (
    id_transaction   CHAR(36)      PRIMARY KEY,
    date_transaction TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    commission       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    id_objet         CHAR(36)      NOT NULL UNIQUE,
    id_acheteur      CHAR(36)      NOT NULL,
    FOREIGN KEY (id_objet)    REFERENCES objet(id_objet)      ON DELETE RESTRICT,
    FOREIGN KEY (id_acheteur) REFERENCES utilisateur(id_user) ON DELETE RESTRICT
);

CREATE TABLE facture (
    id_facture     CHAR(36)      PRIMARY KEY,
    date_emission  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_ttc    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    libelle        VARCHAR(255)  NOT NULL DEFAULT '',
    url_pdf        VARCHAR(255),
    id_transaction CHAR(36)      NULL,
    id_abonnement  CHAR(36)      NULL,
    id_user        CHAR(36)      NULL,
    FOREIGN KEY (id_transaction) REFERENCES `transaction`(id_transaction) ON DELETE SET NULL,
    FOREIGN KEY (id_abonnement)  REFERENCES abonnement(id_abo)            ON DELETE SET NULL,
    FOREIGN KEY (id_user)        REFERENCES utilisateur(id_user)          ON DELETE SET NULL
);

CREATE TABLE article (
    id_article   CHAR(36)     PRIMARY KEY,
    type_article VARCHAR(20)  NOT NULL CHECK (type_article IN ('conseil', 'news')),
    titre        VARCHAR(200) NOT NULL,
    contenu      TEXT         NOT NULL,
    date_publi   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_salarie   CHAR(36)     NOT NULL,
    FOREIGN KEY (id_salarie) REFERENCES utilisateur(id_user) ON DELETE RESTRICT
);

CREATE TABLE forum (
    id_forum    CHAR(36)     PRIMARY KEY,
    titre       VARCHAR(150) NOT NULL,
    description TEXT
);

CREATE TABLE sujet_forum (
    id_sujet      CHAR(36)     PRIMARY KEY,
    titre         VARCHAR(200) NOT NULL,
    date_creation TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user       CHAR(36)     NOT NULL,
    id_forum      CHAR(36)     NOT NULL,
    FOREIGN KEY (id_user)  REFERENCES utilisateur(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_forum) REFERENCES forum(id_forum)      ON DELETE CASCADE
);

CREATE TABLE message_forum (
    id_message CHAR(36)  PRIMARY KEY,
    contenu    TEXT      NOT NULL,
    date_post  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user    CHAR(36)  NOT NULL,
    id_sujet   CHAR(36)  NOT NULL,
    FOREIGN KEY (id_user)  REFERENCES utilisateur(id_user)  ON DELETE CASCADE,
    FOREIGN KEY (id_sujet) REFERENCES sujet_forum(id_sujet) ON DELETE CASCADE
);

CREATE TABLE recuperation_en_attente (
    id_recup         CHAR(36)     PRIMARY KEY,
    id_depot         CHAR(36)     NOT NULL UNIQUE,
    id_user_pro      CHAR(36)     NOT NULL,
    titre            VARCHAR(150) NOT NULL,
    code             VARCHAR(100) NOT NULL,
    id_box           CHAR(36)     NOT NULL,
    date_reclamation TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_depot)    REFERENCES depot(id_depot)      ON DELETE CASCADE,
    FOREIGN KEY (id_user_pro) REFERENCES utilisateur(id_user) ON DELETE CASCADE
);

-- ==============================================
--  INDEX
-- ==============================================

CREATE INDEX idx_objet_id_user           ON objet(id_user);
CREATE INDEX idx_objet_id_box            ON objet(id_box);
CREATE INDEX idx_depot_id_box            ON depot(id_box);
CREATE INDEX idx_depot_id_objet          ON depot(id_objet);
CREATE INDEX idx_session_id_user         ON user_session(id_user);
CREATE INDEX idx_activite_id_salarie     ON activite(id_salarie);
CREATE INDEX idx_activite_date           ON activite(date_activite);
CREATE INDEX idx_reservation_id_user     ON reservation(id_user);
CREATE INDEX idx_reservation_id_activite ON reservation(id_activite);
CREATE INDEX idx_abonnement_id_user_pro  ON abonnement(id_user_pro);
CREATE INDEX idx_abonnement_id_type_abo  ON abonnement(id_type_abo);
CREATE INDEX idx_transaction_id_acheteur ON `transaction`(id_acheteur);
CREATE INDEX idx_article_id_salarie      ON article(id_salarie);
CREATE INDEX idx_sujet_id_user           ON sujet_forum(id_user);
CREATE INDEX idx_sujet_id_forum          ON sujet_forum(id_forum);
CREATE INDEX idx_message_id_user         ON message_forum(id_user);
CREATE INDEX idx_message_id_sujet        ON message_forum(id_sujet);
CREATE INDEX idx_recup_id_user_pro       ON recuperation_en_attente(id_user_pro);
CREATE INDEX idx_recup_id_depot          ON recuperation_en_attente(id_depot);

-- ==============================================
--  DONNÉES DE BASE
-- ==============================================

-- Compte administrateur (mot de passe : Admin1234!)
INSERT INTO utilisateur (id_user, nom, prenom, email, mdp, role, statut) VALUES (
    'c13eee3c-0c11-444e-938c-68b8fc1001d6',
    'ADMIN',
    'Admin',
    'admin@upcycleconnect.fr',
    '$2b$10$HdXwgambH.ZpWQobjMa8ZeXfse.pYsHvhL8v3MP68ZJt7eADu2I0O',
    'admin',
    1
);

-- Types d'abonnements
INSERT INTO type_abonnement (id_type_abo, libelle, prix, description, quota_mensuel, taux_commission) VALUES
    ('abo-free-0001-0000-000000000001', 'freemium', 0.00,   'Accès aux fonctionnalités de base',     1,  10.00),
    ('abo-mens-0001-0000-000000000002', 'mensuel',  19.99,  'Abonnement mensuel professionnel',      10,  7.00),
    ('abo-annu-0001-0000-000000000003', 'annuel',   199.99, 'Abonnement annuel professionnel',       -1,  5.00);

-- Conteneurs de dépôt (box)
INSERT INTO conteneur (id_box, localisation, etat) VALUES
    ('box-0001-0000-0000-000000000001', 'Paris 10eme - 174 rue La Fayette',      'libre'),
    ('box-0002-0000-0000-000000000002', 'Paris 11eme - 23 rue de la Roquette',   'libre'),
    ('box-0003-0000-0000-000000000003', 'Paris 13eme - 45 avenue d''Italie',     'libre'),
    ('box-0004-0000-0000-000000000004', 'Montreuil - 12 rue de Paris',           'libre'),
    ('box-0005-0000-0000-000000000005', 'Paris 16eme - 8 rue de Passy',          'libre');

-- Forums par défaut
INSERT INTO forum (id_forum, titre, description) VALUES
    ('forum-001-0000-0000-000000000001', 'Conseils upcycling',     'Partage de conseils et bonnes pratiques'),
    ('forum-002-0000-0000-000000000002', 'Ateliers et evenements', 'Discussions autour des ateliers et evenements'),
    ('forum-003-0000-0000-000000000003', 'Projets et creations',   'Partage des projets realises');

CREATE TABLE projet_upcycling (
    id_projet      CHAR(36)      PRIMARY KEY,
    titre          VARCHAR(200)  NOT NULL,
    description    TEXT,
    categorie      VARCHAR(100),
    date_creation  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user        CHAR(36)      NOT NULL,
    promo          TINYINT(1)    NOT NULL DEFAULT 0,
    date_fin_promo TIMESTAMP     NULL DEFAULT NULL,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user) ON DELETE CASCADE
);

CREATE TABLE etape_projet (
    id_etape      CHAR(36)      PRIMARY KEY,
    id_projet     CHAR(36)      NOT NULL,
    titre         VARCHAR(200)  NOT NULL,
    est_fait      TINYINT(1)    NOT NULL DEFAULT 0,
    ordre         INT           NOT NULL DEFAULT 0,
    date_creation TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_projet) REFERENCES projet_upcycling(id_projet) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notification (
    id_notification CHAR(36)     PRIMARY KEY,
    id_user         CHAR(36)     NOT NULL,
    titre           VARCHAR(200) NOT NULL,
    message         TEXT         NOT NULL,
    type            VARCHAR(50)  NOT NULL DEFAULT 'info',
    lu              TINYINT(1)   NOT NULL DEFAULT 0,
    date_creation   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user) ON DELETE CASCADE
);

CREATE TABLE publicite (
    id_pub        CHAR(36)      PRIMARY KEY,
    id_user_pro   CHAR(36)      NOT NULL,
    image_url     VARCHAR(255)  NOT NULL,
    lien          VARCHAR(255),
    date_debut    TIMESTAMP     NULL,
    date_fin      TIMESTAMP     NULL,
    prix          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    statut        VARCHAR(20)   NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('en_attente', 'validee', 'refusee', 'active')),
    date_creation TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user_pro) REFERENCES utilisateur(id_user) ON DELETE CASCADE
);
