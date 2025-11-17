# Contributing to Lcok

Merci de votre intérêt pour contribuer à Lcok! Ce guide vous aidera à comprendre notre processus de contribution.

## Code de Conduite

Soyez respectueux envers les autres contributeurs. Toute forme de discrimination, harcèlement ou comportement toxique ne sera pas toléré.

## Comment contribuer

### Reporter des bugs

1. **Vérifiez** que le bug n'existe pas déjà
2. **Décrivez** clairement le problème
3. **Incluez** les étapes pour reproduire
4. **Joignez** les screenshots/logs si nécessaire
5. **Notez** votre environnement (PHP, MySQL, OS)

### Proposer des améliorations

1. Ouvrez une discussion (issue) pour débattre
2. Décrivez le cas d'usage
3. Expliquez les bénéfices
4. Attendez le feedback avant de coder

### Développer une fonctionnalité

1. **Fork** le projet
2. **Créez** une branche descriptive
   \`\`\`bash
   git checkout -b feature/ma-nouvelle-fonctionnalite
   \`\`\`
3. **Développez** en suivant les guidelines
4. **Testez** localement
5. **Commitez** avec messages clairs
   \`\`\`bash
   git commit -m "feat: ajouter la nouvelle fonctionnalité"
   \`\`\`
6. **Push** et ouvrez une Pull Request

## Guidelines de code

### Style PHP

\`\`\`php
// Utiliser PSR-12
- Indentation: 4 espaces
- Longueur de ligne: 120 caractères max
- Namespace: PSR-4
- Nommage: camelCase pour les variables, snake_case pour les fichiers

// Exemple
namespace App\Services;

class UserService
{
    public function createUser(string $email, string $password): User
    {
        // Logique
    }
}
\`\`\`

### Commentaires

\`\`\`php
// Commenter les parties complexes
$hash = password_hash($password, PASSWORD_BCRYPT); // Hasher le mot de passe

/**
 * Fonction: Créer un nouvel utilisateur
 * @param string $email L'email
 * @param string $password Le mot de passe
 * @return array L'utilisateur créé
 */
public function createUser(string $email, string $password): array
{
    //...
}
\`\`\`

### Base de données

- Utiliser PDO avec prepared statements
- Éviter les requêtes directes
- Ajouter des indexes pour les colonnes fréquemment interrogées

\`\`\`php
// BON
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);

// MAUVAIS
$query = "SELECT * FROM users WHERE email = '$email'"; // Injection SQL!
\`\`\`

### Sécurité

- TOUJOURS valider les inputs
- TOUJOURS échapper les outputs (htmlspecialchars)
- TOUJOURS utiliser des prepared statements
- JAMAIS stocker les mots de passe en plaintext
- JAMAIS exposer les détails d'erreur en production

## Tests

Avant de soumettre une PR:

- [ ] Tester l'authentification
- [ ] Tester les permissions utilisateur
- [ ] Tester la création/modification/suppression de contenu
- [ ] Tester sur navigateurs multiples
- [ ] Vérifier la responsive design
- [ ] Vérifier les deux langues (FR/EN)

## Process de review

1. Les mainteneurs évaluent la PR
2. Des changements peuvent être demandés
3. Après approbation, la PR est mergée
4. Votre contribution sera crédités

## Branches

- `main` - Version stable
- `develop` - Développement
- `feature/*` - Nouvelles fonctionnalités
- `fix/*` - Corrections de bugs

## Commit messages

Suivre la convention:
\`\`\`
type(scope): message

feat(auth): ajouter la vérification 2FA
fix(profile): corriger le bug d'upload d'image
docs(readme): mettre à jour les instructions
\`\`\`

Types: feat, fix, docs, style, refactor, perf, test, chore

## Licence

En contribuant, vous acceptez que votre code soit sous licence MIT.

Merci pour vos contributions!
