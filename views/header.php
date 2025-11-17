<?php
/**
 * En-tête commun - Ajout de lien admin pour les admins
 */

$current_language = $_SESSION['language'] ?? DEFAULT_LANGUAGE;
$translations = include dirname(__DIR__) . '/lang/' . $current_language . '.php';
require_once dirname(__DIR__) . '/config/admin.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="/?page=home"><?php echo SITE_NAME; ?></a>
            </div>
            <nav class="navbar-menu">
                <?php if ($is_logged_in): ?>
                    <a href="/?page=home" class="nav-link">🏠 <?php echo $translations['home']; ?></a>
                    <a href="/?page=directory" class="nav-link">👥 <?php echo $translations['members']; ?></a>
                    <a href="/?page=search" class="nav-link">🔍 <?php echo $translations['search']; ?></a>
                    <a href="/?page=profile&id=<?php echo $current_user['id']; ?>" class="nav-link">👤 <?php echo $translations['profile']; ?></a>
                    <?php if (isAdmin($_SESSION['user_id'])): ?>
                        <a href="/?page=admin" class="nav-link nav-admin">⚙️ Admin</a>
                    <?php endif; ?>
                    <a href="/?page=settings" class="nav-link">⚙️ <?php echo $translations['settings']; ?></a>
                    <a href="/?page=logout" class="nav-link">🚪 <?php echo $translations['logout']; ?></a>
                <?php else: ?>
                    <a href="/?page=login" class="nav-link"><?php echo $translations['login']; ?></a>
                    <a href="/?page=register" class="nav-link"><?php echo $translations['register']; ?></a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
