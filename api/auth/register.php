<?php
/**
 * API d'inscription - Améliorée avec validation complète
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/mail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /?page=register');
    exit;
}

$current_language = $_SESSION['language'] ?? DEFAULT_LANGUAGE;
$translations = include dirname(__DIR__, 2) . '/lang/' . $current_language . '.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';
$first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';

$errors = [];

// Validation des champs
if (empty($username)) {
    $errors[] = $translations['username_required'];
} elseif (strlen($username) < 3) {
    $errors[] = $translations['username_min_length'];
}

if (empty($email)) {
    $errors[] = $translations['email_required'];
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = $translations['invalid_email'];
}

if (empty($password)) {
    $errors[] = $translations['password_required'];
} elseif (strlen($password) < 6) {
    $errors[] = $translations['password_min_length'];
}

if ($password !== $password_confirm) {
    $errors[] = $translations['passwords_not_match'];
}

if (empty($first_name)) {
    $errors[] = $translations['first_name_required'];
}

if (empty($last_name)) {
    $errors[] = $translations['last_name_required'];
}

// Si des erreurs, rediriger
if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['form_data'] = [
        'username' => $username,
        'email' => $email,
        'first_name' => $first_name,
        'last_name' => $last_name
    ];
    header('Location: /?page=register');
    exit;
}

try {
    // Vérifier si l'utilisateur existe déjà
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
    $stmt->execute([$email, $username]);
    
    if ($stmt->fetch()) {
        $_SESSION['register_errors'] = [$translations['user_already_exists']];
        header('Location: /?page=register');
        exit;
    }
    
    $verification_token = bin2hex(random_bytes(32));
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Insérer l'utilisateur
    $stmt = $pdo->prepare('
        INSERT INTO users (username, email, password, first_name, last_name, verification_token, language)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ');
    
    $stmt->execute([
        $username,
        $email,
        $hashed_password,
        $first_name,
        $last_name,
        $verification_token,
        DEFAULT_LANGUAGE
    ]);
    
    sendVerificationEmail($email, $username, $verification_token, DEFAULT_LANGUAGE);
    
    $_SESSION['register_success'] = $translations['registration_successful_check_email'];
    header('Location: /?page=register');
    
} catch (Exception $e) {
    error_log('Erreur inscription: ' . $e->getMessage());
    $_SESSION['register_errors'] = [$translations['registration_error']];
    header('Location: /?page=register');
}
?>
