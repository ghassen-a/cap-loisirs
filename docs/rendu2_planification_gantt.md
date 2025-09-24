## Organisation générale

Le projet est structuré en **phases** qui correspondent aux **jalons (milestones)**.  
Chaque phase contient des **tickets (issues)** avec des **labels** pour organiser le travail.

### **Phase 1 – Planification & Documentation**

- **Ticket : Rédiger la documentation GitLab (Rendu 1)**  
    - **Label** : `documentation`  
    - **Échéance** : 24/09  
    - **Tâche** : expliquer comment créer et gérer tickets, milestones, Kanban et avancement.  
    - **Objectif** : montrer que je sais utiliser GitLab pour organiser un projet.  
    - **Résultat attendu** : fichier Markdown clair, utilisable par un autre développeur.  

- **Ticket : Créer la planification GANTT (Rendu 2)**  
    - **Label** : `planification`  
    - **Échéance** : 24/09  
    - **Tâche** : organiser toutes les étapes dans GitLab + Notion.  
    - **Objectif** : planifier le projet, anticiper les deadlines, visualiser l’avancement.  
    - **Résultat attendu** : vue Gantt propre dans Notion + fichier Markdown récap.  

---

### **Phase 2 – Environnement de développement**

- **Ticket : Installer Apache, PHP et MariaDB**  
    - **Label** : `setup`  
    - **Échéance** : 24/09  
    - **Tâche** : configurer un serveur local ou une VM.  
    - **Objectif** : apprendre à installer et configurer un environnement PHP pro.  
    - **Résultat attendu** : serveur fonctionnel prêt à recevoir l’app.  

- **Ticket : Configurer l’architecture des répertoires**  
    - **Label** : `setup`  
    - **Échéance** : 24/09  
    - **Tâche** : organiser les répertoires `/code`, `/docs`, `/tests` et sécuriser les accès.  
    - **Objectif** : structurer le projet comme en conditions réelles.  
    - **Résultat attendu** : arborescence claire et sécurisée dans GitLab.  

- **Ticket : Rédiger la doc de l’environnement (Rendu 3)**  
    - **Label** : `documentation`  
    - **Échéance** : 24/09  
    - **Tâche** : documenter logiciels, versions, commandes, architecture et workflow Gitflow.  
    - **Objectif** : permettre à quelqu’un d’autre de recréer mon environnement.  
    - **Résultat attendu** : fichier `rendu3_env_travail.md`.  

---

### **Phase 3 – Conception UML & Maquettes**

- **Ticket : Réaliser la charte graphique et maquettes**  
    - **Label** : `design`  
    - **Échéance** : 17/10  
    - **Tâche** : définir design, couleurs, polices, navigation, maquettes principales.  
    - **Objectif** : poser l’aspect visuel et l’ergonomie du site.  
    - **Résultat attendu** : document + images de maquettes (Figma/PowerPoint).  

- **Ticket : Créer diagrammes UML**  
    - **Label** : `uml`  
    - **Échéance** : 17/10  
    - **Tâche** : réaliser cas d’utilisation + diagrammes d’activité/séquence.  
    - **Objectif** : formaliser la logique du système avant de coder.  
    - **Résultat attendu** : fichiers UML ajoutés dans la doc.  

- **Ticket : Créer MCD et MR**  
    - **Label** : `bdd`  
    - **Échéance** : 17/10  
    - **Tâche** : concevoir le modèle conceptuel et relationnel de données.  
    - **Objectif** : structurer correctement les données pour le dev.  
    - **Résultat attendu** : schémas prêts pour SQL.  

- **Ticket : Rédiger doc de conception (Rendu 4)**  
    - Label : `documentation`  
    - Échéance : 17/10  
    - **Tâche** : assembler charte graphique, UML, MCD, MR et archi répertoires.  
    - **Objectif** : livrer une vision complète de la conception.  
    - **Résultat attendu** : fichier `rendu4_conception.md`.  

---

### **Phase 4 – Développement & Mise en ligne**

- **Ticket : Développer CRUD adhérents**  
    - Label : `feature`  
    - Échéance : 12/11  
    - **Tâche** : coder les pages et scripts pour gérer les adhérents.  
    - **Objectif** : mettre en pratique MVC + Gitflow.  
    - **Résultat attendu** : CRUD adhérents complet et testé.  

- **Ticket : Développer CRUD activités et séances**  
    - Label : `feature`  
    - Échéance : 12/11  
    - **Tâche** : coder la gestion des activités et des séances.  
    - **Objectif** : tester et valider les fonctionnalités principales.  
    - **Résultat attendu** : CRUD activités/séances opérationnel.  

- **Ticket : Développer gestion participations et notes**  
    - **Label** : `feature`  
    - **Échéance** : 12/11  
    - **Tâche** : permettre d’enregistrer participations et notes des adhérents.  
    - **Objectif** : relier utilisateurs et activités via la BDD.  
    - **Résultat attendu** : interface ou formulaire fonctionnel.  

- **Ticket : Script SQL création base + données test**  
    - **Label** : `bdd`  
    - **Échéance** : 12/11  
    - **Tâche** : générer le script SQL et insérer données de test.  
    - **Objectif** : préparer l’environnement pour le dev et les tests.  
    - **Résultat attendu** : script SQL fonctionnel.  

- **Ticket : Mise en ligne de l’application (Rendu 5)**  
    - **Label** : `deployment`  
    - **Échéance** : 12/11  
    - **Tâche** : déployer l’app sur l’environnement de test.  
    - **Objectif** : valider le fonctionnement global.  
    - **Résultat attendu** : application accessible et testable par le centre de loisirs.  
