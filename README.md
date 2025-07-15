# Projet de Gestion Académique ENEAM 2025

Ce projet est une application web complète développée avec le framework Laravel 12. Elle a pour but de numériser et d'automatiser les processus de gestion académique et administrative d'un établissement d'enseignement supérieur.

## Table des matières

- [Fonctionnalités principales](#fonctionnalités-principales)
- [Technologies et Dépendances](#technologies-et-dépendances)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration](#configuration)
- [Utilisation](#utilisation)
- [Structure des Rôles](#structure-des-rôles)

## Fonctionnalités principales

L'application est divisée en deux parties principales : un portail public et un panneau d'administration sécurisé.

### Portail Public

- **Accueil et Actualités** : Présentation de l'établissement et des dernières nouvelles.
- **Informations Académiques** : Détails sur les départements, les filières et les programmes.
- **Consultation des Délibérations** : Interface sécurisée pour que les étudiants puissent consulter leurs résultats après vérification par e-mail.
- **Gestion des Réclamations** : Permet aux étudiants de soumettre des réclamations sur leurs notes.
- **Dépôt de Mémoires** : Formulaires pour le dépôt des mémoires de licence et de master.
- **Évaluation des Enseignements** : Espace permettant aux étudiants d'évaluer les cours suivis.

### Panneau d'Administration

- **Tableau de Bord** : Vue d'ensemble des activités clés en fonction du rôle de l'utilisateur.
- **Gestion des Utilisateurs** : Création, modification et assignation de rôles et permissions.
- **Structure Académique** : Gestion des années, cycles, UFR, départements, filières, classes, UE et ECUE.
- **Gestion des Enseignants** : Suivi des enseignants et de leurs contrats.
- **Gestion des Cours** : Programmation des cours, gestion du cahier de textes numérique.
- **Gestion des Délibérations** :
    - Importation en masse des notes via des fichiers Excel.
    - Traitement asynchrone des fichiers pour ne pas impacter les performances.
    - Publication des résultats et envoi de notifications par e-mail.
- **Suivi des Présences** : Génération de QR codes pour marquer la présence aux cours.
- **Gestion des Soutenances** : Organisation des jurys, planification des soutenances et validation des mémoires.
- **Evaluation des Enseignements** : Gestion des évaluations d'enseignement.

## Technologies et Dépendances

### Backend (PHP / Laravel)

- **PHP** : ^8.2
- **Framework** : Laravel 12
- **Base de données** : MySQL (configurable)
- **Dépendances clés** :
    - `spatie/laravel-permission` : Gestion des rôles et permissions.
    - `maatwebsite/excel` : Importation et exportation de données Excel.
    - `barryvdh/laravel-dompdf` : Génération de documents PDF.
    - `simplesoftwareio/simple-qrcode` : Création de QR Codes.

### Frontend

- **Bootstrap 5** : Framework CSS pour le design..
- **Tailwind CSS** : Framework CSS pour le design.
- **JavaScript** : Pour l'interactivité côté client.

## Prérequis

- PHP >= 8.2
- Composer
- Node.js et npm
- Un serveur web (Nginx, Apache) ou un serveur local
- Une base de données (MySQL, MariaDB, etc.)

## Installation

1.  **Cloner le dépôt**

    ```bash
    git clone https://votre-repository/eneam2025.git
    cd eneam2025
    ```

2.  **Installer les dépendances PHP**

    ```bash
    composer install
    ```

3.  **Installer les dépendances JavaScript**

    ```bash
    npm install
    ```

4.  **Créer le fichier d'environnement**
    Copiez le fichier `.env.example` et nommez-le `.env`.

    ```bash
    cp .env.example .env
    ```

5.  **Générer la clé d'application**
    ```bash
    php artisan key:generate
    ```

## Configuration

1.  **Configurer la base de données**
    Modifiez les variables `DB_*` dans votre fichier `.env` pour correspondre à votre configuration de base de données.

    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=eneam2025
    DB_USERNAME=root
    DB_PASSWORD=
    ```

2.  **Configurer le serveur de messagerie**
    Configurez vos identifiants de messagerie dans le fichier `.env` pour permettre l'envoi d'e-mails (notifications, vérification, etc.).

    ```
    MAIL_MAILER=smtp
    MAIL_HOST=smtp.mailtrap.io
    MAIL_PORT=2525
    MAIL_USERNAME=...
    MAIL_PASSWORD=...
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS="no-reply@eneam.test"
    MAIL_FROM_NAME="${APP_NAME}"
    ```

3.  **Lancer les migrations et les seeders**
    Pour créer la structure de la base de données et la remplir avec des données initiales (rôles, permissions, etc.) :
    ```bash
    php artisan migrate:fresh --seed
    ```

## Utilisation

1.  **Démarrer le serveur de développement Laravel**

    ```bash
    php artisan serve
    ```

2.  **Démarrer le worker de la file d'attente**
    Pour traiter les tâches en arrière-plan comme l'importation des délibérations et l'envoi d'e-mails, le worker doit être en cours d'exécution.

    ```bash
    php artisan queue:work
    ```

3.  **Accéder à l'application**
    - **Portail public** : `http://127.0.0.1:8000`
    - **Panneau d'administration** : `http://127.0.0.1:8000/admin`

## Structure des Rôles

Le système est doté d'une gestion des rôles flexible. Voici les principaux rôles préconfigurés :

- `ROLE_ADMINISTRATEUR` : Accès complet à toutes les fonctionnalités.
- `ROLE_MANAGER` : Accès étendu à la gestion académique.
- `ROLE_CD` (Chef de Département) : Gère les informations spécifiques à son département.
- `ROLE_PERSONNEL` : Accès aux fonctionnalités de gestion du personnel.
- `ROLE_PROGRAMMATION` : Gère la planification des cours.
- `ROLE_EVALUATION`: Gère les évaluations d'enseignement.
- `Responsable` : Rôle probablement lié à la gestion d'une classe ou d'un groupe d'étudiants.

