# Lcok - Réseau Social Privé

**Lcok** est une application de réseau social privée construite en **PHP pur** avec MySQL. Conçue pour les organisations, elle permet aux utilisateurs de partager, collaborer et rester connectés en toute sécurité.

## Fonctionnalités principales

### Authentification et Sécurité
- ✅ Authentification par email avec vérification
- ✅ Mots de passe hachés avec bcrypt
- ✅ Sessions sécurisées
- ✅ Protection contre les injections SQL

### Profils utilisateurs
- ✅ Profils personnalisés avec photo de couverture et avatar
- ✅ Bio et informations personnelles
- ✅ Statistiques (posts, followers, following)
- ✅ Gestion des uploads d'images

### Réseau social
- ✅ Publications avec texte et images
- ✅ Système de likes/réactions
- ✅ Commentaires sur les posts
- ✅ Système de suivi (followers)
- ✅ Feed personnalisé

### Découverte et recherche
- ✅ Recherche d'utilisateurs et publications
- ✅ Annuaire complet des membres
- ✅ Tri par pertinence, popularité, activité
- ✅ Pagination

### Administration
- ✅ Dashboard administrateur
- ✅ Statistiques en temps réel
- ✅ Modération des posts
- ✅ Gestion des utilisateurs

### Multilingue
- ✅ Français (FR)
- ✅ Anglais (EN)
- ✅ Changeable dans les paramètres utilisateur

## Architecture technique

### Stack
- **Backend:** PHP 7.4+
- **Base de données:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript vanilla
- **Serveur web:** Apache/Nginx avec mod_rewrite

### Structure du projet

