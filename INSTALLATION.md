# Guide d'installation - Lcok

Ce guide vous aidera à installer et à lancer le projet Lcok sur votre machine locale.

## Prérequis

- **PHP 7.4** ou supérieur
- **MySQL 5.7** ou supérieur
- **Node.js LTS** (incluant npm)
- **pnpm** (gestionnaire de paquets Node.js)

Si vous n'avez pas pnpm, installez-le globalement via npm :

bash

```npm install -g pnpm=

```

                            ----------------------------------- ETAPES D'INSTALLATION -----------------------------------
    1. Cloner le repository

    2. Configurer le Backend (PHP)
        a. Copier les fichiers de configuration :
            Créez vos fichiers de configuration personnels à partir des exemples fournis.

                cp config/database.example.php config/database.php
                cp config/config.example.php config/config.php
                cp config/mail.example.php config/mail.php

        b. Éditer les fichiers de configuration :*
            Ouvrez les fichiers .php nouvellement créés et mettez à jour les informations :

                . config/database.php :
                    . DB_HOST : L'hôte de votre serveur MySQL (ex: localhost)
                    . DB_USER : Votre nom d'utilisateur MySQL (ex: root)
                    . DB_PASS : Votre mot de passe MySQL
                    . DB_NAME : Le nom de la base de données (ex: lcok_social)

                . config/config.php :
                    .SITE_URL : L'URL de base de votre backend (ex: http://localhost:8000)

    3. Installer le Frontend (Next.js) :
        Installez les dépendances du projet frontend avec pnpm.

            pnpm install

    4. Créer et initialiser la base de données.
        a. Créer la base de données
            Connectez-vous à votre client MySQL (ligne de commande, phpMyAdmin, etc.) et créez la base de données avec le nom que vous avez défini dans config/database.php.

                CREATE DATABASE IF NOT EXISTS lcok_social;

        b. Exécutez le script SQL Utilisez la base de données nouvellement créée et exécutez le script SQL ci-dessous pour créer toutes les tables nécessaires.

            USE lcok_social;

            CREATE TABLE `users` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `username` VARCHAR(50) NOT NULL UNIQUE,
                `email` VARCHAR(100) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL,
                `profile_picture` VARCHAR(255) DEFAULT 'default.jpg',
                `cover_photo` VARCHAR(255) DEFAULT 'default_cover.jpg',
                `bio` TEXT,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `is_verified` BOOLEAN DEFAULT 0,
                `verification_token` VARCHAR(255)
                );

            CREATE TABLE `posts` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT NOT NULL,
                `content` TEXT NOT NULL,
                `image_url` VARCHAR(255),
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
                );

            CREATE TABLE `comments` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `post_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `content` TEXT NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
                );

            CREATE TABLE `likes` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `post_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (`post_id`, `user_id`),
                FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
                );

            CREATE TABLE `followers` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `follower_id` INT NOT NULL,
                `following_id` INT NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (`follower_id`, `following_id`),
                FOREIGN KEY (`follower_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`following_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
                );


                            ----------------------------------- LENCEMENT DE L'APPLICATION -----------------------------------

Pour faire fonctionner l'application, vous devez lancer le serveur backend (PHP) et le serveur frontend (Next.js) dans deux "terminaux" séparés.

    1. Lancer le Server Backend (PHP)
        Depuis la racine du projet, lancez le serveur de développement PHP qui servira l'API.

            php -S localhost:8000 -t public

        Votre API sera accessible à l'adresse http://localhost:8000.

    2. Lancer le Server Frontend (Next.js)
        Depuis la racine du projet, lancez le serveur de développement Next.js.

            pnpm run dev

        Votre application sera accessible à l'adresse http://localhost:3000.

Vous pouvez maintenant ouvrir http://localhost:3000 dans votre navigateur pour utiliser Lcok !
