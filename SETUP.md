# Guide de configuration de Lcok

Ce guide vous aidera à mettre en place Lcok sur votre machine locale ou serveur.

## Prérequis

- PHP 7.4+
- MySQL 5.7+
- Serveur web (Apache ou Nginx)
- Ligne de commande (bash/terminal)

## Option 1 : Installation locale (plus simple)

### 1. Télécharger le projet
\`\`\`bash
git clone https://github.com/your-username/lcok.git
cd lcok
\`\`\`

### 2. Configurer PHP
\`\`\`bash
php -S localhost:8000 -t public
\`\`\`

Visitez: `http://localhost:8000`

### 3. Initialiser la base de données

Visitez: `http://localhost:8000/init_database.php`

Ou en ligne de commande:
\`\`\`bash
php init_database.php
\`\`\`

### 4. Créer le premier utilisateur

1. Allez sur la page d'inscription
2. Remplissez le formulaire
3. Confirmez votre email
4. Connectez-vous

## Option 2 : Installation sur serveur

### 1. Transférer les fichiers

\`\`\`bash
# Via FTP
# Uploaddez le contenu de `lcok/` vers `/var/www/lcok/`

# Ou via git
cd /var/www
git clone https://github.com/your-username/lcok.git
cd lcok
\`\`\`

### 2. Configurer Apache

Éditer `/etc/apache2/sites-available/lcok.conf`:

```apache
<VirtualHost *:80>
    ServerName lcok.yourdomain.com
    ServerAlias www.lcok.yourdomain.com
    
    DocumentRoot /var/www/lcok/public
    
    <Directory /var/www/lcok/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/lcok-error.log
    CustomLog ${APACHE_LOG_DIR}/lcok-access.log combined
</VirtualHost>
