<?php
/**
 * Configuration générale de l'application
 * COPY THIS FILE TO config.php AND FILL IN YOUR VALUES
 */

// Informations du site
define('SITE_NAME', 'Lcok');
define('SITE_URL', 'http://localhost:8000');
define('BASE_PATH', dirname(dirname(__FILE__)));

// Session
session_start();

// Timezone
date_default_timezone_set('UTC');

// Langues supportées
define('LANGUAGES', ['en' => 'English', 'fr' => 'Français']);
define('DEFAULT_LANGUAGE', 'fr');

// Clé secrète pour les tokens
define('SECRET_KEY', 'lcok_secret_key_change_in_production_' . md5(__FILE__));

// Email (à configurer avec votre serveur SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SENDER_EMAIL', 'noreply@lcok.local');
define('SENDER_NAME', 'Lcok Network');
?>
