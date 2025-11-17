<?php
/**
 * API pour basculer les réactions - Améliorée
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 403 Forbidden');
    die('Non autorisé');
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : null;
$reaction_type = $_POST['reaction_type'] ?? 'like';

if (!$post_id || !in_array($reaction_type, ['like', 'love', 'haha', 'sad', 'angry'])) {
    header('Location: /?page=home');
    exit;
}

try {
    // Vérifier si la réaction existe
    $stmt = $pdo->prepare('SELECT id FROM reactions WHERE post_id = ? AND user_id = ? AND reaction_type = ?');
    $stmt->execute([$post_id, $_SESSION['user_id'], $reaction_type]);

    if ($stmt->fetch()) {
        // Supprimer la réaction
        $stmt = $pdo->prepare('DELETE FROM reactions WHERE post_id = ? AND user_id = ? AND reaction_type = ?');
        $stmt->execute([$post_id, $_SESSION['user_id'], $reaction_type]);
    } else {
        // Ajouter la réaction
        $stmt = $pdo->prepare('INSERT INTO reactions (post_id, user_id, reaction_type) VALUES (?, ?, ?)');
        $stmt->execute([$post_id, $_SESSION['user_id'], $reaction_type]);
    }
} catch (Exception $e) {
    error_log('Erreur réaction: ' . $e->getMessage());
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/?page=home'));
?>
