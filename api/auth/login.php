<?php
/**
 * API de connexion - Améliorée avec validation
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /?page=login');
    exit;
}

$current_language = $_SESSION['language'] ?? DEFAULT_LANGUAGE;
$translations = include dirname(__DIR__, 2) . '/lang/' . $current_language . '.php';

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = $_POST['password'] ?? '';

$errors = [];

// Validation basique
if (empty($email)) {
    $errors[] = $translations['email_required'];
}

if (empty($password)) {
    $errors[] = $translations['password_required'];
}

if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    header('Location: /?page=login');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND email_verified = 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        $_SESSION['login_errors'] = [$translations['invalid_credentials']];
        header('Location: /?page=login');
        exit;
    }
    
    // Vérifier le mot de passe
    if (!password_verify($password, $user['password'])) {
        $_SESSION['login_errors'] = [$translations['invalid_credentials']];
        header('Location: /?page=login');
        exit;
    }
    
    // Connexion réussie
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['language'] = $user['language'];
    
    // Enregistrer l'heure de dernière connexion
    $stmt = $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
    $stmt->execute([$user['id']]);
    
    header('Location: /?page=home');
    
} catch (Exception $e) {
    error_log('Erreur connexion: ' . $e->getMessage());
    $_SESSION['login_errors'] = [$translations['connection_error']];
    header('Location: /?page=login');
}
?>
