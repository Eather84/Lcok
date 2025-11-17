<?php
/**
 * Page de connexion - Améliorée avec affichage des erreurs
 */

if ($is_logged_in) {
    header('Location: /?page=home');
    exit;
}

$errors = $_SESSION['login_errors'] ?? [];
unset($_SESSION['login_errors']);

$email = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $errors[] = $translations['all_fields_required'];
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND email_verified = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['language'] = $user['language'];
            header('Location: /?page=home');
            exit;
        } else {
            $errors[] = $translations['invalid_credentials'];
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-form">
        <h1><?php echo SITE_NAME; ?></h1>
        <h2><?php echo $translations['login']; ?></h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/api/auth/login.php">
            <div class="form-group">
                <label for="email"><?php echo $translations['email']; ?></label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password"><?php echo $translations['password']; ?></label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary"><?php echo $translations['login']; ?></button>
        </form>
        
        <p><?php echo $translations['no_account']; ?> <a href="/?page=register"><?php echo $translations['register_here']; ?></a></p>
    </div>
</div>
