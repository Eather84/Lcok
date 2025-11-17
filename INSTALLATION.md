# Guide d'installation - Lcok

## Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Apache avec mod_rewrite activé

## Étapes d'installation

### 1. Cloner le repository

\`\`\`bash
git clone https://github.com/Eather84/Lcok.git
cd Lcok
\`\`\`

### 2. Copier les fichiers de configuration

\`\`\`bash
cp config/database.example.php config/database.php
cp config/config.example.php config/config.php
cp config/mail.example.php config/mail.php
\`\`\`

### 3. Éditer les fichiers de configuration

Ouvrez les fichiers avec votre éditeur préféré et remplissez vos données :

**config/database.php :**
- DB_HOST : localhost (ou votre serveur MySQL)
- DB_USER : root (ou votre utilisateur MySQL)
- DB_PASS : votre mot de passe MySQL
- DB_NAME : lcok_social

**config/config.php :**
- SITE_URL : http://localhost:8000 (ou votre domaine)

**config/mail.php :** (optionnel pour tester)
- Laissez par défaut ou configurez Gmail/autre SMTP

### 4. Créer la base de données

\`\`\`bash
mysql -u root -p
CREATE DATABASE lcok_social;
EXIT;
\`\`\`

### 5. Initialiser les tables

\`\`\`bash
php init_database.php
\`\`\`

### 6. Lancer le serveur

\`\`\`bash
php -S localhost:8000 -t public
\`\`\`

### 7. Accéder au site

Ouvrez votre navigateur : http://localhost:8000

---

## Dépannage

**Erreur "Connection refused"**
- Vérifiez que MySQL est en cours d'exécution
- Vérifiez les identifiants dans config/database.php

**Erreur 404**
- Vérifiez que .htaccess est bien dans le dossier public/
- Vérifiez que mod_rewrite est activé

**Fichiers config manquants**
- Copiez les fichiers .example.php et éditez-les

---

Besoin d'aide ? Consultez le README.md
\`\`\`
