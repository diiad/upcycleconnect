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
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS objet;
DROP TABLE IF EXISTS conteneur;
DROP TABLE IF EXISTS user_session;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
                             id_user              CHAR(36) PRIMARY KEY,
                             nom                  VARCHAR(100) NOT NULL,
                             prenom               VARCHAR(100) NOT NULL,
                             email                VARCHAR(150) NOT NULL UNIQUE,
                             mdp                  VARCHAR(255) NOT NULL,
                             date_inscription     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                             upcycling_score      INT NOT NULL DEFAULT 0 CHECK (upcycling_score >= 0),
                             role                 VARCHAR(20) NOT NULL,
                             CONSTRAINT chk_utilisateur_role
                                 CHECK (role IN ('particulier', 'pro', 'salarie', 'admin'))
);

CREATE TABLE conteneur (
                           id_box               CHAR(36) PRIMARY KEY,
                           localisation         VARCHAR(255) NOT NULL,
                           etat                 VARCHAR(20) NOT NULL DEFAULT 'libre',
                           CONSTRAINT chk_conteneur_etat
                               CHECK (etat IN ('libre', 'occupe', 'reserve'))
);

CREATE TABLE objet (
                       id_objet             CHAR(36) PRIMARY KEY,
                       titre                VARCHAR(150) NOT NULL,
                       description          TEXT,
                       photo_url            VARCHAR(255),
                       prix                 DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (prix >= 0),
                       type_transaction     VARCHAR(10) NOT NULL,
                       statut_validation    VARCHAR(20) NOT NULL DEFAULT 'en_attente',
                       id_user              CHAR(36) NOT NULL,
                       id_box               CHAR(36),
                       CONSTRAINT chk_objet_type_transaction
                           CHECK (type_transaction IN ('don', 'vente')),
                       CONSTRAINT chk_objet_statut_validation
                           CHECK (statut_validation IN ('en_attente', 'valide', 'rejete')),
                       CONSTRAINT fk_objet_utilisateur
                           FOREIGN KEY (id_user)
                               REFERENCES utilisateur(id_user)
                               ON DELETE CASCADE,
                       CONSTRAINT fk_objet_conteneur
                           FOREIGN KEY (id_box)
                               REFERENCES conteneur(id_box)
                               ON DELETE SET NULL,
                       CONSTRAINT chk_objet_prix_don_vente
                           CHECK (
                               (type_transaction = 'don' AND prix = 0)
                                   OR
                               (type_transaction = 'vente' AND prix >= 0)
                               )
);

CREATE TABLE depot (
                       id_depot             CHAR(36) PRIMARY KEY,
                       code_barre_unique    VARCHAR(100) NOT NULL UNIQUE,
                       date_depot           TIMESTAMP NULL,
                       date_recuperation    TIMESTAMP NULL,
                       id_box               CHAR(36) NOT NULL,
                       CONSTRAINT fk_depot_conteneur
                           FOREIGN KEY (id_box)
                               REFERENCES conteneur(id_box)
                               ON DELETE CASCADE,
                       CONSTRAINT chk_depot_dates
                           CHECK (
                               date_recuperation IS NULL
                                   OR date_depot IS NULL
                                   OR date_recuperation >= date_depot
                               )
);

CREATE TABLE activite (
                          id_activite          CHAR(36) PRIMARY KEY,
                          titre                VARCHAR(150) NOT NULL,
                          description          TEXT,
                          date_activite        TIMESTAMP NOT NULL,
                          lieu                 VARCHAR(255),
                          capacite_max         INT CHECK (capacite_max IS NULL OR capacite_max > 0),
                          prix                 DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (prix >= 0),
                          type_activite        VARCHAR(20) NOT NULL,
                          id_salarie           CHAR(36) NOT NULL,
                          CONSTRAINT chk_activite_type
                              CHECK (type_activite IN ('formation', 'atelier', 'evenement')),
                          CONSTRAINT fk_activite_salarie
                              FOREIGN KEY (id_salarie)
                                  REFERENCES utilisateur(id_user)
                                  ON DELETE RESTRICT
);

