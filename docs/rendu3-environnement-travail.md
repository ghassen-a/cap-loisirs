# Configuration de l'environnement de travail - Projet RAN CDA

## Contexte du projet

Ce document présente la configuration de mon environnement de développement pour le projet de gestion d'activités d'un centre de loisirs. L'objectif était de mettre en place un environnement professionnel utilisant les technologies Linux, sans recourir aux solutions simplifiées comme XAMPP ou WAMP.

## 1. Liste des logiciels et versions

### Système d'exploitation
- **Ubuntu** : 24.04.3 LTS (Codename: noble)
- **Machine virtuelle** : Multipass (sur macOS)

### Serveur web et base de données
- **Apache** : 2.4.58 (Ubuntu) - Built: 2025-08-11T11:10:09
- **MariaDB** : 15.1 Distrib 10.11.13-MariaDB (debian-linux-gnu x86_64)
- **phpMyAdmin** : Interface web de gestion MySQL/MariaDB (installation en cours)

### Langages et outils de développement
- **PHP** : 8.3.6 (cli) avec Zend Engine v4.3.6 et Zend OPcache
- **Git** : 2.43.0
- **cURL** : 8.5.0 (avec OpenSSL, HTTP2, TLS)
- **Nano** : 7.2 (éditeur de texte en ligne de commande)

### Environnement de développement
- **Éditeur principal** : Visual Studio Code (sur macOS hôte)
- **Terminal** : Terminal macOS + SSH vers VM
- **Gestionnaire de versions** : GitLab avec authentification HTTPS
- **Documentation** : Markdown avec captures d'écran

### Outils de virtualisation
- **Multipass** : Gestionnaire de machines virtuelles Ubuntu

## 2. Procédure d'installation

### 2.1 Création et configuration de la machine virtuelle

J'ai choisi d'utiliser Multipass pour créer un environnement Linux isolé sur mon Mac :

```bash
# Création de la VM avec des ressources adaptées au projet
multipass launch --name RAN-CDA-VM --memory 2G --disk 10G ubuntu

# Connexion à la VM
multipass shell RAN-CDA-VM
```

### 2.2 Installation des composants serveur

Une fois connecté à la VM Ubuntu, j'ai procédé à l'installation de la stack LAMP :

```bash
# Mise à jour du système (première étape importante)
sudo apt update && sudo apt upgrade -y

# Installation d'Apache comme serveur web
sudo apt install apache2 -y

# Installation de MariaDB (choix fait par rapport à MySQL)
sudo apt install mariadb-server -y

# Installation de PHP 8.3 avec les modules essentiels pour le projet
sudo apt install php libapache2-mod-php php-mysql php-cli php-curl php-json php-mbstring -y

# Installation des outils de développement
sudo apt install git curl nano -y
```

**Note personnelle :** J'ai rencontré quelques problemes pendant l'installation de MariaDB, notamment pour la configuration sécurisée. J'ai préféré reporter cette étape pour me concentrer sur les rendus urgents.

### 2.3 Configuration et activation des services

```bash
# Démarrage et activation automatique des services
sudo systemctl start apache2
sudo systemctl enable apache2
sudo systemctl start mariadb
sudo systemctl enable mariadb

# Vérification que tout fonctionne
sudo systemctl status apache2
sudo systemctl status mariadb
```

## 3. Configuration spécifique

### 3.1 Configuration Apache
```bash
# Activation des modules nécessaires
sudo a2enmod rewrite
sudo a2enmod ssl

# Configuration du DocumentRoot (à adapter selon l'architecture)
sudo nano /etc/apache2/sites-available/000-default.conf
```

### 3.2 Configuration MariaDB
```bash
# Sécurisation de l'installation MariaDB
sudo mysql_secure_installation

# Création de la base de données du projet
sudo mysql -u root -p
```

### 3.3 Configuration PHP
```bash
# Configuration PHP pour le développement
sudo nano /etc/php/8.*/apache2/php.ini
# Paramètres recommandés :
# display_errors = On
# error_reporting = E_ALL
# max_execution_time = 300
```

