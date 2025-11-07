<?php
require_once 'config.php';

// Pagination
$per_page = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Filtrage par catégorie
$categorie_filter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

// Recherche
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Construire la requête
$where_conditions = ["statut = 'publie'"];
$params = [];

if ($categorie_filter > 0) {
    $where_conditions[] = "categorie_id = ?";
    $params[] = $categorie_filter;
}

if (!empty($search)) {
    $where_conditions[] = "(titre LIKE ? OR contenu LIKE ? OR tags LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = implode(' AND ', $where_conditions);

// Compter le total d'articles
$count_query = "SELECT COUNT(*) as total FROM articles WHERE {$where_clause}";
$stmt = $pdo->prepare($count_query);
$stmt->execute($params);
$total_articles = $stmt->fetch()['total'];
$total_pages = ceil($total_articles / $per_page);

// Récupérer les articles
$query = "SELECT a.*, ac.nom as categorie_nom 
          FROM articles a 
          LEFT JOIN article_categories ac ON a.categorie_id = ac.id 
          WHERE {$where_clause} 
          ORDER BY a.publie_le DESC 
          LIMIT {$per_page} OFFSET {$offset}";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Récupérer les catégories d'articles
$stmt = $pdo->query("SELECT * FROM article_categories ORDER BY nom ASC");
$categories = $stmt->fetchAll();

// Récupérer les articles populaires
$stmt = $pdo->query("SELECT * FROM articles WHERE statut = 'publie' ORDER BY vues DESC LIMIT 5");
$articles_populaires = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .blog-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--white);
            padding: 80px 0 60px;
            text-align: center;
        }
        .blog-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .blog-search {
            max-width: 600px;
            margin: 2rem auto 0;
            position: relative;
        }
        .blog-search input {
            width: 100%;
            padding: 1rem 4rem 1rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
        }
        .blog-search button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
        }
        .blog-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 3rem;
            padding: 4rem 0;
        }
        .blog-sidebar {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        .sidebar-section {
            margin-bottom: 2rem;
        }
        .sidebar-section:last-child {
            margin-bottom: 0;
        }
        .sidebar-section h3 {
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        .category-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: var(--light-gray);
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark-gray);
            transition: all 0.3s ease;
        }
        .category-item:hover,
        .category-item.active {
            background: var(--primary-color);
            color: var(--white);
        }
        .popular-article {
            display: flex;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        .popular-article:last-child {
            border-bottom: none;
        }
        .popular-article img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .popular-content h4 {
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }
        .popular-content p {
            font-size: 0.85rem;
            color: var(--gray);
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }
        .pagination a,
        .pagination span {
            padding: 0.75rem 1rem;
            background: var(--white);
            border: 2px solid var(--border-color);
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark-gray);
            transition: all 0.3s ease;
        }
        .pagination a:hover,
        .pagination span.active {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }
        @media (max-width: 968px) {
            .blog-content {
                grid-template-columns: 1fr;
            }
            .blog-sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/nav.php'; ?>

    <div class="blog-header">
        <div class="container">
            <h1>Blog & Publications</h1>
            <p>Tutoriels, démonstrations et articles techniques</p>
            <div class="blog-search">
                <form method="GET" action="blog.php">
                    <input type="text" name="search" placeholder="Rechercher un article..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>

    <section>
        <div class="container">
            <div class="blog-content">
                <div class="blog-main">
                    <?php if (count($articles) > 0): ?>
                    <div class="articles-grid">
                        <?php foreach ($articles as $article): ?>
                        <div class="article-card">
                            <?php if ($article['image_couverture']): ?>
                            <img src="<?php echo UPLOAD_URL . 'articles/' . $article['image_couverture']; ?>" 
                                 alt="<?php echo htmlspecialchars($article['titre']); ?>">
                            <?php endif; ?>
                            <div class="article-content">
                                <div class="article-meta">
                                    <?php if ($article['categorie_nom']): ?>
                                    <span><i class="fas fa-folder"></i> <?php echo $article['categorie_nom']; ?></span>
                                    <?php endif; ?>
                                    <span><i class="far fa-calendar"></i> <?php echo format_date($article['publie_le']); ?></span>
                                    <span><i class="far fa-eye"></i> <?php echo $article['vues']; ?> vues</span>
                                </div>
                                <h3><?php echo htmlspecialchars($article['titre']); ?></h3>
                                <p><?php echo truncate_text($article['extrait'] ?? strip_tags($article['contenu']), 120); ?></p>
                                <a href="article.php?slug=<?php echo $article['slug']; ?>" class="btn-link">
                                    Lire l'article <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $categorie_filter > 0 ? '&cat=' . $categorie_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                        <a href="?page=<?php echo $i; ?><?php echo $categorie_filter > 0 ? '&cat=' . $categorie_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                        <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $categorie_filter > 0 ? '&cat=' . $categorie_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h3>Aucun article trouvé</h3>
                        <p>Il n'y a pas encore d'article publié<?php echo !empty($search) ? ' correspondant à votre recherche' : ''; ?>.</p>
                    </div>
                    <?php endif; ?>
                </div>

                <aside class="blog-sidebar">
                    <div class="sidebar-section">
                        <h3><i class="fas fa-folder"></i> Catégories</h3>
                        <div class="category-list">
                            <a href="blog.php" class="category-item <?php echo $categorie_filter == 0 ? 'active' : ''; ?>">
                                <span>Toutes</span>
                                <span><?php echo $total_articles; ?></span>
                            </a>
                            <?php foreach ($categories as $cat): ?>
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM articles WHERE categorie_id = ? AND statut = 'publie'");
                            $stmt->execute([$cat['id']]);
                            $count = $stmt->fetch()['count'];
                            ?>
                            <a href="blog.php?cat=<?php echo $cat['id']; ?>" 
                               class="category-item <?php echo $categorie_filter == $cat['id'] ? 'active' : ''; ?>">
                                <span><?php echo htmlspecialchars($cat['nom']); ?></span>
                                <span><?php echo $count; ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="sidebar-section">
                        <h3><i class="fas fa-fire"></i> Articles populaires</h3>
                        <?php foreach ($articles_populaires as $pop): ?>
                        <a href="article.php?slug=<?php echo $pop['slug']; ?>" class="popular-article" style="text-decoration: none; color: inherit;">
                            <?php if ($pop['image_couverture']): ?>
                            <img src="<?php echo UPLOAD_URL . 'articles/' . $pop['image_couverture']; ?>" 
                                 alt="<?php echo htmlspecialchars($pop['titre']); ?>">
                            <?php endif; ?>
                            <div class="popular-content">
                                <h4><?php echo htmlspecialchars($pop['titre']); ?></h4>
                                <p><i class="far fa-eye"></i> <?php echo $pop['vues']; ?> vues</p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
