# Rendu 4 - Conception Application Centre de Loisirs

------

**Date de création** : 19/10/2025
 **Date de modification** : 20/10/2025
 **Auteur** : [Votre Nom]

------

## Table des matières

1. [Introduction](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#1-introduction)
2. [Modélisation des données](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#2-modélisation-des-données)
3. [Diagrammes UML](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#3-diagrammes-uml)
4. [Navigation et maquettes](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#4-navigation-et-maquettes)
5. [Architecture du projet](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#5-architecture-du-projet)
6. [Récapitulatif des livrables](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#6-récapitulatif-des-livrables)
7. [Prochaines étapes](https://claude.ai/chat/6f0149e3-f49e-4d30-ad4a-3ff44c295400#7-prochaines-étapes)

------

## 1. Introduction

### 1.1. Objectif de l'application

L'application doit permettre au centre de loisirs de :

- Gérer les adhérents (création, modification, suppression)
- Gérer les activités proposées (escalade, cirque, tricot, etc.)
- Planifier les séances pour chaque activité
- Enregistrer les participations et notes d'appréciation
- Produire des statistiques pour améliorer la planification

### 1.2. Périmètre fonctionnel

**Version développée :**

- Interface d'administration complète (CRUD)
- Gestion des adhérents
- Gestion des activités et séances
- Enregistrement des participations et notes

**Version future (non développée) :**

- Espace adhérent avec connexion
- Auto-inscription aux séances
- Validation des adresses email

------

## 2. Modélisation des données

### 2.1. Modèle Conceptuel de Données (MCD)

Le modèle entités-associations fourni par le centre de loisirs :

![Modèle Conceptuel de Données](../captures/Modèle_entités-associations.jpg)

**Description des entités :**

- **Adherents** : Les membres inscrits au centre
  - numAdherent (identifiant unique)
  - nom, prenom, adresse, codePostal, ville
  - dateNaissance
- **Activites** : Le catalogue des activités proposées
  - numActivite (identifiant unique)
  - nomActivite
  - coutUnitaire (coût d'organisation par participant)
  - prixUnitaire (prix de vente au participant)
- **Seances** : Les sessions organisées pour chaque activité
  - numSeance (identifiant unique)
  - dateDebut
  - heureDebut

**Associations :**

- **Participe** : Relation entre Adherents et Seances
  - noteAppreciation (évaluation donnée par l'adhérent)
- **Prevoit** : Relation entre Activites et Seances
  - Une activité peut avoir plusieurs séances (0,n)
  - Chaque séance concerne une seule activité (1,1)

------

### 2.2. Modèle Logique de Données (MLD)

**Modèle relationnel :**

Le MCD a été transformé en modèle relationnel en appliquant les règles de transformation Merise :

![Modèle Logique de Données](../captures/Modèle_relationnel.jpg)

**Clés primaires** (soulignées) et **clés étrangères** (en italique) :

- **Adherents**(<u>numAdherent</u>, nom, prenom, adresse, codePostal, ville, dateNaissance)
- **Activites**(<u>numActivite</u>, nomActivite, coutUnitaire, prixUnitaire)
- **Seances**(<u>numSeance</u>, dateDebut, heureDebut, *#numActivite*)
- **Participe**(<u>#numAdherent, #numSeance</u>, noteAppreciation)

**Contraintes d'intégrité :**

- Chaque séance doit être rattachée à une activité existante
- Une participation nécessite un adhérent et une séance existants
- La note d'appréciation est un entier (de 1 à 5)

------

### 2.3. Version textuelle du modèle relationnel

#### **Table ADHERENTS**

```
Adherents(numAdherent, nom, prenom, adresse, codePostal, ville, dateNaissance)
```

| Attribut        | Type         | Contrainte         | Description        |
| --------------- | ------------ | ------------------ | ------------------ |
| **numAdherent** | INT          | PK, AUTO_INCREMENT | Identifiant unique |
| nom             | VARCHAR(100) | NOT NULL           | Nom de famille     |
| prenom          | VARCHAR(100) | NOT NULL           | Prénom             |
| adresse         | VARCHAR(255) | NOT NULL           | Adresse complète   |
| codePostal      | CHAR(5)      | NOT NULL           | Code postal        |
| ville           | VARCHAR(100) | NOT NULL           | Ville de résidence |
| dateNaissance   | DATE         | NOT NULL           | Date de naissance  |

------

#### **Table ACTIVITES**

```
Activites(numActivite, nomActivite, coutUnitaire, prixUnitaire)
```

| Attribut        | Type         | Contrainte         | Description         |
| --------------- | ------------ | ------------------ | ------------------- |
| **numActivite** | INT          | PK, AUTO_INCREMENT | Identifiant unique  |
| nomActivite     | VARCHAR(50)  | NOT NULL, UNIQUE   | Nom de l'activité   |
| coutUnitaire    | DECIMAL(6,2) | NOT NULL, >= 0     | Coût d'organisation |
| prixUnitaire    | DECIMAL(6,2) | NOT NULL, >= 0     | Prix de vente       |

------

#### **Table SEANCES**

```
Seances(numSeance, dateDebut, heureDebut, #numActivite)
```

| Attribut         | Type | Contrainte         | Description        |
| ---------------- | ---- | ------------------ | ------------------ |
| **numSeance**    | INT  | PK, AUTO_INCREMENT | Identifiant unique |
| dateDebut        | DATE | NOT NULL           | Date de la séance  |
| heureDebut       | TIME | NOT NULL           | Heure de début     |
| **#numActivite** | INT  | FK → ACTIVITES     | Activité concernée |

------

#### **Table PARTICIPE**

```
Participe(#numAdherent, #numSeance, noteAppreciation)
```

| Attribut         | Type | Contrainte         | Description          |
| ---------------- | ---- | ------------------ | -------------------- |
| **#numAdherent** | INT  | PK, FK → ADHERENTS | Référence adhérent   |
| **#numSeance**   | INT  | PK, FK → SEANCES   | Référence séance     |
| noteAppreciation | INT  | CHECK (1-5)        | Note de satisfaction |

**Clé primaire composite** : (numAdherent, numSeance)

------

#### **Cardinalités et relations**

1. **ACTIVITES → SEANCES** *(Prevoit)* : `1,1 / 0,n`
   - Une activité peut avoir 0 à n séances
   - Chaque séance concerne 1 seule activité
2. **ADHERENTS ↔ SEANCES** *(Participe)* : `0,n / 0,n`
   - Un adhérent peut participer à plusieurs séances
   - Une séance peut accueillir plusieurs adhérents
   - Relation many-to-many via table PARTICIPE

------

### 2.4. Modèle Physique de Données - Script SQL

```sql
-- ============================================================
-- Script de création de la base de données Centre de Loisirs
-- Auteur : [Votre Nom]
-- Date : 19/10/2025
-- SGBD : MariaDB 10.x
-- ============================================================

-- Création de la base de données
DROP DATABASE IF EXISTS centre_loisirs;
CREATE DATABASE centre_loisirs
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE centre_loisirs;

-- ============================================================
-- Table : Adherents
-- Description : Stocke les informations des membres inscrits
-- ============================================================
CREATE TABLE Adherents (
    numAdherent INT AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    codePostal CHAR(5) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    dateNaissance DATE NOT NULL,
    
    PRIMARY KEY (numAdherent)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table : Activites
-- Description : Catalogue des activités proposées
-- ============================================================
CREATE TABLE Activites (
    numActivite INT AUTO_INCREMENT,
    nomActivite VARCHAR(50) NOT NULL,
    coutUnitaire DECIMAL(6,2) NOT NULL CHECK (coutUnitaire >= 0),
    prixUnitaire DECIMAL(6,2) NOT NULL CHECK (prixUnitaire >= 0),
    
    PRIMARY KEY (numActivite),
    UNIQUE KEY uk_nomActivite (nomActivite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table : Seances
-- Description : Sessions planifiées pour chaque activité
-- ============================================================
CREATE TABLE Seances (
    numSeance INT AUTO_INCREMENT,
    dateDebut DATE NOT NULL,
    heureDebut TIME NOT NULL,
    numActivite INT NOT NULL,
    
    PRIMARY KEY (numSeance),
    FOREIGN KEY (numActivite) REFERENCES Activites(numActivite)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table : Participe
-- Description : Table d'association adhérents-séances
-- ============================================================
CREATE TABLE Participe (
    numAdherent INT,
    numSeance INT,
    noteAppreciation INT CHECK (noteAppreciation BETWEEN 1 AND 5),
    
    PRIMARY KEY (numAdherent, numSeance),
    FOREIGN KEY (numAdherent) REFERENCES Adherents(numAdherent)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (numSeance) REFERENCES Seances(numSeance)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Insertion de données de test (Rendu 5)
-- ============================================================
```

------

## 3. Diagrammes UML

### 3.1. Diagramme de contexte statique

Le diagramme de contexte identifie les acteurs et leurs interactions avec le système.

![Diagramme de contexte statique](../captures/diagramme-contexte-statique.pdf)

**Acteurs :**

- **Admin** : Membre de l'association qui gère toutes les données (adhérents, activités, séances, participations)

**Note :** Dans la version future, un acteur "Adhérent" pourra également interagir avec l'application.

------

### 3.2. Diagramme de cas d'utilisation

Ce diagramme présente les fonctionnalités disponibles pour l'administrateur.

![Diagramme de cas d'utilisation](../captures/diagramme-cas-utilisation.pdf)

**Cas d'utilisation principaux :**

1. **Gérer les adhérents** : Créer, modifier, supprimer, lister les adhérents
2. **Gérer les activités** : CRUD complet sur le catalogue d'activités
3. **Gérer les séances** : Planifier des sessions pour chaque activité
4. **Gérer les participations** : Inscrire des adhérents aux séances et saisir les notes
5. **Consulter les statistiques** : Visualiser les données agrégées

**Relations :**

- Tous les CRUD incluent les opérations : Créer, Lire (Lister), Modifier, Supprimer

------

### 3.3. Diagramme d'activité - Flux administrateur

![Diagramme de flux Admin](../captures/Diagramme_de_flux_Admin.pdf)

**Description du flux :**

L'administrateur se connecte à l'application et accède au tableau de bord. Depuis le menu principal, il peut :

1. **Gérer les adhérents** → Créer / Modifier / Supprimer / Lister
2. **Gérer les activités** → Créer / Modifier / Supprimer / Lister
3. **Gérer les séances** → Planifier / Modifier / Annuler / Consulter le calendrier
4. **Gérer les participations** → Inscrire adhérent / Saisir note / Consulter liste
5. **Consulter les statistiques** → Activités populaires / Taux de participation / Revenus

------

## 4. Navigation et maquettes

### 4.1. Charte graphique et maquettes Figma

**Lien Figma :** [https://www.figma.com/design/fzYQ8UemEx0l5dmEJE8Tmk/Maquette_CentreDeLoisirs](https://www.figma.com/design/fzYQ8UemEx0l5dmEJE8Tmk/Maquette_CentreDeLoisirs?node-id=0-1&t=3jgLI0iBZWI9vi9T-1)

Les maquettes incluent :

- Palette de couleurs adaptée au centre de loisirs
- Typographie claire et lisible
- Design responsive pour tablettes et mobiles
- Interface intuitive pour l'administration

### 4.2. Architecture de navigation

**Menu principal (sidebar gauche) :**

```
┌──────────────────────┐
│  🏠 Tableau de bord  │
├──────────────────────┤
│  👥 Adhérents        │
│    • Liste           │
│    • Ajouter         │
├──────────────────────┤
│  🎯 Activités        │
│    • Liste           │
│    • Ajouter         │
├──────────────────────┤
│  📅 Séances          │
│    • Calendrier      │
│    • Planifier       │
├──────────────────────┤
│  ✅ Participations   │
│    • Enregistrer     │
│    • Consulter       │
├──────────────────────┤
│  📊 Statistiques     │
└──────────────────────┘
```

**Parcours utilisateur principal :**

1. **Dashboard** → Vue d'ensemble (prochaines séances, adhérents actifs, statistiques)
2. **Gestion Adhérents** → CRUD complet
3. **Gestion Activités** → CRUD + visualisation coûts/prix
4. **Planning Séances** → Vue calendrier + formulaire de création
5. **Participations** → Formulaire d'assignation + notes

------

### 4.3. Wireframes textuels

#### 4.3.1. Page d'accueil (Dashboard)

```
┌───────────────────────────────────────────────────────────┐
│  Centre de Loisirs - Dashboard                     Admin ▼│
├───────────┬───────────────────────────────────────────────┤
│           │  📊 Tableau de Bord                           │
│  MENU     │                                               │
│           │  ┌──────────┐  ┌──────────┐  ┌──────────┐    │
│           │  │ 👥       │  │ 🎯       │  │ 📅       │    │
│           │  │ 24       │  │ 5        │  │ 12       │    │
│           │  │ Adhérents│  │ Activités│  │ Séances  │    │
│           │  └──────────┘  └──────────┘  └──────────┘    │
│           │                                               │
│           │  📅 Prochaines Séances                        │
│           │  ┌───────────────────────────────────────────┐│
│           │  │ Escalade - 20/10/2025 14h00   [Détails] ││
│           │  │ Cirque - 21/10/2025 10h00     [Détails] ││
│           │  │ Escalade - 22/10/2025 16h00   [Détails] ││
│           │  └───────────────────────────────────────────┘│
│           │                                               │
│           │  ⭐ Activités les mieux notées                │
│           │  ┌───────────────────────────────────────────┐│
│           │  │ 1. Escalade          ⭐⭐⭐⭐⭐ (4.8/5)   ││
│           │  │ 2. Cirque            ⭐⭐⭐⭐⭐ (4.5/5)   ││
│           │  │ 3. Raquette          ⭐⭐⭐⭐⭐ (4.3/5)   ││
│           │  └───────────────────────────────────────────┘│
└───────────┴───────────────────────────────────────────────┘
```

#### 4.3.2. Liste des adhérents

```
┌───────────────────────────────────────────────────────────┐
│  Centre de Loisirs - Adhérents                     Admin ▼│
├───────────┬───────────────────────────────────────────────┤
│           │  👥 Liste des Adhérents                       │
│  MENU     │                                               │
│           │  [🔍 Recherche...]  [+ Nouvel Adhérent]       │
│           │                                               │
│           │  ┌────────────────────────────────────────────┐│
│           │  │ Nom     │ Prénom │ Ville    │ Actions    ││
│           │  ├────────────────────────────────────────────┤│
│           │  │ Dupont  │ Marie  │ Mulhouse │ ✏️ 🗑️ 👁️ ││
│           │  │ Martin  │ Lucas  │ Mulhouse │ ✏️ 🗑️ 👁️ ││
│           │  │ Bernard │ Sophie │ Mulhouse │ ✏️ 🗑️ 👁️ ││
│           │  └────────────────────────────────────────────┘│
│           │                                               │
│           │  ← 1 2 3 →  (24 adhérents)                   │
└───────────┴───────────────────────────────────────────────┘
```

#### 4.3.3. Formulaire d'ajout d'adhérent

```
┌───────────────────────────────────────────────────────────┐
│  Centre de Loisirs - Nouvel Adhérent              Admin ▼ │
├───────────┬───────────────────────────────────────────────┤
│           │  👥 Ajouter un Adhérent                       │
│  MENU     │                                               │
│           │  ┌────────────────────────────────────────────┐│
│           │  │ Nom * : [________________]                 ││
│           │  │                                            ││
│           │  │ Prénom * : [________________]              ││
│           │  │                                            ││
│           │  │ Adresse * : [_________________________]    ││
│           │  │                                            ││
│           │  │ Code Postal * : [_____]  Ville: [________] ││
│           │  │                                            ││
│           │  │ Date de naissance * : [JJ/MM/AAAA]         ││
│           │  │                                            ││
│           │  │ * Champs obligatoires                      ││
│           │  │                                            ││
│           │  │ [Annuler]  [Enregistrer]                   ││
│           │  └────────────────────────────────────────────┘│
└───────────┴───────────────────────────────────────────────┘
```

#### 4.3.4. Calendrier des séances

```
┌───────────────────────────────────────────────────────────┐
│  Centre de Loisirs - Planning                      Admin ▼│
├───────────┬───────────────────────────────────────────────┤
│           │  📅 Calendrier des Séances  [+ Planifier]     │
│  MENU     │                                               │
│           │  Octobre 2025      [← Semaine →]              │
│           │                                               │
│           │  ┌───┬───┬───┬───┬───┬───┬───┐               │
│           │  │Lu │Ma │Me │Je │Ve │Sa │Di │               │
│           │  ├───┼───┼───┼───┼───┼───┼───┤               │
│           │  │   │   │   │   │   │   │   │               │
│           │  │20 │21 │22 │23 │24 │25 │26 │               │
│           │  │🧗│🎪│🧗│🧶│🎸│🎿│🎪│               │
│           │  │14h│10h│16h│14h│9h │15h│11h│               │
│           │  ├───┼───┼───┼───┼───┼───┼───┤               │
│           │  │27 │28 │29 │30 │31 │   │   │               │
│           │  │🧗│🧶│🎸│   │   │   │   │               │
│           │  │14h│10h│16h│   │   │   │   │               │
│           │  └───┴───┴───┴───┴───┴───┴───┘               │
│           │                                               │
│           │  🧗 Escalade  🎪 Cirque  🧶 Tricot            │
│           │  🎸 Rock      🎿 Raquette                     │
└───────────┴───────────────────────────────────────────────┘
```

------

## 5. Architecture du projet

### 5.1. Structure des répertoires simplifiée

L'arborescence du projet suit une organisation professionnelle séparant clairement la documentation de la partie développement à venir :

```
centre-loisirs/
├── .git/                          # Gestion de version Git
├── .gitignore
│
├── docs/                          # 📚 DOCUMENTATION DU PROJET
│   ├── projet/                    # Rendus et livrables
│   │   ├── rendu1_gestion_gitlab.md
│   │   ├── rendu2_planification_gantt.md
│   │   ├── rendu3_env_travail.md
│   │   └── rendu4_conception.md
│   └── images/                    # Assets de documentation
│       ├── mcd.png
│       ├── mld.png
│       ├── diagramme-contexte-statique.png
│       ├── diagramme-cas-utilisation.png
│       ├── diagramme-flux-admin.png
│       └── maquettes/
│
├── sql/                           # 🗄️ SCRIPTS BASE DE DONNÉES
│   └── create_database.sql
│
├── app/                           # ⚙️ CODE APPLICATION (à développer - Rendu 5)
│   ├── Controllers/               # Contrôleurs MVC
│   ├── Models/                    # Modèles métier
│   ├── Views/                     # Vues et templates
│   └── Core/                      # Classes système
│
├── public/                        # 🌐 PARTIE PUBLIQUE (accessible web)
│   ├── index.php                  # Point d'entrée unique
│   ├── .htaccess                  # Configuration Apache
│   └── assets/                    # Ressources statiques
│       ├── css/
│       ├── js/
│       └── images/
│
├── config/                        # ⚙️ CONFIGURATION
│   ├── database.php
│   └── constants.php
│
├── storage/                       # 📦 STOCKAGE
│   ├── logs/
│   └── cache/
│
├── README.md                      # Documentation générale
└── composer.json                  # Dépendances PHP
```

**Points clés de l'organisation :**

✅ **Documentation centralisée** : Tous les rendus et documents sont dans `docs/projet/`

✅ **Séparation sécurisée** : Seul le dossier `public/` sera accessible via le serveur web

✅ **Architecture MVC prête** : Structure préparée pour le développement des phases suivantes (Rendu 5)

✅ **Base de données** : Scripts SQL organisés dans un répertoire dédié

**Structure du développement à venir (Rendu 5) :**

Le dossier `app/` contiendra l'implémentation MVC complète avec :

- **Controllers/** : Gestion des requêtes HTTP (AdherentController, ActiviteController, etc.)
- **Models/** : Classes métier et accès aux données (Adherent, Activite, Seance, Participation)
- **Views/** : Templates HTML/PHP organisés par fonctionnalité
- **Core/** : Classes système (Router, Database, Controller de base)

Cette organisation respecte les bonnes pratiques de sécurité et permettra un développement structuré et maintenable.

------

### 5.2. Configuration serveur

**Environnement de développement :**

- Serveur : WSL2 / Multipass Ubuntu 22.04
- Apache 2.4.x
- PHP 8.1.x
- MariaDB 10.6.x

**Environnement de test :**

- Machine virtuelle dédiée (Multipass)
- Configuration identique à la production
- Base de données séparée avec jeu de données de test

Aucun changement n'a été apporté à la configuration définie dans le Rendu 3.

------

## 6. Récapitulatif des livrables

### 6.1. Diagrammes produits

✅ **Diagramme de contexte statique** - Identification de l'acteur Admin et du système

✅ **Diagramme de cas d'utilisation** - 5 cas d'utilisation principaux avec relations include

✅ **Diagramme d'activité** - Flux administrateur avec tous les parcours possibles

✅ **Modèle Conceptuel de Données (MCD)** - Fourni par le bénévole, analysé et expliqué

✅ **Modèle Logique de Données (MLD)** - Transformation en modèle relationnel avec clés

✅ **Modèle Physique de Données** - Script SQL complet avec :

- Création de la base et des 4 tables
- Contraintes d'intégrité référentielle
- Index pour optimisation
- Structure prête pour l'insertion de données de test (Rendu 5)

### 6.2. Design et ergonomie

✅ **Charte graphique** - Disponible sur Figma avec palette de couleurs, typographie, principes de design

✅ **Navigation** - Structure du menu et parcours utilisateur définis

✅ **Wireframes** - Vues principales décrites :

- Dashboard avec statistiques
- Liste des adhérents avec recherche
- Formulaire d'ajout d'adhérent
- Calendrier des séances

### 6.3. Architecture technique

✅ **Structure des répertoires** - Organisation MVC préparée, documentation centralisée

✅ **Sécurité** - Séparation public/privé respectée

✅ **Configuration** - Environnement stable (Rendu 3)

------

## 7. Prochaines étapes (Rendu 5)

### 7.1. Développement à réaliser

**Phase 1 - Base de l'application :**

- Configuration du routeur et du système MVC
- Connexion à la base de données
- Templates de base (header, footer, sidebar)

**Phase 2 - CRUD Adhérents :**

- Liste avec pagination et recherche
- Formulaire de création
- Modification et suppression

**Phase 3 - CRUD Activités :**

- Gestion complète des activités
- Affichage des coûts et prix

**Phase 4 - Gestion des Séances :**

- Calendrier interactif
- Planification de séances
- Lien avec les activités

**Phase 5 - Participations :**

- Formulaire d'assignation adhérent/séance
- Saisie des notes d'appréciation
- Statistiques et visualisations

### 7.2. Échéances

- **Rendu 5** : 12/11/2025 (mise en ligne)
- **Soutenance** : 13/11/2025

### 7.3. Tests à prévoir

- Tests de création/modification/suppression pour chaque entité
- Tests d'intégrité référentielle
- Tests de validation des formulaires
- Tests de navigation
- Tests de responsive design

------

## Conclusion

Ce document de conception pose les bases solides pour le développement de l'application du centre de loisirs. Tous les éléments nécessaires ont été définis :

- ✅ La structure des données est modélisée (MCD, MLD, script SQL)
- ✅ Les fonctionnalités sont identifiées (diagrammes UML)
- ✅ L'interface utilisateur est conçue (navigation, wireframes, maquettes Figma)
- ✅ L'architecture technique est définie (répertoires, sécurité)

Le développement peut maintenant débuter en suivant cette conception, avec l'assurance que tous les aspects du projet ont été anticipés et réfléchis.

------

**Document réalisé dans le cadre du projet RAN CDA 2025**

------

## Annexes

### Images du projet

Les images suivantes sont référencées dans ce document :

1. **mcd.png** - Modèle Conceptuel de Données (entités-associations)
2. **mld.png** - Modèle Logique de Données (modèle relationnel)
3. **diagramme-contexte-statique.png** - Diagramme de contexte UML
4. **diagramme-cas-utilisation.png** - Diagramme des cas d'utilisation
5. **diagramme-flux-admin.png** - Diagramme d'activité du flux administrateur

### Liens externes

- **Maquettes Figma** : [https://www.figma.com/design/fzYQ8UemEx0l5dmEJE8Tmk/Maquette_CentreDeLoisirs](https://www.figma.com/design/fzYQ8UemEx0l5dmEJE8Tmk/Maquette_CentreDeLoisirs?node-id=0-1&t=3jgLI0iBZWI9vi9T-1)
- **Projet GitLab** : [Référentiel du projet Centre de Loisirs]
- **Documentation Rendu 3** : Configuration de l'environnement de travail