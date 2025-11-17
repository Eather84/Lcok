<?php
/**
 * Déconnexion
 */

session_destroy();
header('Location: /?page=login');
exit;
?>
