# 🏢 Cap Loisirs - Application de Gestion

> Application web de gestion des adhérents et activités pour un centre de loisirs

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-10.11-4479A1?logo=mysql)
![Apache](https://img.shields.io/badge/Apache-2.4-D22128?logo=apache)

---

## 📋 Contexte du Projet

Un centre de loisirs organise différentes activités (escalade, cirque, tricot, etc.) et souhaite **gérer les participations des adhérents** pour produire des statistiques et mieux planifier les activités.

**Objectif principal :** Centraliser les informations dans une application web pour faciliter la gestion administrative.

---

## ✨ Fonctionnalités Réalisées

### ✅ Gestion des Adhérents (CRUD Complet)
- **Créer** un nouvel adhérent avec ses informations personnelles
- **Consulter** la liste complète des adhérents inscrits
- **Modifier** les informations d'un adhérent existant
- **Supprimer** un adhérent de la base

### ✅ Gestion des Activités
- **Consulter** le catalogue des activités proposées
- Visualisation des coûts, prix et marges par activité

### ✅ Gestion des Séances
- **Consulter** toutes les séances planifiées
- Affichage des dates, heures et activités associées

### ✅ Dashboard Statistiques
- Nombre total d'adhérents actifs
- Nombre d'activités au catalogue
- Nombre de séances programmées
- Liste des prochaines séances à venir

---

## 🛠️ Technologies Utilisées

| Technologie | Version | Utilisation |
|------------|---------|-------------|
| **PHP** | 8.3.6 | Backend - Logique métier |
| **MariaDB** | 10.11.13 | Base de données relationnelle |
| **Apache** | 2.4.58 | Serveur web |
| **HTML/CSS** | 5/3 | Interface utilisateur |
| **JavaScript** | Vanilla | Interactions (sidebar, etc.) |
| **Font Awesome** | 6.4.0 | Icônes sobres |
| **Git/GitLab** | - | Gestion de versions |

**Environnement :** VM Ubuntu 24.04 via Multipass

---

## 🏗️ Architecture du Projet

### Modèle MVC (Model-View-Controller)
```
code/
├── app/
│   ├── Core/              # Classes principales
│   │   ├── Database.php   # Connexion BDD (Singleton)
│   │   └── Router.php     # Routage des URLs
│   ├── Controllers/       # Gestion des actions
│   │   ├── HomeController.php
│   │   ├── AdherentController.php
│   │   ├── ActiviteController.php
│   │   └── SeanceController.php
│   ├── Models/           # Accès aux données
│   │   ├── Adherent.php
│   │   └── Activite.php
│   └── Views/            # Affichage HTML
│       ├── layout/       # Templates communs
│       ├── home/         # Dashboard
│       ├── adherents/    # Gestion adhérents
│       ├── activites/    # Liste activités
│       └── seances/      # Liste séances
├── config/
│   └── database.php      # Configuration BDD
├── public/
│   ├── index.php         # Point d'entrée
│   ├── .htaccess         # Réécriture URLs
│   └── css/              # Feuilles de style
└── scripts/sql/
    └── create_database.sql
```

### 🔄 Fonctionnement du MVC

1. **Utilisateur** demande `/adherents`
2. **Router** analyse l'URL
3. **Controller** (`AdherentController`) récupère les données
4. **Model** (`Adherent.php`) interroge la base de données
5. **View** affiche les données en HTML
6. **Résultat** envoyé au navigateur

---

## 🗄️ Base de Données

### Schéma Relationnel (4 Tables)
```sql
Adherents
├── numAdherent (PK)
├── nom, prenom
├── adresse, codePostal, ville
└── dateNaissance

Activites
├── numActivite (PK)
├── nomActivite (UNIQUE)
├── coutUnitaire
└── prixUnitaire

Seances
├── numSeance (PK)
├── dateDebut, heureDebut
└── numActivite (FK → Activites)

Participe
├── numAdherent (FK → Adherents)
├── numSeance (FK → Seances)
└── noteAppreciation (1-5)
```

**Points clés :**
- **Clés primaires (PK)** : Identifiants uniques
- **Clés étrangères (FK)** : Relations entre tables
- **Contraintes** : Intégrité référentielle garantie

---

## 🚀 Installation

### Prérequis
- Ubuntu 22.04+
- Apache 2.4+
- PHP 8.3+
- MariaDB 10.11+

### Étapes
```bash
# 1. Cloner le projet
git clone https://gitlab.com/gharf-cda/ran_cda_gestion_activites.git
cd ran_cda_gestion_activites

# 2. Créer la base de données
mysql -u root -p < scripts/sql/create_database.sql

# 3. Configurer Apache
sudo cp /etc/apache2/sites-available/ran-cda.conf /etc/apache2/sites-available/
sudo a2ensite ran-cda
sudo a2enmod rewrite
sudo systemctl restart apache2

# 4. Accéder à l'application
http://localhost/
```

---

## 🔒 Sécurité

✅ **Requêtes préparées PDO** - Protection contre injections SQL
✅ **Validation des données** - Filtrage côté serveur
✅ **Séparation public/privé** - Code hors du DocumentRoot
✅ **Échappement HTML** - Protection XSS avec `htmlspecialchars()`

---

## 📈 Améliorations Futures

### Phase 2 (Non réalisée)
- [ ] CRUD complet Activités (création, modification, suppression)
- [ ] Gestion complète des Séances (calendrier interactif)
- [ ] Saisie des Participations avec notes d'appréciation
- [ ] Statistiques avancées (graphiques, rapports)
- [ ] Espace adhérent avec authentification
- [ ] Export de données (CSV, PDF)

---

## 👤 Auteur

**Ghassen Arfaoui**  
Formation : Concepteur Développeur d'Applications (CDA)  
Promotion : RAN CDA Temps plein 2025  
GitLab : [@gharf-cda](https://gitlab.com/gharf-cda)

---

## 📝 Licence

Projet réalisé dans le cadre de la formation CDA - CCI Campus Alsace
