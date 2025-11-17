<?php
/**
 * Page de profil utilisateur - Améliorée
 */

if (!$id) {
    $id = $is_logged_in ? $current_user['id'] : null;
    if (!$id) {
        header('Location: /?page=login');
        exit;
    }
}

// Récupérer les informations de l'utilisateur
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$id]);
$profile_user = $stmt->fetch();

if (!$profile_user) {
    header('Location: /?page=home');
    exit;
}

// Vérifier si c'est le profil de l'utilisateur connecté
$is_own_profile = ($is_logged_in && $current_user['id'] == $id);

// Compter les followers/following
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM followers WHERE following_id = ?');
$stmt->execute([$id]);
$followers_count = $stmt->fetch()['count'];

$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM followers WHERE follower_id = ?');
$stmt->execute([$id]);
$following_count = $stmt->fetch()['count'];

// Compter les posts
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM posts WHERE user_id = ?');
$stmt->execute([$id]);
$posts_count = $stmt->fetch()['count'];

// Vérifier si l'utilisateur connecté suit ce profil
$is_following = false;
if ($is_logged_in && !$is_own_profile) {
    $stmt = $pdo->prepare('SELECT id FROM followers WHERE follower_id = ? AND following_id = ?');
    $stmt->execute([$_SESSION['user_id'], $id]);
    $is_following = (bool)$stmt->fetch();
}

// Récupérer les publications de l'utilisateur
$page = isset($_GET['posts_page']) ? (int)$_GET['posts_page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare('
    SELECT p.*, u.id as user_id, u.username, u.first_name, u.last_name, u.profile_picture,
           (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND reaction_type = "like") as likes_count,
           (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
');
$stmt->execute([$id, $per_page, $offset]);
$posts = $stmt->fetchAll();
?>

<div class="profile-container">
    <div class="profile-header">
        <div class="cover-section">
            <img src="<?php echo $profile_user['cover_picture'] ?? '/placeholder.jpg'; ?>" alt="Cover" class="cover-picture">
            <?php if ($is_own_profile): ?>
                <div class="cover-overlay">
                    <button class="btn-small" onclick="document.getElementById('cover-upload').click();">Modifier</button>
                </div>
                <form id="cover-form" method="POST" action="/api/profile/upload-cover.php" enctype="multipart/form-data" style="display:none;">
                    <input type="file" id="cover-upload" name="cover" accept="image/*" onchange="document.getElementById('cover-form').submit();">
                </form>
            <?php endif; ?>
        </div>

        <div class="profile-info">
            <div class="profile-pic-section">
                <img src="<?php echo $profile_user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $profile_user['username']; ?>" class="profile-picture">
                <?php if ($is_own_profile): ?>
                    <button class="btn-pic-edit" onclick="document.getElementById('pic-upload').click();">📷</button>
                    <form id="pic-form" method="POST" action="/api/profile/upload-picture.php" enctype="multipart/form-data" style="display:none;">
                        <input type="file" id="pic-upload" name="picture" accept="image/*" onchange="document.getElementById('pic-form').submit();">
                    </form>
                <?php endif; ?>
            </div>

            <div class="profile-details">
                <h1><?php echo htmlspecialchars($profile_user['first_name'] . ' ' . $profile_user['last_name']); ?></h1>
                <p class="username">@<?php echo htmlspecialchars($profile_user['username']); ?></p>
                <p class="bio"><?php echo nl2br(htmlspecialchars($profile_user['bio'])); ?></p>

                <div class="profile-stats">
                    <div class="stat">
                        <span class="stat-number"><?php echo $posts_count; ?></span>
                        <span class="stat-label"><?php echo $translations['posts']; ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?php echo $followers_count; ?></span>
                        <span class="stat-label"><?php echo $translations['followers']; ?></span>
                    </div>
                    <div class="stat">
                        <span class="stat-number"><?php echo $following_count; ?></span>
                        <span class="stat-label"><?php echo $translations['following']; ?></span>
                    </div>
                </div>

                <div class="profile-actions">
                    <?php if ($is_own_profile): ?>
                        <a href="/?page=settings" class="btn-primary"><?php echo $translations['edit_profile']; ?></a>
                    <?php elseif ($is_logged_in): ?>
                        <form method="POST" action="/api/followers/follow.php" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                            <button type="submit" class="btn-primary">
                                <?php echo $is_following ? $translations['unfollow'] : $translations['follow']; ?>
                            </button>
                        </form>
                        <a href="/?page=messages&user_id=<?php echo $id; ?>" class="btn-secondary"><?php echo $translations['message']; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-content">
        <div class="profile-posts">
            <h2><?php echo $translations['posts']; ?></h2>

            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p><?php echo $translations['no_posts_yet']; ?></p>
                </div>
            <?php else: ?>
                <div class="posts-list">
                    <?php foreach ($posts as $post): ?>
                        <div class="post-card">
                            <div class="post-header">
                                <div class="post-author">
                                    <img src="<?php echo $post['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $post['username']; ?>" class="avatar-sm">
                                    <div>
                                        <a href="/?page=profile&id=<?php echo $post['user_id']; ?>" class="author-name">
                                            <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                                        </a>
                                        <span class="post-time"><?php echo timeAgo(strtotime($post['created_at'])); ?></span>
                                    </div>
                                </div>
                                <?php if ($is_own_profile): ?>
                                    <div class="post-menu">
                                        <button class="menu-btn" onclick="toggleMenu(<?php echo $post['id']; ?>)">⋯</button>
                                        <div class="menu-dropdown" id="menu-<?php echo $post['id']; ?>" style="display:none;">
                                            <a href="/api/posts/delete.php?post_id=<?php echo $post['id']; ?>" onclick="return confirm('<?php echo $translations['confirm_delete']; ?>');">
                                                <?php echo $translations['delete']; ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="post-body">
                                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                                <?php if ($post['image_url']): ?>
                                    <img src="<?php echo $post['image_url']; ?>" alt="Post" class="post-image">
                                <?php endif; ?>
                            </div>

                            <div class="post-stats">
                                <span><?php echo $post['likes_count']; ?> 👍</span>
                                <span><?php echo $post['comments_count']; ?> 💬</span>
                            </div>

                            <div class="post-actions">
                                <?php if ($is_logged_in): ?>
                                    <form method="POST" action="/api/reactions/toggle.php" style="display:inline;">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <input type="hidden" name="reaction_type" value="like">
                                        <button type="submit" class="action-btn">👍 Like</button>
                                    </form>
                                    <button class="action-btn" onclick="toggleComments(<?php echo $post['id']; ?>)">💬 Comment</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleMenu(postId) {
    const menu = document.getElementById('menu-' + postId);
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

function timeAgo(timestamp) {
    const now = Math.floor(Date.now() / 1000);
    const seconds = now - timestamp;
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) return 'à l\'instant';
    if (minutes < 60) return minutes + ' min';
    if (hours < 24) return hours + ' h';
    if (days < 7) return days + ' j';
    
    const date = new Date(timestamp * 1000);
    return date.toLocaleDateString('fr-FR');
}
</script>
