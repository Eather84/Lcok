<?php
/**
 * Point d'entrée principal - Ajout du support admin
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

// Déterminer la page demandée
$page = isset($_GET['page']) ? basename($_GET['page']) : 'home';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Vérifier si l'utilisateur est connecté
$is_logged_in = isset($_SESSION['user_id']);
$current_user = null;

if ($is_logged_in) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $current_user = $stmt->fetch();
}

// Router simple
$pages = ['home', 'profile', 'login', 'register', 'logout', 'settings', 'search', 'messages', 'directory', 'admin'];

// Redirection si page invalide
if (!in_array($page, $pages)) {
    $page = 'home';
}

// Inclure le header
require_once dirname(__DIR__) . '/views/header.php';

// Inclure la page correspondante
$page_file = dirname(__DIR__) . '/views/' . $page . '.php';

if (file_exists($page_file)) {
    require_once $page_file;
} else {
    require_once dirname(__DIR__) . '/views/404.php';
}

// Inclure le footer
require_once dirname(__DIR__) . '/views/footer.php';
?>
