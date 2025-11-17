<?php
/**
 * API de modération des posts
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/admin.php';

checkAdminAccess();

$action = $_GET['action'] ?? 'view';
$post_id = $_GET['id'] ?? 0;

if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    $stmt->execute([$post_id]);
    $_SESSION['success'] = 'Post supprimé';
}

header('Location: /?page=admin');
?>