CREATE TABLE reservation (
                             id_reservation       CHAR(36) PRIMARY KEY,
                             date_reservation     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                             statut_paiement      VARCHAR(20) NOT NULL DEFAULT 'en_attente',
                             id_user              CHAR(36) NOT NULL,
                             id_activite          CHAR(36) NOT NULL,
                             CONSTRAINT chk_reservation_statut_paiement
                                 CHECK (statut_paiement IN ('en_attente', 'paye', 'echoue')),
                             CONSTRAINT fk_reservation_utilisateur
                                 FOREIGN KEY (id_user)
                                     REFERENCES utilisateur(id_user)
                                     ON DELETE CASCADE,
                             CONSTRAINT fk_reservation_activite
                                 FOREIGN KEY (id_activite)
                                     REFERENCES activite(id_activite)
                                     ON DELETE CASCADE,
                             CONSTRAINT uq_reservation_user_activite
                                 UNIQUE (id_user, id_activite)
);

CREATE TABLE type_abonnement (
                                 id_type_abo          CHAR(36) PRIMARY KEY,
                                 libelle              VARCHAR(100) NOT NULL UNIQUE,
                                 prix                 DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
                                 description          TEXT
);

CREATE TABLE abonnement (
                            id_abo               CHAR(36) PRIMARY KEY,
                            date_debut           DATE NOT NULL,
                            date_fin             DATE NOT NULL,
                            id_user_pro          CHAR(36) NOT NULL,
                            id_type_abo          CHAR(36) NOT NULL,
                            CONSTRAINT chk_abonnement_dates
                                CHECK (date_fin >= date_debut),
                            CONSTRAINT fk_abonnement_user_pro
                                FOREIGN KEY (id_user_pro)
                                    REFERENCES utilisateur(id_user)
                                    ON DELETE CASCADE,
                            CONSTRAINT fk_abonnement_type
                                FOREIGN KEY (id_type_abo)
                                    REFERENCES type_abonnement(id_type_abo)
                                    ON DELETE RESTRICT
);

CREATE TABLE `transaction` (
                               id_transaction       CHAR(36) PRIMARY KEY,
                               date_transaction     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               montant              DECIMAL(10,2) NOT NULL CHECK (montant >= 0),
                               commission           DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (commission >= 0),
                               id_objet             CHAR(36) NOT NULL UNIQUE,
                               id_acheteur          CHAR(36) NOT NULL,
                               CONSTRAINT fk_transaction_objet
                                   FOREIGN KEY (id_objet)
                                       REFERENCES objet(id_objet)
                                       ON DELETE RESTRICT,
                               CONSTRAINT fk_transaction_acheteur
                                   FOREIGN KEY (id_acheteur)
                                       REFERENCES utilisateur(id_user)
                                       ON DELETE RESTRICT
);

CREATE TABLE facture (
                         id_facture           CHAR(36) PRIMARY KEY,
                         date_emission        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                         montant_ttc          DECIMAL(10,2) NOT NULL CHECK (montant_ttc >= 0),
                         url_pdf              VARCHAR(255),
                         id_transaction       CHAR(36) NOT NULL UNIQUE,
                         CONSTRAINT fk_facture_transaction
                             FOREIGN KEY (id_transaction)
                                 REFERENCES `transaction`(id_transaction)
                                 ON DELETE CASCADE
);

CREATE TABLE article (
                         id_article           CHAR(36) PRIMARY KEY,
                         type_article         VARCHAR(20) NOT NULL,
                         titre                VARCHAR(200) NOT NULL,
                         contenu              TEXT NOT NULL,
                         date_publi           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                         id_salarie           CHAR(36) NOT NULL,
                         CONSTRAINT chk_article_type
                             CHECK (type_article IN ('conseil', 'news')),
                         CONSTRAINT fk_article_salarie
                             FOREIGN KEY (id_salarie)
                                 REFERENCES utilisateur(id_user)
                                 ON DELETE RESTRICT
);

