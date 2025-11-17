<?php
/**
 * API de vérification d'email
 */

require_once dirname(__DIR__, 2) . '/config/database.php';

$token = $_GET['token'] ?? '';

if (!$token) {
    die('<h1>Erreur</h1><p>Token invalide</p><p><a href="/?page=login">Retour à la connexion</a></p>');
}

try {
    $stmt = $pdo->prepare('SELECT id, email FROM users WHERE verification_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    
    if (!$user) {
        die('<h1>Erreur</h1><p>Token invalide ou expiré</p><p><a href="/?page=register">Nouvel essai</a></p>');
    }
    
    // Marquer l'email comme vérifié et supprimer le token
    $stmt = $pdo->prepare('UPDATE users SET email_verified = 1, verification_token = NULL WHERE id = ?');
    $stmt->execute([$user['id']]);
    
    echo '
    <div style="max-width: 600px; margin: 100px auto; padding: 40px; background: white; border-radius: 8px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h1 style="color: #0a66c2;">Email vérifié!</h1>
        <p>Votre email a été confirmé avec succès.</p>
        <p>Vous pouvez maintenant <a href="/?page=login" style="color: #0a66c2; text-decoration: none; font-weight: 600;">vous connecter</a> à votre compte.</p>
    </div>
    ';
    
} catch (Exception $e) {
    error_log('Erreur vérification: ' . $e->getMessage());
    die('<h1>Erreur</h1><p>Une erreur s\'est produite</p>');
}
?>
