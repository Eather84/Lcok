<?php
/**
 * Page d'accueil / Feed - Améliorée avec système de publications avancé
 */

if (!$is_logged_in) {
    header('Location: /?page=login');
    exit;
}

// Récupérer les publications des utilisateurs suivis + les siennes
$page = isset($_GET['feed_page']) ? (int)$_GET['feed_page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare('
    SELECT p.id, p.content, p.image_url, p.created_at, p.user_id, 
           u.username, u.first_name, u.last_name, u.profile_picture,
           (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND reaction_type = "like") as likes_count,
           (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count,
           (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = ? AND reaction_type = "like") as user_liked
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.user_id = ? OR p.user_id IN (
        SELECT following_id FROM followers WHERE follower_id = ?
    )
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
');
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $per_page, $offset]);
$posts = $stmt->fetchAll();
?>

<div class="feed-wrapper">
    <div class="feed-container">
        <div class="feed-main">
            <!-- Compositeur de post -->
            <div class="post-composer-card">
                <div class="composer-header">
                    <img src="<?php echo $current_user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $current_user['username']; ?>" class="avatar-sm">
                    <input type="text" class="composer-input" placeholder="<?php echo $translations['whats_on_your_mind']; ?>" onclick="toggleComposer()">
                </div>

                <form id="composer-form" method="POST" action="/api/posts/create.php" enctype="multipart/form-data" style="display:none;" class="composer-form-full">
                    <textarea name="content" id="post-content" placeholder="<?php echo $translations['whats_on_your_mind']; ?>" required></textarea>
                    
                    <div class="composer-footer">
                        <div class="composer-tools">
                            <button type="button" class="tool-btn" onclick="document.getElementById('post-image').click();">
                                📷 <?php echo $translations['image']; ?>
                            </button>
                            <input type="file" id="post-image" name="image" accept="image/*" style="display:none;" onchange="showImagePreview(this)">
                            <div id="image-preview" style="margin-top: 10px; display: none;">
                                <img id="preview-img" style="max-width: 100%; border-radius: 6px;">
                                <button type="button" onclick="clearImage()" class="btn-small" style="margin-top: 8px;">✕ <?php echo $translations['remove']; ?></button>
                            </div>
                        </div>
                        
                        <div class="composer-buttons">
                            <button type="button" class="btn-cancel" onclick="toggleComposer()">Annuler</button>
                            <button type="submit" class="btn-primary"><?php echo $translations['post']; ?></button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Feed de publications -->
            <?php if (empty($posts)): ?>
                <div class="empty-feed">
                    <p><?php echo $translations['no_posts_available']; ?></p>
                    <small><?php echo $translations['follow_users_to_see_posts']; ?></small>
                </div>
            <?php else: ?>
                <div class="posts-feed">
                    <?php foreach ($posts as $post): ?>
                        <div class="post-item">
                            <div class="post-header-item">
                                <div class="post-author-info">
                                    <a href="/?page=profile&id=<?php echo $post['user_id']; ?>">
                                        <img src="<?php echo $post['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $post['username']; ?>" class="avatar-sm">
                                    </a>
                                    <div class="author-details">
                                        <a href="/?page=profile&id=<?php echo $post['user_id']; ?>" class="author-name">
                                            <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                                        </a>
                                        <span class="author-handle">@<?php echo htmlspecialchars($post['username']); ?></span>
                                        <span class="post-timestamp"><?php echo timeAgo(strtotime($post['created_at'])); ?></span>
                                    </div>
                                </div>

                                <?php if ($current_user['id'] == $post['user_id']): ?>
                                    <div class="post-menu-item">
                                        <button class="menu-icon" onclick="togglePostMenu(<?php echo $post['id']; ?>)">⋮</button>
                                        <div class="menu-items" id="menu-<?php echo $post['id']; ?>" style="display:none;">
                                            <a href="/api/posts/delete.php?post_id=<?php echo $post['id']; ?>&redirect=home" onclick="return confirm('<?php echo $translations['confirm_delete']; ?>');">
                                                🗑️ <?php echo $translations['delete']; ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="post-content-item">
                                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                                <?php if ($post['image_url']): ?>
                                    <div class="post-image-container">
                                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="Post image" class="post-image-item" onclick="viewImage(this)">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="post-engagement">
                                <div class="engagement-stats">
                                    <?php if ($post['likes_count'] > 0): ?>
                                        <span>👍 <?php echo $post['likes_count']; ?></span>
                                    <?php endif; ?>
                                    <?php if ($post['comments_count'] > 0): ?>
                                        <span>💬 <?php echo $post['comments_count']; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="post-actions-bar">
                                <form method="POST" action="/api/reactions/toggle.php" style="display:inline; flex:1;">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                    <input type="hidden" name="reaction_type" value="like">
                                    <button type="submit" class="action-button <?php echo $post['user_liked'] ? 'active' : ''; ?>">
                                        👍 <?php echo $post['user_liked'] ? $translations['liked'] : $translations['like']; ?>
                                    </button>
                                </form>
                                <button class="action-button" onclick="toggleComments(<?php echo $post['id']; ?>)">
                                    💬 <?php echo $translations['comment']; ?>
                                </button>
                                <button class="action-button" onclick="sharePost(<?php echo $post['id']; ?>)">
                                    📤 <?php echo $translations['share']; ?>
                                </button>
                            </div>

                            <!-- Section commentaires -->
                            <div class="comments-section" id="comments-<?php echo $post['id']; ?>" style="display:none;">
                                <div class="add-comment">
                                    <img src="<?php echo $current_user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="" class="avatar-xs">
                                    <form method="POST" action="/api/comments/create.php" class="comment-form">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <input type="text" name="content" placeholder="<?php echo $translations['write_comment']; ?>" required>
                                        <button type="submit" class="btn-small"><?php echo $translations['comment']; ?></button>
                                    </form>
                                </div>

                                <!-- Liste des commentaires -->
                                <div id="comments-list-<?php echo $post['id']; ?>" class="comments-list">
                                    <?php
                                    $stmt_comments = $pdo->prepare('
                                        SELECT c.*, u.username, u.first_name, u.last_name, u.profile_picture
                                        FROM comments c
                                        JOIN users u ON c.user_id = u.id
                                        WHERE c.post_id = ?
                                        ORDER BY c.created_at DESC
                                        LIMIT 5
                                    ');
                                    $stmt_comments->execute([$post['id']]);
                                    $comments = $stmt_comments->fetchAll();

                                    foreach ($comments as $comment):
                                    ?>
                                        <div class="comment-item">
                                            <img src="<?php echo $comment['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="" class="avatar-xs">
                                            <div class="comment-content">
                                                <a href="/?page=profile&id=<?php echo $comment['user_id']; ?>" class="comment-author">
                                                    <?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?>
                                                </a>
                                                <p><?php echo htmlspecialchars($comment['content']); ?></p>
                                                <small><?php echo timeAgo(strtotime($comment['created_at'])); ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar suggérés -->
        <aside class="feed-sidebar">
            <div class="sidebar-card">
                <h3><?php echo $translations['suggested_users']; ?></h3>
                <?php
                $stmt = $pdo->prepare('
                    SELECT u.*, 
                           (SELECT COUNT(*) FROM followers WHERE follower_id = ? AND following_id = u.id) as is_following
                    FROM users u 
                    WHERE u.id != ? AND u.id NOT IN (
                        SELECT following_id FROM followers WHERE follower_id = ?
                    )
                    LIMIT 5
                ');
                $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id']]);
                $suggested = $stmt->fetchAll();
                
                foreach ($suggested as $user):
                ?>
                    <div class="suggested-user">
                        <img src="<?php echo $user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $user['username']; ?>" class="avatar-sm">
                        <div class="user-info">
                            <a href="/?page=profile&id=<?php echo $user['id']; ?>" class="user-name">
                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                            </a>
                        </div>
                        <form method="POST" action="/api/followers/follow.php" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn-small"><?php echo $translations['follow']; ?></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</div>

<script>
function toggleComposer() {
    const form = document.getElementById('composer-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleComments(postId) {
    const section = document.getElementById('comments-' + postId);
    section.style.display = section.style.display === 'none' ? 'block' : 'none';
}

function togglePostMenu(postId) {
    const menu = document.getElementById('menu-' + postId);
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

function showImagePreview(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function clearImage() {
    document.getElementById('post-image').value = '';
    document.getElementById('image-preview').style.display = 'none';
}

function timeAgo(timestamp) {
    const now = Math.floor(Date.now() / 1000);
    const seconds = now - timestamp;
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) return 'à l\'instant';
    if (minutes < 60) return minutes + 'm';
    if (hours < 24) return hours + 'h';
    if (days < 7) return days + 'j';
    
    const date = new Date(timestamp * 1000);
    return date.toLocaleDateString('fr-FR');
}

function sharePost(postId) {
    const text = 'Regarde ce post: ' + window.location.href;
    if (navigator.share) {
        navigator.share({ text: text });
    } else {
        alert(text);
    }
}

function viewImage(img) {
    window.open(img.src, '_blank');
}
</script>
