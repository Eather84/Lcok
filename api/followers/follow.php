<?php
/**
 * API pour suivre/ne pas suivre un utilisateur
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    die('Non autorisé');
}

$user_id = $_POST['user_id'] ?? null;

if (!$user_id || $user_id == $_SESSION['user_id']) {
    header('Location: /?page=home');
    exit;
}

// Vérifier si l'utilisateur suit déjà
$stmt = $pdo->prepare('SELECT id FROM followers WHERE follower_id = ? AND following_id = ?');
$stmt->execute([$_SESSION['user_id'], $user_id]);

if ($stmt->fetch()) {
    // Unfollow
    $stmt = $pdo->prepare('DELETE FROM followers WHERE follower_id = ? AND following_id = ?');
    $stmt->execute([$_SESSION['user_id'], $user_id]);
} else {
    // Follow
    $stmt = $pdo->prepare('INSERT INTO followers (follower_id, following_id) VALUES (?, ?)');
    $stmt->execute([$_SESSION['user_id'], $user_id]);
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/?page=home'));
?>
