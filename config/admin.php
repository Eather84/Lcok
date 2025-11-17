<?php
/**
 * Configuration et fonctions administrateur
 */

// Vérifier si l'utilisateur est admin (on peut ajouter un rôle dans la BDD plus tard)
function isAdmin($user_id) {
    // Pour maintenant, les admins sont les IDs spécifiques (à adapter)
    $admin_ids = [1]; // Premier utilisateur est admin
    return in_array($user_id, $admin_ids);
}

// Vérifier les permissions admin
function checkAdminAccess() {
    if (!isset($_SESSION['user_id']) || !isAdmin($_SESSION['user_id'])) {
        header('Location: /?page=home');
        exit;
    }
}
?>
