## Introduction

Ce document présente l’organisation de mon projet dans GitLab.  
L’objectif est de montrer comment j’ai utilisé les tickets (issues), les labels, les milestones (jalons) et les outils de suivi visuel (Kanban, Gantt) pour gérer mon projet.

## Organisation générale

Le projet est structuré en **phases** qui correspondent aux **jalons (milestones)**.  
Chaque phase contient des **tickets (issues)** avec des **labels** pour organiser le travail.

### Milestones (jalons)

Chaque phase du projet correspond à un **jalon**

1. Créer un jalon

    - Acceder à la section **“Programmation”** dans la barre de gauche du projet GitLab.

    - Cliquer sur **"Jalons"**.

    - Cliquier **"Nouveau jalon"**.

2. Remplir le formulaire

    - Donner un **titre clair** (ex : Phase 1 – Planification & Documentation).  

    - Définir une **date d’échéance** correspondant à la fin de la phase.

    - Décrire le jalon de manière globale car il va englober les tickets qui seront spécifiques.

3. Enregistrer

    - cliquer sur **"Créer un jalon"** .

> ⚠️ Exemple de capture écran : 
> - Vue d’ensemble des jalons créés  
>   ![Liste Milestones](./captures/milestones_list.png)  
> - Chemin pour créer un milestone (jalon)  
>   ![Ticket Détail](./captures/milestone_creation_path.png) 
> - Formulaire de création d’un milestone  
>   ![Création Milestone](./captures/milestone_creation.png)  
> - Détail d’un milestone avec tickets liés et progression  
>   ![Milestone Détail](./captures/milestone_detail.png) 

### Tickets (issues)

Pour chaque tâche du projet, j’ai créé un **ticket** :  

1. Créer un ticket

    - Acceder à la section **“Programmation”** dans la barre de gauche du projet GitLab.

    - Cliquer sur **"Tickets"**.

    - Cliquier **"Nouveau type de problème"**.

2. Remplir le formulaire

    - Donner un **titre clair** qui décrit la tâche.  

    - Ajouter un **label** pour la catégoriser (documentation, planification, setup, etc.).  

    - Associer le ticket à un **jalon** (Phase 1, Phase 2, …) pour organiser le projet dans le temps.  

    - Définir une **échéance** pour respecter les délais.  

    - Décrire la tâche, son objectif et le résultat attendu.

3. Enregistrer 

    - cliquer sur **"Créer problème"** .

> ⚠️ Exemple de capture écran : 
> - Liste des tickets déjà créés dans le projet  
>   ![Tickets Liste](./captures/tickets_list.png)  
> - Chemin pour créer un ticket  
>   ![Ticket Détail](./captures/ticket_creation_path.png)
> - Formulaire de création d’un ticket  
>   ![Création Ticket](./captures/creation_ticket.png)  
> - Ticket rempli avec labels, milestone et échéance  
>   ![Ticket Détail](./captures/ticket_detail.png) 

### Labels

J’ai créé des labels (étiquettes) personnalisés pour suivre l’avancement et le type de tâche :  

- **Thématiques** : `documentation`, `planification`, `setup`, `design`, `uml`, `bdd`, `feature`, `deployment`.  
- **Statuts** : `À faire` (bleu), `En cours` (orange), `Fait` (vert).

Méthode sans la fenetre des tickets :

1. Créer un label

    - Acceder à la section **“Gestion”** dans la barre de gauche du projet GitLab et le dérouler.

    - Cliquer sur **"Labels"**

2. Créer un nouveau label

    - Clique sur **"Nouveau label"**.

3. Remplir le formulaire

    - **Titre** : Donner un **titre clair** qui décrit la tâche.l (exemple : `À faire`, `En cours`, `Fait`, `BDD`, `design`, `uml`, etc.).
    - **Couleur** : choisis une couleur pour te repérer facilement.

4. Enregistrer

    - Clique sur **Créer un label**.

> ⚠️ Exemple de capture écran : 
> - Liste complète des labels disponibles dans le projet  
>   ![Labels Liste](./captures/labels_list.png)  
> - Chemin pour créer un label  
>   ![Ticket Détail](./captures/label_creation_path.png)
> - Formulaire de création/modification d’un label  
>   ![Création Label](./captures/labels_creation.png)  
> - Sélection de labels lors de la création d’un ticket  
>   ![Labels Ticket](./captures/labels_ticket.png)  

### Kanban

Comme mentionné au dessus, pour suivre l’avancement, j’utilise un **tableau Kanban** (tableaux des tickets sur gitlab) avec 3  labels de status qui constituent les colonnes du tableau :  

- 🟦 **À faire** (bleu)  
- 🟧 **En cours** (orange)  
- 🟩 **Fait** (vert)  

Chaque ticket se déplace dans la colonne correspondant à son état (status). Cela permet de voir rapidement où j’en suis sur chaque phase et de repérer les tâches en retard ou en cours.  

> ⚠️ Exemple de capture écran : 
> - Vue d’ensemble du tableau Kanban  
>   ![Kanban Vue](./captures/kanban.png)  
> - Détail d’une colonne avec tickets en cours  
>   ![Kanban Détail](./captures/kanban_detail.png)  
> - Exemple de ticket déplacé entre colonnes  
>   ![Kanban Move](./captures/kanban_move.png)  

## Visualisation Gantt (sur Notion)

### Diagramme de Gantt

La version gratuite de GitLab ne permet pas de visualiser un Gantt complet.  
Pour pallier ça, j’ai utilisé **Notion** :  

- Tous les tickets sont saisis dans un **tableau avec date de début et date de fin**.  
- La vue **Chronologie** (Timeline) permet de voir la progression de chaque phase.  
- Les tickets sont regroupés par phase, ce qui rend la lecture claire et intuitive.  

> ⚠️ Exemple de capture écran : 
>
> - Tableau des tickets avec dates dans Notion  
>     ![Notion Tableau](/Users/ayoub/Documents/CDA/P_CDA_RAN/Markdowns Projet/captures/notion_table.png)  
> - Vue Chronologie (Timeline) du projet  
>     ![Notion Timeline](/Users/ayoub/Documents/CDA/P_CDA_RAN/Markdowns Projet/captures/notion_timeline.png)  
> - Détail d’une phase avec ses tickets sur la frise  
>     ![Notion Phase](/Users/ayoub/Documents/CDA/P_CDA_RAN/Markdowns Projet/captures/notion_phase.png)