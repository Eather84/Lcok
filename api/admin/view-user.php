<?php
/**
 * Afficher les détails d'un utilisateur (pour admin)
 */

session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/admin.php';

checkAdminAccess();

$user_id = $_GET['id'] ?? 0;
header('Location: /?page=profile&id=' . $user_id);
?>