\`\`\`
lcok/
├── config/
│   ├── config.php          # Configuration générale
│   ├── database.php        # Connexion MySQL
│   ├── mail.php            # Configuration email
│   └── admin.php           # Fonctions admin
├── public/
│   ├── index.php           # Routeur principal
│   ├── .htaccess           # Configuration Apache
│   └── assets/
│       ├── css/            # Feuilles de style
│       └── js/             # JavaScript
├── views/                  # Templates PHP
├── api/                    # Endpoints API
│   ├── auth/               # Authentification
│   ├── posts/              # Gestion des posts
│   ├── comments/           # Commentaires
│   ├── reactions/          # Réactions
│   ├── followers/          # Suivi
│   ├── profile/            # Profils
│   └── admin/              # Modération
├── lang/                   # Traductions i18n
├── init_database.php       # Script d'initialisation
└── README.md
\`\`\`

## Installation

### 1. Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache avec mod_rewrite)
- Accès en ligne de commande (optionnel)

### 2. Configuration du serveur

#### Avec Apache
\`\`\`bash
# Activer mod_rewrite
a2enmod rewrite

# Configurer le VirtualHost (exemple)
<VirtualHost *:80>
    ServerName lcok.local
    DocumentRoot /var/www/lcok/public
    
    <Directory /var/www/lcok/public>
        AllowOverride All
        Order Allow,Deny
        Allow from all
    </Directory>
</VirtualHost>
\`\`\`

#### Avec PHP built-in
\`\`\`bash
php -S localhost:8000 -t public
\`\`\`

### 3. Installation de l'application

1. **Cloner le repository**
   \`\`\`bash
   git clone https://github.com/Eather84/Lcok.git
   cd Lcok
   \`\`\`

2. **Créer les fichiers de configuration (IMPORTANT!)**
   
   Les fichiers de configuration ne sont pas uploadés sur GitHub pour des raisons de sécurité. Vous devez les créer :
   
   \`\`\`bash
   cp config/database.example.php config/database.php
   cp config/config.example.php config/config.php
   cp config/mail.example.php config/mail.php
   \`\`\`

3. **Éditer les fichiers de configuration**
   
   Ouvrez les fichiers créés et remplissez vos paramètres :
   
   **config/database.php :**
   - `DB_HOST` : localhost
   - `DB_USER` : votre utilisateur MySQL
   - `DB_PASS` : votre mot de passe MySQL
   - `DB_NAME` : lcok_social

4. **Initialiser la base de données**
   \`\`\`bash
   # Via le navigateur
   http://localhost/init_database.php
   
   # Ou en ligne de commande
   php init_database.php
   \`\`\`

5. **Configurer l'email (optionnel)**
   \`\`\`bash
   # Éditer config/config.php pour SMTP
   nano config/config.php
   \`\`\`

6. **Définir les permissions**
   \`\`\`bash
   chmod 755 public/
   chmod 755 public/uploads/
   chmod 644 config/*.php
   \`\`\`

## Utilisation

### Inscription
1. Visitez la page d'inscription
2. Remplissez le formulaire
3. Confirmez votre email
4. Connectez-vous

### Créer une publication
1. Allez au Feed
2. Utilisez le compositeur de post
3. Ajoutez du texte et une image (optionnel)
4. Cliquez "Publier"

### Suivre des utilisateurs
1. Explorez l'annuaire des membres
2. Cliquez "Suivre" sur un profil
3. Voyez ses publications dans votre feed

### Administration
1. Accédez au dashboard admin (réservé aux admins)
2. Consultez les statistiques
3. Modérez le contenu si nécessaire

## Configuration

### Paramètres principaux (`config/config.php`)

\`\`\`php
define('SITE_NAME', 'Lcok');
define('SITE_URL', 'http://localhost:8000');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lcok_social');

// Email (SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
\`\`\`

### Gestion des uploads

Les fichiers uploadés sont stockés dans `public/uploads/` :
- `posts/` - Images des publications
- `profiles/` - Photos de profil
- `covers/` - Photos de couverture

**Taille maximale :** 5 MB par fichier
**Formats autorisés :** JPG, PNG, GIF, WebP

## Sécurité

### Mesures implémentées

- Mots de passe hachés avec bcrypt
- Tokens de vérification email (32 bytes)
- Validation des inputs côté serveur
- Requêtes SQL préparées (PDO)
- Protection CSRF via sessions
- Gestion des permissions utilisateur
- Nettoyage des outputs (htmlspecialchars)

### Recommandations de production

\`\`\`
1. Utiliser HTTPS (SSL/TLS)
2. Configurer des headers de sécurité
3. Limiter la taille des uploads
4. Implémenter un rate limiting
5. Ajouter 2FA pour les admins
6. Monitorer les logs
7. Faire des backups réguliers
8. Mettre à jour PHP et MySQL
\`\`\`

## Développement

### Ajouter une langue

1. Créer `lang/XX.php` (XX = code langue)
2. Ajouter les traductions
3. Mettre à jour `config/config.php`

Exemple :
\`\`\`php
// lang/es.php
return [
    'home' => 'Inicio',
    'profile' => 'Perfil',
    // ... autres traductions
];
\`\`\`

### Ajouter une fonctionnalité

1. Créer la page/API correspondante
2. Ajouter les traductions
3. Intégrer dans le routeur (`public/index.php`)
4. Tester l'accès utilisateur

### Extension : Messagerie privée

Déjà intégrée dans la base de données (table `messages`). À implémenter :
- Page `/views/messages.php`
- APIs dans `/api/messages/`
- Notifications en temps réel (WebSocket)

## Troubleshooting

### "Erreur de connexion à la base de données"
\`\`\`bash
# Vérifier les paramètres dans config/database.php
# Vérifier que MySQL est en cours d'exécution
# Vérifier les permissions de l'utilisateur MySQL
\`\`\`

### "Page non trouvée (404)"
\`\`\`bash
# Vérifier que mod_rewrite est activé (Apache)
# Vérifier les permissions du fichier .htaccess
# Vérifier la configuration du VirtualHost
\`\`\`

### "L'email de vérification n'est pas envoyé"
\`\`\`bash
# Vérifier la configuration SMTP dans config/config.php
# Vérifier les logs du serveur
# Tester avec une fonction de debug
\`\`\`

## Performance

### Optimisations implémentées

- Pagination (10 posts par page)
- Indexation de base de données
- Requêtes paramétrées
- Cache des sessions
- Assets minifiés (CSS/JS)

### Recommandations pour montée en charge

- Implémenter un cache Redis
- Utiliser un CDN pour les images
- Ajouter un pool de connexion DB
- Implémenter des jobs asynchrones
- Surveiller les performances

## Licence

MIT - Voir le fichier LICENSE pour plus de détails

## Support

### Documentation
- [README en anglais](#english-version)
- Code commenté dans tous les fichiers PHP
- Exemples d'API disponibles

### Signaler des bugs
Créez une issue GitHub avec :
1. Titre descriptif
2. Pas pour reproduire
3. Comportement attendu vs actuel
4. Logs/screenshots si applicable

### Contribuer
1. Fork le projet
2. Créez une branche (`git checkout -b feature/ma-feature`)
3. Commitez vos changements (`git commit -am 'Add feature'`)
4. Push vers la branche (`git push origin feature/ma-feature`)
5. Ouvrez une Pull Request

## Roadmap

- [ ] Notifications en temps réel
- [ ] Messagerie privée complète
- [ ] 2FA pour les admins
- [ ] Système de modération communautaire
- [ ] Analytics avancées
- [ ] Export de données
- [ ] API REST complète
- [ ] Application mobile

## Changelog

### v1.0.0 (Initial Release)
- Authentification par email
- Profils utilisateurs
- Publications et commentaires
- Système de suivi
- Recherche et annuaire
- Dashboard administrateur
- Support multilingue

---

**Créé avec ❤️ en PHP**

Dernière mise à jour : 2025
