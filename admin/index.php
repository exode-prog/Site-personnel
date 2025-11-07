<?php
require_once '../config.php';

// Vérifier si l'utilisateur est connecté
if (!is_logged_in()) {
    redirect('login.php');
}

// Récupérer les statistiques
$stmt = $pdo->query("SELECT * FROM stats_dashboard");
$stats = $stmt->fetch();

// Récupérer les derniers messages non lus
$stmt = $pdo->query("SELECT * FROM contact_messages WHERE lu = FALSE ORDER BY created_at DESC LIMIT 5");
$messages_non_lus = $stmt->fetchAll();

// Récupérer les derniers projets
$stmt = $pdo->query("SELECT p.*, c.nom as categorie_nom FROM projets p 
                     LEFT JOIN categories c ON p.categorie_id = c.id 
                     ORDER BY p.created_at DESC LIMIT 5");
$derniers_projets = $stmt->fetchAll();

// Récupérer les derniers articles
$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 5");
$derniers_articles = $stmt->fetchAll();

$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administration</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <?php include 'includes/header.php'; ?>

        <!-- Dashboard Content -->
        <div class="dashboard-container">
            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <h1 class="page-title">Tableau de Bord</h1>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['total_projets'] ?? 0; ?></h3>
                        <p>Projets</p>
                    </div>
                    <a href="projets.php" class="stat-link">Voir tout <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['total_articles'] ?? 0; ?></h3>
                        <p>Articles publiés</p>
                    </div>
                    <a href="articles.php" class="stat-link">Voir tout <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['messages_non_lus'] ?? 0; ?></h3>
                        <p>Messages non lus</p>
                    </div>
                    <a href="messages.php" class="stat-link">Voir tout <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo number_format($stats['total_vues_articles'] ?? 0); ?></h3>
                        <p>Vues d'articles</p>
                    </div>
                    <a href="articles.php" class="stat-link">Voir tout <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Messages non lus -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2><i class="fas fa-envelope"></i> Messages Non Lus</h2>
                        <a href="messages.php" class="btn-small">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($messages_non_lus) > 0): ?>
                        <div class="messages-list">
                            <?php foreach ($messages_non_lus as $msg): ?>
                            <div class="message-item">
                                <div class="message-avatar">
                                    <?php echo strtoupper(substr($msg['nom'], 0, 1)); ?>
                                </div>
                                <div class="message-content">
                                    <h4><?php echo htmlspecialchars($msg['nom']); ?></h4>
                                    <p class="message-subject"><?php echo htmlspecialchars($msg['sujet']); ?></p>
                                    <p class="message-preview"><?php echo truncate_text($msg['message'], 80); ?></p>
                                    <span class="message-time">
                                        <i class="far fa-clock"></i> <?php echo format_date($msg['created_at']); ?>
                                    </span>
                                </div>
                                <a href="message-detail.php?id=<?php echo $msg['id']; ?>" class="btn-view">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Aucun nouveau message</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Derniers projets -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2><i class="fas fa-briefcase"></i> Derniers Projets</h2>
                        <a href="projets.php" class="btn-small">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($derniers_projets) > 0): ?>
                        <div class="projects-list">
                            <?php foreach ($derniers_projets as $projet): ?>
                            <div class="project-item">
                                <div class="project-info">
                                    <h4><?php echo htmlspecialchars($projet['titre']); ?></h4>
                                    <span class="badge badge-<?php echo $projet['statut']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $projet['statut'])); ?>
                                    </span>
                                    <p class="project-category">
                                        <i class="fas fa-folder"></i> <?php echo $projet['categorie_nom']; ?>
                                    </p>
                                </div>
                                <div class="project-actions">
                                    <a href="projet-edit.php?id=<?php echo $projet['id']; ?>" class="btn-icon" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../projet.php?slug=<?php echo $projet['slug']; ?>" class="btn-icon" title="Voir" target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>Aucun projet</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Derniers articles -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-file-alt"></i> Derniers Articles</h2>
                    <a href="articles.php" class="btn-small">Voir tout</a>
                </div>
                <div class="card-body">
                    <?php if (count($derniers_articles) > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Statut</th>
                                    <th>Vues</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($derniers_articles as $article): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($article['titre']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $article['statut']; ?>">
                                            <?php echo ucfirst($article['statut']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $article['vues']; ?></td>
                                    <td><?php echo format_date($article['created_at']); ?></td>
                                    <td>
                                        <a href="article-edit.php?id=<?php echo $article['id']; ?>" class="btn-icon" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../article.php?slug=<?php echo $article['slug']; ?>" class="btn-icon" title="Voir" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <p>Aucun article</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/admin.js"></script>
</body>
</html>
