<?php
/**
 * API pour créer un commentaire
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Non autorisé');
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$content = isset($_POST['content']) ? trim($_POST['content']) : '';

if (!$post_id || empty($content)) {
    die('Données invalides');
}

if (strlen($content) > 1000) {
    die('Commentaire trop long');
}

try {
    // Vérifier que le post existe
    $stmt = $pdo->prepare('SELECT id FROM posts WHERE id = ?');
    $stmt->execute([$post_id]);
    if (!$stmt->fetch()) {
        die('Post non trouvé');
    }

    // Créer le commentaire
    $stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)');
    $stmt->execute([$post_id, $_SESSION['user_id'], $content]);

    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/?page=home'));
} catch (Exception $e) {
    error_log('Erreur création commentaire: ' . $e->getMessage());
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/?page=home'));
}
?>
