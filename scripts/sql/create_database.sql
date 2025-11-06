-- ============================================================
-- Script de création de la base de données Centre de Loisirs
-- Projet : Cap Loisirs - RAN CDA 2025
-- Auteur : Ghassen
-- SGBD : MariaDB 10.6.x
-- ============================================================

DROP DATABASE IF EXISTS centre_loisirs;

CREATE DATABASE centre_loisirs
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE centre_loisirs;

-- Table : Adherents
CREATE TABLE Adherents (
    numAdherent INT AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    codePostal CHAR(5) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    dateNaissance DATE NOT NULL,
    PRIMARY KEY (numAdherent),
    INDEX idx_nom (nom, prenom),
    INDEX idx_ville (ville)
) ENGINE=InnoDB;

-- Table : Activites
CREATE TABLE Activites (
    numActivite INT AUTO_INCREMENT,
    nomActivite VARCHAR(50) NOT NULL,
    coutUnitaire DECIMAL(6,2) NOT NULL CHECK (coutUnitaire >= 0),
    prixUnitaire DECIMAL(6,2) NOT NULL CHECK (prixUnitaire >= 0),
    PRIMARY KEY (numActivite),
    UNIQUE KEY uk_nomActivite (nomActivite)
) ENGINE=InnoDB;

-- Table : Seances
CREATE TABLE Seances (
    numSeance INT AUTO_INCREMENT,
    dateDebut DATE NOT NULL,
    heureDebut TIME NOT NULL,
    numActivite INT NOT NULL,
    PRIMARY KEY (numSeance),
    FOREIGN KEY (numActivite) REFERENCES Activites(numActivite) ON DELETE CASCADE,
    INDEX idx_date (dateDebut, heureDebut),
    INDEX idx_activite (numActivite)
) ENGINE=InnoDB;

-- Table : Participe
CREATE TABLE Participe (
    numAdherent INT NOT NULL,
    numSeance INT NOT NULL,
    noteAppreciation INT DEFAULT NULL CHECK (noteAppreciation BETWEEN 1 AND 5),
    PRIMARY KEY (numAdherent, numSeance),
    FOREIGN KEY (numAdherent) REFERENCES Adherents(numAdherent) ON DELETE CASCADE,
    FOREIGN KEY (numSeance) REFERENCES Seances(numSeance) ON DELETE CASCADE,
    INDEX idx_seance (numSeance)
) ENGINE=InnoDB;

-- Données de test
INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) VALUES
('Dupont', 'Marie', '12 rue des Lilas', '68100', 'Mulhouse', '2005-03-15'),
('Martin', 'Lucas', '45 avenue de la République', '68200', 'Mulhouse', '2008-07-22'),
('Bernard', 'Sophie', '8 place de la Liberté', '68100', 'Mulhouse', '2010-11-05'),
('Petit', 'Thomas', '23 rue du Commerce', '68100', 'Mulhouse', '2006-09-18'),
('Robert', 'Emma', '56 avenue Victor Hugo', '68200', 'Mulhouse', '2009-02-28'),
('Richard', 'Léo', '34 rue de la Paix', '68100', 'Mulhouse', '2007-05-12'),
('Durand', 'Chloé', '78 boulevard Clemenceau', '68200', 'Mulhouse', '2011-01-20'),
('Leroy', 'Noah', '15 impasse des Fleurs', '68100', 'Mulhouse', '2008-12-03'),
('Moreau', 'Jade', '92 rue Principale', '68200', 'Mulhouse', '2006-06-25'),
('Simon', 'Louis', '41 chemin des Vignes', '68100', 'Mulhouse', '2010-04-08');

INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire) VALUES
('Escalade', 25.00, 30.00),
('Cirque', 20.00, 25.00),
('Tricot', 10.00, 15.00),
('Poterie', 30.00, 35.00),
('Yoga', 15.00, 20.00);

INSERT INTO Seances (dateDebut, heureDebut, numActivite) VALUES
('2025-11-10', '14:00:00', 1), ('2025-11-12', '16:30:00', 1),
('2025-11-15', '10:00:00', 1), ('2025-11-20', '14:00:00', 1),
('2025-11-11', '10:00:00', 2), ('2025-11-13', '14:30:00', 2),
('2025-11-18', '16:00:00', 2), ('2025-11-10', '18:00:00', 3),
('2025-11-14', '17:00:00', 3), ('2025-11-21', '18:00:00', 3),
('2025-11-12', '09:00:00', 4), ('2025-11-19', '15:00:00', 4),
('2025-11-11', '08:00:00', 5), ('2025-11-16', '18:30:00', 5),
('2025-11-22', '08:00:00', 5);

INSERT INTO Participe (numAdherent, numSeance, noteAppreciation) VALUES
(1,1,5), (2,1,4), (4,1,5), (1,2,4), (3,2,5),
(2,5,5), (5,5,4), (6,5,5), (2,6,5), (7,6,4),
(3,8,4), (8,8,5), (9,8,4), (4,11,5), (10,11,5),
(5,13,4), (6,13,5), (1,3,NULL), (7,14,NULL), (9,15,NULL);
