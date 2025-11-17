<?php
/**
 * Page des paramètres - Améliorée
 */

if (!$is_logged_in) {
    header('Location: /?page=login');
    exit;
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : $current_user['first_name'];
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : $current_user['last_name'];
    $bio = isset($_POST['bio']) ? trim($_POST['bio']) : $current_user['bio'];
    $language = $_POST['language'] ?? $current_user['language'];

    if (empty($first_name) || empty($last_name)) {
        $message = $translations['first_name_required'];
        $message_type = 'error';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, bio = ?, language = ? WHERE id = ?');
        $stmt->execute([$first_name, $last_name, $bio, $language, $_SESSION['user_id']]);
        
        $_SESSION['language'] = $language;
        $current_user['first_name'] = $first_name;
        $current_user['last_name'] = $last_name;
        $current_user['bio'] = $bio;
        $current_user['language'] = $language;
        
        $message = $translations['profile_updated'];
        $message_type = 'success';
    }
}
?>

<div class="settings-container">
    <div class="settings-box">
        <h1><?php echo $translations['edit_profile']; ?></h1>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="settings-form">
            <div class="form-group">
                <label for="first_name"><?php echo $translations['first_name']; ?></label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($current_user['first_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="last_name"><?php echo $translations['last_name']; ?></label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($current_user['last_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="4" maxlength="500"><?php echo htmlspecialchars($current_user['bio']); ?></textarea>
                <small><?php echo strlen($current_user['bio']); ?>/500</small>
            </div>
            
            <div class="form-group">
                <label for="language"><?php echo $translations['language']; ?></label>
                <select id="language" name="language">
                    <option value="en" <?php echo $current_user['language'] === 'en' ? 'selected' : ''; ?>>English</option>
                    <option value="fr" <?php echo $current_user['language'] === 'fr' ? 'selected' : ''; ?>>Français</option>
                </select>
            </div>
            
            <button type="submit" class="btn-primary"><?php echo $translations['save']; ?></button>
        </form>
    </div>
</div>