CREATE TABLE forum (
                       id_forum             CHAR(36) PRIMARY KEY,
                       titre                VARCHAR(150) NOT NULL,
                       description          TEXT
);

CREATE TABLE sujet_forum (
                             id_sujet             CHAR(36) PRIMARY KEY,
                             titre                VARCHAR(200) NOT NULL,
                             date_creation        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                             id_user              CHAR(36) NOT NULL,
                             id_forum             CHAR(36) NOT NULL,
                             CONSTRAINT fk_sujet_user
                                 FOREIGN KEY (id_user)
                                     REFERENCES utilisateur(id_user)
                                     ON DELETE CASCADE,
                             CONSTRAINT fk_sujet_forum
                                 FOREIGN KEY (id_forum)
                                     REFERENCES forum(id_forum)
                                     ON DELETE CASCADE
);

CREATE TABLE message_forum (
                               id_message           CHAR(36) PRIMARY KEY,
                               contenu              TEXT NOT NULL,
                               date_post            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               id_user              CHAR(36) NOT NULL,
                               id_sujet             CHAR(36) NOT NULL,
                               CONSTRAINT fk_message_user
                                   FOREIGN KEY (id_user)
                                       REFERENCES utilisateur(id_user)
                                       ON DELETE CASCADE,
                               CONSTRAINT fk_message_sujet
                                   FOREIGN KEY (id_sujet)
                                       REFERENCES sujet_forum(id_sujet)
                                       ON DELETE CASCADE
);


CREATE TABLE user_session (
                              id_session           CHAR(36) PRIMARY KEY,
                              token                VARCHAR(500) NOT NULL UNIQUE,
                              date_creation        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                              date_expiration      TIMESTAMP NOT NULL,
                              id_user              CHAR(36) NOT NULL,
                              CONSTRAINT fk_session_utilisateur
                                  FOREIGN KEY (id_user)
                                      REFERENCES utilisateur(id_user)
                                      ON DELETE CASCADE,
                              CONSTRAINT chk_session_dates
                                  CHECK (date_expiration >= date_creation)
);


CREATE INDEX idx_objet_id_user ON objet(id_user);
CREATE INDEX idx_objet_id_box ON objet(id_box);
CREATE INDEX idx_depot_id_box ON depot(id_box);
CREATE INDEX idx_session_id_user ON user_session(id_user);

CREATE INDEX idx_activite_id_salarie ON activite(id_salarie);
CREATE INDEX idx_activite_date ON activite(date_activite);

CREATE INDEX idx_reservation_id_user ON reservation(id_user);
CREATE INDEX idx_reservation_id_activite ON reservation(id_activite);

CREATE INDEX idx_abonnement_id_user_pro ON abonnement(id_user_pro);
CREATE INDEX idx_abonnement_id_type_abo ON abonnement(id_type_abo);

CREATE INDEX idx_transaction_id_acheteur ON `transaction`(id_acheteur);

CREATE INDEX idx_article_id_salarie ON article(id_salarie);

CREATE INDEX idx_sujet_forum_id_user ON sujet_forum(id_user);
CREATE INDEX idx_sujet_forum_id_forum ON sujet_forum(id_forum);

CREATE INDEX idx_message_forum_id_user ON message_forum(id_user);
CREATE INDEX idx_message_forum_id_sujet ON message_forum(id_sujet);

INSERT INTO type_abonnement (id_type_abo, libelle, prix, description) VALUES
                                                                          (UUID(), 'freemium', 0.00, 'Fonctionnalites de base'),
                                                                          (UUID(), 'mensuel', 19.99, 'Abonnement mensuel pro'),
                                                                          (UUID(), 'annuel', 199.99, 'Abonnement annuel pro');

INSERT INTO forum (id_forum, titre, description) VALUES
                                                     (UUID(), 'Conseils upcycling', 'Partage de conseils et bonnes pratiques à adopter'),
                                                     (UUID(), 'Ateliers et événements', 'Discussions autour des ateliers et evenements'),
                                                     (UUID(), 'Projets et créations', 'Partage des projets réalisés');



SELECT * FROM utilisateur;