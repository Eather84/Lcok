<?php
/**
 * Page d'annuaire - Tous les utilisateurs
 */

if (!$is_logged_in) {
    header('Location: /?page=login');
    exit;
}

$page = isset($_GET['dir_page']) ? (int)$_GET['dir_page'] : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$per_page = 24;
$offset = ($page - 1) * $per_page;

// Construire la requête selon le tri
$order_by = '';
switch ($sort) {
    case 'active':
        $order_by = 'u.last_login DESC';
        break;
    case 'popular':
        $order_by = '(SELECT COUNT(*) FROM followers WHERE following_id = u.id) DESC';
        break;
    case 'newest':
    default:
        $order_by = 'u.created_at DESC';
        break;
}

// Récupérer les utilisateurs
$stmt = $pdo->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM followers WHERE follower_id = {$_SESSION['user_id']} AND following_id = u.id) as is_following,
           (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as followers_count,
           (SELECT COUNT(*) FROM posts WHERE user_id = u.id) as posts_count
    FROM users u
    WHERE u.id != {$_SESSION['user_id']} AND u.email_verified = 1
    ORDER BY {$order_by}
    LIMIT {$per_page} OFFSET {$offset}
");
$users = $stmt->fetchAll();

// Compter total
$count_stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE id != {$_SESSION['user_id']} AND email_verified = 1");
$total = $count_stmt->fetch()['total'];
$total_pages = ceil($total / $per_page);
?>

<div class="directory-container">
    <div class="directory-header">
        <h1><?php echo $translations['members']; ?></h1>
        <p><?php echo sprintf($translations['showing_members'], $total); ?></p>
        
        <div class="directory-filters">
            <a href="/?page=directory&sort=newest" class="filter-btn <?php echo $sort === 'newest' ? 'active' : ''; ?>">
                ⏱️ <?php echo $translations['newest']; ?>
            </a>
            <a href="/?page=directory&sort=popular" class="filter-btn <?php echo $sort === 'popular' ? 'active' : ''; ?>">
                ⭐ <?php echo $translations['popular']; ?>
            </a>
            <a href="/?page=directory&sort=active" class="filter-btn <?php echo $sort === 'active' ? 'active' : ''; ?>">
                🟢 <?php echo $translations['active']; ?>
            </a>
        </div>
    </div>

    <div class="users-directory-grid">
        <?php foreach ($users as $user): ?>
            <div class="user-directory-card">
                <div class="card-cover"></div>
                <img src="<?php echo $user['profile_picture'] ?? '/placeholder-user.jpg'; ?>" alt="<?php echo $user['username']; ?>" class="card-avatar">
                
                <div class="card-content">
                    <a href="/?page=profile&id=<?php echo $user['id']; ?>" class="card-name">
                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                    </a>
                    <p class="card-handle">@<?php echo htmlspecialchars($user['username']); ?></p>
                    
                    <div class="card-info">
                        <span title="Posts">📝 <?php echo $user['posts_count']; ?></span>
                        <span title="Followers">👥 <?php echo $user['followers_count']; ?></span>
                    </div>

                    <form method="POST" action="/api/followers/follow.php">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <button type="submit" class="btn-follow-small <?php echo $user['is_following'] ? 'following' : ''; ?>">
                            <?php echo $user['is_following'] ? '✓ ' . $translations['following'] : '+ ' . $translations['follow']; ?>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="/?page=directory&sort=<?php echo $sort; ?>&dir_page=<?php echo $page - 1; ?>" class="page-link">&laquo; <?php echo $translations['previous']; ?></a>
            <?php endif; ?>

            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <a href="/?page=directory&sort=<?php echo $sort; ?>&dir_page=<?php echo $i; ?>" 
                   class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="/?page=directory&sort=<?php echo $sort; ?>&dir_page=<?php echo $page + 1; ?>" class="page-link"><?php echo $translations['next']; ?> &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
