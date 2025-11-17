<?php
/**
 * Page d'inscription - Améliorée avec affichage des erreurs/succès
 */

if ($is_logged_in) {
    header('Location: /?page=home');
    exit;
}

$errors = $_SESSION['register_errors'] ?? [];
$success = $_SESSION['register_success'] ?? '';
$form_data = $_SESSION['form_data'] ?? [];

// Nettoyer les sessions après affichage
unset($_SESSION['register_errors']);
unset($_SESSION['register_success']);
unset($_SESSION['form_data']);
?>

<div class="auth-container">
    <div class="auth-form">
        <h1><?php echo SITE_NAME; ?></h1>
        <h2><?php echo $translations['register']; ?></h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/api/auth/register.php">
            <div class="form-group">
                <label for="first_name"><?php echo $translations['first_name']; ?></label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="last_name"><?php echo $translations['last_name']; ?></label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="username"><?php echo $translations['username']; ?></label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email"><?php echo $translations['email']; ?></label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password"><?php echo $translations['password']; ?></label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="password_confirm"><?php echo $translations['password_confirm']; ?></label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
            
            <button type="submit" class="btn-primary"><?php echo $translations['register']; ?></button>
        </form>
        
        <p><?php echo $translations['already_have_account']; ?> <a href="/?page=login"><?php echo $translations['login_here']; ?></a></p>
    </div>
</div>
