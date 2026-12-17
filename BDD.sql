CREATE TABLE RESIDENCE(
   id_residence INT,
   nom VARCHAR(50),
   adresse VARCHAR(100),
   code_residence VARCHAR(50),
   PRIMARY KEY(id_residence)
);

CREATE TABLE UTILISATEUR(
   id_utilisateur INT,
   telephone VARCHAR(50),
   nom VARCHAR(50),
   prenom VARCHAR(50),
   role VARCHAR(50),
   mode_senior LOGICAL,
   statut_validation VARCHAR(50),
   date_inscription DATE,
   id_residence INT NOT NULL,
   PRIMARY KEY(id_utilisateur),
   FOREIGN KEY(id_residence) REFERENCES RESIDENCE(id_residence)
);

CREATE TABLE ANNONCE(
   id_annonce INT,
   type VARCHAR(50),
   titre VARCHAR(50),
   description VARCHAR(500),
   date_evenement DATE,
   heure_evenement TIME,
   date_publication DATETIME,
   id_residence INT NOT NULL,
   id_utilisateur_publie_0_ou_annonce INT NOT NULL,
   PRIMARY KEY(id_annonce),
   FOREIGN KEY(id_residence) REFERENCES RESIDENCE(id_residence),
   FOREIGN KEY(id_utilisateur_publie_0_ou_annonce) REFERENCES UTILISATEUR(id_utilisateur)
);

CREATE TABLE SIGNALEMENT(
   id_signalement INT,
   categorie VARCHAR(50),
   description VARCHAR(500),
   statut VARCHAR(50),
   date_signalement DATE,
   id_residence INT NOT NULL,
   id_utilisateur INT NOT NULL,
   PRIMARY KEY(id_signalement),
   FOREIGN KEY(id_residence) REFERENCES RESIDENCE(id_residence),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
);

CREATE TABLE notification(
   id_notif INT,
   type VARCHAR(50),
   message VARCHAR(150),
   date_notification DATETIME,
   PRIMARY KEY(id_notif)
);

CREATE TABLE RECEVOIR(
   id_utilisateur INT,
   id_notif_reception_0_ou_ INT,
   lue LOGICAL,
   PRIMARY KEY(id_utilisateur, id_notif_reception_0_ou_),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur),
   FOREIGN KEY(id_notif_reception_0_ou_) REFERENCES notification(id_notif)
);

CREATE TABLE VALIDER(
   id_utilisateur INT,
   id_utilisateur_1 INT,
   date_validation DATETIME,
   PRIMARY KEY(id_utilisateur, id_utilisateur_1),
   FOREIGN KEY(id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur),
   FOREIGN KEY(id_utilisateur_1) REFERENCES UTILISATEUR(id_utilisateur)
);
