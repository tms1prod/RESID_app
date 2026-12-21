-- Script MySQL 8 - App Voisinage (sans contraintes)
SET NAMES utf8mb4;

DROP TABLE IF EXISTS VALIDER;
DROP TABLE IF EXISTS RECEVOIR;
DROP TABLE IF EXISTS NOTIFICATION;
DROP TABLE IF EXISTS SIGNALEMENT;
DROP TABLE IF EXISTS ANNONCE;
DROP TABLE IF EXISTS UTILISATEUR;
DROP TABLE IF EXISTS RESIDENCE;

CREATE TABLE RESIDENCE (
   id_residence     INT AUTO_INCREMENT,
   nom              VARCHAR(50),
   adresse          VARCHAR(100),
   code_residence   VARCHAR(50),
   PRIMARY KEY (id_residence)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE UTILISATEUR (
   id_utilisateur     INT AUTO_INCREMENT,
   telephone          VARCHAR(20),
   nom                VARCHAR(50),
   prenom             VARCHAR(50),
   role               VARCHAR(50),
   mode_senior        BOOLEAN,
   statut_validation  VARCHAR(50),
   date_inscription   DATE,
   email              VARCHAR(100),
   password           VARCHAR(255),
   id_residence       INT,
   PRIMARY KEY (id_utilisateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ANNONCE (
   id_annonce        INT AUTO_INCREMENT,
   type              VARCHAR(50),
   titre             VARCHAR(50),
   description       VARCHAR(500),
   date_evenement    DATE,
   heure_evenement   TIME,
   date_publication  DATETIME,
   id_residence      INT,
   id_utilisateur    INT,
   PRIMARY KEY (id_annonce)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE SIGNALEMENT (
   id_signalement    INT AUTO_INCREMENT,
   categorie         VARCHAR(50),
   description       VARCHAR(500),
   statut            VARCHAR(50),
   date_signalement  DATE,
   id_residence      INT,
   id_utilisateur    INT,
   PRIMARY KEY (id_signalement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE NOTIFICATION (
   id_notif           INT AUTO_INCREMENT,
   type               VARCHAR(50),
   message            VARCHAR(150),
   date_notification  DATETIME,
   PRIMARY KEY (id_notif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE RECEVOIR (
   id_utilisateur  INT,
   id_notif        INT,
   lue             BOOLEAN,
   PRIMARY KEY (id_utilisateur, id_notif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE VALIDER (
   id_utilisateur   INT,
   id_validateur    INT,
   date_validation  DATETIME,
   PRIMARY KEY (id_utilisateur, id_validateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;