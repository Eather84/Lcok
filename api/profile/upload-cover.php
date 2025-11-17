<?php
/**
 * API pour uploader la photo de couverture
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_FILES['cover'])) {
    die('Non autorisé');
}

$upload_dir = dirname(__DIR__, 2) . '/public/uploads/covers/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$file_ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array(strtolower($file_ext), $allowed_ext)) {
    header('Location: /?page=profile&id=' . $_SESSION['user_id']);
    exit;
}

$file_name = 'cover_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_ext;
$file_path = $upload_dir . $file_name;

if (move_uploaded_file($_FILES['cover']['tmp_name'], $file_path)) {
    $image_url = '/uploads/covers/' . $file_name;
    
    $stmt = $pdo->prepare('UPDATE users SET cover_picture = ? WHERE id = ?');
    $stmt->execute([$image_url, $_SESSION['user_id']]);
}

header('Location: /?page=profile&id=' . $_SESSION['user_id']);
?>
