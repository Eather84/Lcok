<?php
/**
 * API pour créer une publication - Améliorée
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /?page=home');
    exit;
}

$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$image_url = null;

if (empty($content)) {
    $_SESSION['error'] = 'Le contenu est obligatoire';
    header('Location: /?page=home');
    exit;
}

if (strlen($content) > 5000) {
    $_SESSION['error'] = 'Le post est trop long (max 5000 caractères)';
    header('Location: /?page=home');
    exit;
}

if (!empty($_FILES['image']['name'])) {
    $upload_dir = dirname(__DIR__, 2) . '/public/uploads/posts/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_ext, $allowed_ext)) {
        $_SESSION['error'] = 'Format d\'image non autorisé';
        header('Location: /?page=home');
        exit;
    }

    // Vérifier la taille (max 5MB)
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        $_SESSION['error'] = 'L\'image est trop grande (max 5MB)';
        header('Location: /?page=home');
        exit;
    }

    $file_name = 'post_' . $_SESSION['user_id'] . '_' . time() . '_' . uniqid() . '.' . $file_ext;
    $file_path = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
        $image_url = '/uploads/posts/' . $file_name;
    }
}

try {
    $stmt = $pdo->prepare('INSERT INTO posts (user_id, content, image_url) VALUES (?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], $content, $image_url]);
    
    $_SESSION['success'] = 'Publication créée!';
} catch (Exception $e) {
    error_log('Erreur création post: ' . $e->getMessage());
    $_SESSION['error'] = 'Erreur lors de la création du post';
}

header('Location: /?page=home');
?>