## 4. Architecture des répertoires du projet

```
RAN-CDA-Projet/
├── docs/                    # Documentation du projet
│   ├── gitlab-guide.md     # Guide GitLab (Rendu 1)
│   ├── planification.md    # Planification (Rendu 2)
│   └── environnement-travail.md  # Ce document (Rendu 3)
├── src/                    # Code source de l'application
│   ├── public/            # Répertoire web public (DocumentRoot)
│   │   ├── index.php
│   │   ├── css/
│   │   ├── js/
│   │   └── assets/
│   ├── app/               # Code application (hors web public)
│   │   ├── models/
│   │   ├── views/
│   │   ├── controllers/
│   │   └── config/
│   └── database/          # Scripts SQL
│       ├── schema.sql
│       └── data.sql
├── tests/                 # Tests unitaires et fonctionnels
└── README.md             # Documentation générale du projet
```

### Points de sécurité pris en compte :
- **Séparation du code** : Seul le répertoire `public/` est accessible via le serveur web
- **Configuration hors web** : Fichiers de configuration dans `app/config/` non accessibles via HTTP
- **Données sensibles** : Pas de mots de passe en dur dans le code
- **Droits d'accès** : Permissions restrictives sur les répertoires sensibles

## 5. Procédure de déploiement vers l'environnement de tests

### 5.1 Déploiement local
```bash
# Synchronisation du code vers le DocumentRoot
sudo cp -r src/public/* /var/www/html/

# Application des bonnes permissions
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/

# Redémarrage d'Apache
sudo systemctl restart apache2
```

### 5.2 Déploiement via Git
```bash
# Clone du repository dans la VM
git clone [URL_GITLAB_REPO] /tmp/projet
cd /tmp/projet

# Déploiement de la branche principale
git checkout main
sudo cp -r src/public/* /var/www/html/

# Mise à jour de la base de données
mysql -u [user] -p [database] < database/schema.sql
mysql -u [user] -p [database] < database/data.sql
```

## 6. Conventions de nommage des commits

### Structure des messages de commit
```
<type>(<scope>): <description>

[corps du message optionnel]

[pied de page optionnel]
```

### Types de commits (alignés avec les labels GitLab)
- **feat** : Nouvelle fonctionnalité (label `feature`)
- **fix** : Correction de bug
- **docs** : Documentation uniquement (label `documentation`)
- **setup** : Configuration environnement (label `setup`)
- **design** : Maquettes et charte graphique (label `design`)
- **uml** : Diagrammes UML (label `uml`)
- **bdd** : Base de données (label `bdd`)
- **deploy** : Déploiement (label `deployment`)

### Exemples selon les phases du projet
```bash
# Phase 1 - Documentation
git commit -m "docs(gitlab): ajout guide gestion tickets et milestones"
git commit -m "docs(planning): création planification GANTT"

# Phase 2 - Environnement
git commit -m "setup(apache): configuration serveur web Apache 2.4.58"
git commit -m "setup(mariadb): installation et configuration MariaDB 10.11.13"
git commit -m "docs(env): documentation environnement de travail"

# Phase 3 - Conception
git commit -m "design(maquettes): création charte graphique et wireframes"
git commit -m "uml(conception): diagrammes cas d'utilisation et séquence"
git commit -m "bdd(mcd): modèle conceptuel de données centre loisirs"

# Phase 4 - Développement
git commit -m "feat(adherents): CRUD complet gestion adhérents"
git commit -m "feat(activites): système gestion activités et séances"
git commit -m "bdd(schema): script création base avec données de test"
git commit -m "deploy(test): mise en ligne environnement de test"
```

### Workflow GitFlow adapté au projet
- **main** : Code de production stable
- **develop** : Branche de développement principal  
- **feature/adherents-crud** : Gestion des adhérents
- **feature/activites-seances** : Gestion activités et séances
- **feature/participations-notes** : Système participations et notations
- **docs/rendu-X** : Branches pour les documentations
- **hotfix/fix-urgent** : Corrections critiques

