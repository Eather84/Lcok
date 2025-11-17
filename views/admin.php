<?php
/**
 * Dashboard d'administration
 */

require_once dirname(__DIR__) . '/config/admin.php';
checkAdminAccess();

// Récupérer les statistiques
$stats = [];

// Nombre total d'utilisateurs
$stmt = $pdo->query('SELECT COUNT(*) as count FROM users');
$stats['total_users'] = $stmt->fetch()['count'];

// Nombre de posts
$stmt = $pdo->query('SELECT COUNT(*) as count FROM posts');
$stats['total_posts'] = $stmt->fetch()['count'];

// Nombre de commentaires
$stmt = $pdo->query('SELECT COUNT(*) as count FROM comments');
$stats['total_comments'] = $stmt->fetch()['count'];

// Utilisateurs actifs (en ligne dans les 24 dernières heures)
$stmt = $pdo->query('SELECT COUNT(*) as count FROM users WHERE last_login > DATE_SUB(NOW(), INTERVAL 24 HOUR)');
$stats['active_users'] = $stmt->fetch()['count'];

// Utilisateurs non vérifiés
$stmt = $pdo->query('SELECT COUNT(*) as count FROM users WHERE email_verified = 0');
$stats['unverified_users'] = $stmt->fetch()['count'];

// Posts du dernier jour
$stmt = $pdo->query('SELECT COUNT(*) as count FROM posts WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)');
$stats['posts_today'] = $stmt->fetch()['count'];

// Utilisateurs récemment créés
$stmt = $pdo->prepare('
    SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at, u.email_verified
    FROM users u
    ORDER BY u.created_at DESC
    LIMIT 10
');
$stmt->execute();
$recent_users = $stmt->fetchAll();

// Posts récents
$stmt = $pdo->prepare('
    SELECT p.id, p.content, p.created_at, u.username, u.first_name, u.last_name,
           (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reactions_count,
           (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 10
');
$stmt->execute();
$recent_posts = $stmt->fetchAll();
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <p>Bienvenue, <?php echo htmlspecialchars($current_user['first_name']); ?>!</p>
    </div>

    <!-- Stats -->
    <div class="admin-stats">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Utilisateurs totaux</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_posts']; ?></h3>
                <p>Publications totales</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_comments']; ?></h3>
                <p>Commentaires totaux</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🟢</div>
            <div class="stat-content">
                <h3><?php echo $stats['active_users']; ?></h3>
                <p>Actifs (24h)</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div class="stat-content">
                <h3><?php echo $stats['unverified_users']; ?></h3>
                <p>Non vérifiés</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✨</div>
            <div class="stat-content">
                <h3><?php echo $stats['posts_today']; ?></h3>
                <p>Posts aujourd'hui</p>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="admin-content">
        <div class="admin-section">
            <div class="section-header">
                <h2>Utilisateurs récents</h2>
                <a href="/admin/users.php" class="btn-small">Voir tous</a>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Créé</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_users as $user): ?>
                        <tr>
                            <td>
                                <a href="/?page=profile&id=<?php echo $user['id']; ?>" class="user-link">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['email_verified']): ?>
                                    <span class="badge badge-success">✓ Vérifié</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">⚠️ Non vérifié</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/api/admin/view-user.php?id=<?php echo $user['id']; ?>" class="btn-mini">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-section">
            <div class="section-header">
                <h2>Publications récentes</h2>
                <a href="/admin/posts.php" class="btn-small">Voir tous</a>
            </div>

            <div class="posts-list-admin">
                <?php foreach ($recent_posts as $post): ?>
                    <div class="post-admin-item">
                        <div class="post-admin-header">
                            <a href="/?page=profile&id=<?php echo $post['user_id']; ?>" class="post-author-admin">
                                <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                            </a>
                            <span class="post-date-admin"><?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></span>
                        </div>
                        <div class="post-content-admin">
                            <?php echo htmlspecialchars(substr($post['content'], 0, 100)); ?>
                            <?php if (strlen($post['content']) > 100): ?>...<?php endif; ?>
                        </div>
                        <div class="post-stats-admin">
                            <span>👍 <?php echo $post['reactions_count']; ?></span>
                            <span>💬 <?php echo $post['comments_count']; ?></span>
                        </div>
                        <div class="post-actions-admin">
                            <a href="/api/admin/moderate-post.php?id=<?php echo $post['id']; ?>&action=view" class="btn-mini">Voir</a>
                            <a href="/api/admin/moderate-post.php?id=<?php echo $post['id']; ?>&action=delete" onclick="return confirm('Supprimer ce post?')" class="btn-mini btn-danger">Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
