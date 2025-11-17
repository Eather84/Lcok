<?php
/**
 * API pour supprimer une publication
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    die('Non autorisé');
}

$post_id = $_GET['post_id'] ?? null;

if (!$post_id) {
    die('Post non trouvé');
}

// Vérifier que c'est bien le propriétaire du post
$stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = ?');
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post || $post['user_id'] != $_SESSION['user_id']) {
    die('Non autorisé');
}

// Supprimer le post
$stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
$stmt->execute([$post_id]);

header('Location: /?page=profile&id=' . $_SESSION['user_id']);
?>
