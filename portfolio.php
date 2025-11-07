<?php
require_once 'config.php';

// Récupérer toutes les catégories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY ordre ASC");
$categories = $stmt->fetchAll();

// Filtrage par catégorie
$categorie_filter = isset($_GET['cat']) ? $_GET['cat'] : 'all';

// Récupérer les projets
if ($categorie_filter === 'all') {
    $stmt = $pdo->query("SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug 
                         FROM projets p 
                         LEFT JOIN categories c ON p.categorie_id = c.id 
                         WHERE p.afficher = TRUE 
                         ORDER BY p.ordre ASC, p.created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug 
                           FROM projets p 
                           LEFT JOIN categories c ON p.categorie_id = c.id 
                           WHERE p.afficher = TRUE AND c.slug = ? 
                           ORDER BY p.ordre ASC, p.created_at DESC");
    $stmt->execute([$categorie_filter]);
}
$projets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .portfolio-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--white);
            padding: 80px 0 60px;
            text-align: center;
        }
        .portfolio-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .filter-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 3rem 0;
        }
        .filter-btn {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--primary-color);
            background: var(--white);
            color: var(--primary-color);
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary-color);
            color: var(--white);
        }
        .project-item {
            transition: all 0.3s ease;
        }
        .project-technologies {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .tech-tag {
            padding: 0.3rem 0.8rem;
            background: var(--light-gray);
            color: var(--dark-gray);
            border-radius: 15px;
            font-size: 0.85rem;
        }
        .project-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        .project-links a {
            padding: 0.5rem 1rem;
            background: var(--primary-color);
            color: var(--white);
            border-radius: 6px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .project-links a:hover {
            background: var(--primary-dark);
        }
        .empty-state {
            text-align: center;
            padding: 4rem 0;
            color: var(--gray);
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--border-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/nav.php'; ?>

    <!-- Header -->
    <div class="portfolio-header">
        <div class="container">
            <h1>Mon Portfolio</h1>
            <p>Découvrez mes projets en administration réseau, cybersécurité et développement</p>
        </div>
    </div>

    <!-- Portfolio Section -->
    <section class="portfolio-section">
        <div class="container">
            <!-- Filtres -->
            <div class="filter-container">
                <a href="portfolio.php?cat=all" class="filter-btn <?php echo $categorie_filter === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-th"></i> Tous les projets
                </a>
                <?php foreach ($categories as $cat): ?>
                <a href="portfolio.php?cat=<?php echo $cat['slug']; ?>" 
                   class="filter-btn <?php echo $categorie_filter === $cat['slug'] ? 'active' : ''; ?>"
                   data-filter="<?php echo $cat['slug']; ?>">
                    <i class="fas fa-<?php echo $cat['icone'] ?? 'folder'; ?>"></i> 
                    <?php echo $cat['nom']; ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Projets -->
            <?php if (count($projets) > 0): ?>
            <div class="projects-grid">
                <?php foreach ($projets as $projet): ?>
                <div class="project-card project-item" data-category="<?php echo $projet['categorie_slug']; ?>">
                    <?php if ($projet['image_principale']): ?>
                    <img src="<?php echo UPLOAD_URL . 'projets/' . $projet['image_principale']; ?>" 
                         alt="<?php echo htmlspecialchars($projet['titre']); ?>">
                    <?php else: ?>
                    <div style="height: 250px; background: var(--light-gray); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image" style="font-size: 3rem; color: var(--gray);"></i>
                    </div>
                    <?php endif; ?>
                    
                    <div class="project-content">
                        <span class="project-category"><?php echo $projet['categorie_nom']; ?></span>
                        <h3><?php echo htmlspecialchars($projet['titre']); ?></h3>
                        <p><?php echo htmlspecialchars($projet['description_courte']); ?></p>
                        
                        <?php if ($projet['technologies']): ?>
                        <div class="project-technologies">
                            <?php 
                            $techs = explode(',', $projet['technologies']);
                            foreach ($techs as $tech): 
                            ?>
                            <span class="tech-tag"><?php echo trim($tech); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="project-links">
                            <a href="projet.php?slug=<?php echo $projet['slug']; ?>">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                            <?php if ($projet['lien_demo']): ?>
                            <a href="<?php echo $projet['lien_demo']; ?>" target="_blank">
                                <i class="fas fa-external-link-alt"></i> Démo
                            </a>
                            <?php endif; ?>
                            <?php if ($projet['lien_github']): ?>
                            <a href="<?php echo $projet['lien_github']; ?>" target="_blank">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>Aucun projet trouvé</h3>
                <p>Il n'y a pas encore de projet dans cette catégorie.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
