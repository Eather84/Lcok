<?php
/**
 * Page de recherche - Système avancé
 */

if (!$is_logged_in) {
    header('Location: /?page=login');
    exit;
}

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$search_type = isset($_GET['type']) ? $_GET['type'] : 'users';
$results = [];
$total_results = 0;

if (!empty($search_query) && strlen($search_query) >= 2) {
    $search_term = '%' . $search_query . '%';
    
    if ($search_type === 'users') {
        // Rechercher les utilisateurs
        $stmt = $pdo->prepare('
            SELECT u.*, 
                   (SELECT COUNT(*) FROM followers WHERE follower_id = ? AND following_id = u.id) as is_following,
                   (SELECT COUNT(*) FROM followers WHERE follower_id = u.id AND following_id = ?) as is_follower,
                   (SELECT COUNT(*) FROM posts WHERE user_id = u.id) as posts_count,
                   (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as followers_count
            FROM users u 
            WHERE u.id != ? AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)
            ORDER BY CASE 
                WHEN u.first_name LIKE ? THEN 0
                WHEN u.username LIKE ? THEN 1
                ELSE 2
            END
            LIMIT 50
        ');
        $search_term_first = str_replace('%', '', $search_term);
        $stmt->execute([
            $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'],
            $search_term, $search_term, $search_term,
            $search_term_first . '%', $search_term_first . '%'
        ]);
        $results = $stmt->fetchAll();
        $total_results = count($results);
        
    } elseif ($search_type === 'posts') {
        // Rechercher les publications
        $stmt = $pdo->prepare('
            SELECT p.*, u.id as user_id, u.username, u.first_name, u.last_name, u.profile_picture,
                   (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND reaction_type = "like") as likes_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.content LIKE ?
            ORDER BY p.created_at DESC
            LIMIT 50
        ');
        $stmt->execute([$search_term]);
        $results = $stmt->fetchAll();
        $total_results = count($results);
    }
}
?>

<div class="search-container">
    <div class="search-header">
        <h1><?php echo $translations['search']; ?></h1>
        
        <form method="GET" class="search-form">
            <input type="hidden" name="page" value="search">
            <div class="search-box-wrapper">
                <input 
                    type="text" 
                    name="q" 
                    class="search-input" 
                    placeholder="<?php echo $translations['search_users']; ?>" 
                    value="<?php echo htmlspecialchars($search_query); ?>" 
                    autocomplete="off"
                >
                <button type="submit" class="search-btn">🔍</button>
            </div>
        </form>

        <?php if (!empty($search_query)): ?>
            <div class="search-tabs">
                <a href="/?page=search&q=<?php echo urlencode($search_query); ?>&type=users" 
                   class="tab <?php echo $search_type === 'users' ? 'active' : ''; ?>">
                    👥 <?php echo $translations['users']; ?>
                </a>
                <a href="/?page=search&q=<?php echo urlencode($search_query); ?>&type=posts" 
                   class="tab <?php echo $search_type === 'posts' ? 'active' : ''; ?>">
                    📝 <?php echo $translations['posts']; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="search-results-container">
        <?php if (empty($search_query)): ?>
            <div class="search-empty">
                <p>🔍 <?php echo $translations['start_searching']; ?></p>
            </div>
        <?php elseif (strlen($search_query) < 2): ?>
            <div class="search-error">
                <p><?php echo $translations['search_min_length']; ?></p>
            </div>
        <?php elseif ($total_results === 0): ?>
            <div class="search-empty">
                <p><?php echo $translations['no_results_found']; ?></p>
            </div>
        <?php else: ?>
            <div class="results-header">
                <p><?php echo sprintf($translations['found_results'], $total_results); ?></p>
            </div>

            <?php if ($search_type === 'users'): ?>
                <div class="users-grid">
                    <?php foreach ($results as $user): ?>
                        <div class="user-card-search">
                            <div class="user-card-cover"></div>
                            <img src="<?php echo $user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $user['username']; ?>" class="user-card-pic">
                            
                            <div class="user-card-body">
                                <a href="/?page=profile&id=<?php echo $user['id']; ?>" class="user-card-name">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </a>
                                <p class="user-card-handle">@<?php echo htmlspecialchars($user['username']); ?></p>
                                <p class="user-card-bio"><?php echo htmlspecialchars(substr($user['bio'], 0, 100)); ?></p>
                                
                                <div class="user-card-stats">
                                    <span><?php echo $user['posts_count']; ?> posts</span>
                                    <span><?php echo $user['followers_count']; ?> followers</span>
                                </div>

                                <?php if ($_SESSION['user_id'] !== $user['id']): ?>
                                    <form method="POST" action="/api/followers/follow.php" style="width: 100%;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn-follow <?php echo $user['is_following'] ? 'following' : ''; ?>">
                                            <?php echo $user['is_following'] ? $translations['following'] : $translations['follow']; ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif ($search_type === 'posts'): ?>
                <div class="posts-search-results">
                    <?php foreach ($results as $post): ?>
                        <div class="search-post-item">
                            <div class="search-post-header">
                                <a href="/?page=profile&id=<?php echo $post['user_id']; ?>" class="post-author-link">
                                    <img src="<?php echo $post['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="" class="avatar-sm">
                                    <div>
                                        <div class="post-author-name">
                                            <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                                        </div>
                                        <small>@<?php echo htmlspecialchars($post['username']); ?></small>
                                    </div>
                                </a>
                            </div>
                            <div class="search-post-content">
                                <p><?php echo htmlspecialchars(substr($post['content'], 0, 200)); ?></p>
                                <?php if ($post['image_url']): ?>
                                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="" class="search-post-image">
                                <?php endif; ?>
                            </div>
                            <div class="search-post-footer">
                                <span>👍 <?php echo $post['likes_count']; ?></span>
                                <span>💬 <?php echo $post['comments_count']; ?></span>
                                <a href="/?page=profile&id=<?php echo $post['user_id']; ?>" class="view-profile-link">Voir</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
