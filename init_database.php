<?php
/**
 * Script d'initialisation de la base de données
 * À exécuter une seule fois pour créer les tables
 */

require_once 'config/database.php';

try {
    // Créer la base de données si elle n'existe pas
    $sqlDB = "CREATE DATABASE IF NOT EXISTS lcok_social CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdoTemp = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS);
    $pdoTemp->exec($sqlDB);
    
    // Sélectionner la base de données
    $pdo->exec('USE lcok_social');
    
    // Table utilisateurs
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(255) UNIQUE NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(255),
            last_name VARCHAR(255),
            bio TEXT,
            profile_picture VARCHAR(255),
            cover_picture VARCHAR(255),
            email_verified BOOLEAN DEFAULT FALSE,
            verification_token VARCHAR(255),
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            language VARCHAR(5) DEFAULT 'fr',
            INDEX (email),
            INDEX (username)
        )
    ");
    
    // Table publications/posts
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS posts (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            content TEXT NOT NULL,
            image_url VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX (user_id),
            INDEX (created_at)
        )
    ");
    
    // Table commentaires
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id INT PRIMARY KEY AUTO_INCREMENT,
            post_id INT NOT NULL,
            user_id INT NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX (post_id),
            INDEX (user_id)
        )
    ");
    
    // Table réactions (likes, emojis)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reactions (
            id INT PRIMARY KEY AUTO_INCREMENT,
            post_id INT,
            comment_id INT,
            user_id INT NOT NULL,
            reaction_type VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_reaction (post_id, comment_id, user_id, reaction_type),
            INDEX (user_id)
        )
    ");
    
    // Table abonnements (followers)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS followers (
            id INT PRIMARY KEY AUTO_INCREMENT,
            follower_id INT NOT NULL,
            following_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_follow (follower_id, following_id),
            INDEX (following_id)
        )
    ");
    
    // Table messages privés
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS messages (
            id INT PRIMARY KEY AUTO_INCREMENT,
            sender_id INT NOT NULL,
            receiver_id INT NOT NULL,
            content TEXT NOT NULL,
            is_read BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX (receiver_id),
            INDEX (created_at)
        )
    ");
    
    echo "Base de données créée avec succès!";
    
} catch (Exception $e) {
    die('Erreur lors de la création de la base de données: ' . $e->getMessage());
}
?>
