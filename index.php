<?php
require_once 'config.php';

// Récupérer les informations du profil
$stmt = $pdo->query("SELECT * FROM profil LIMIT 1");
$profil = $stmt->fetch();

// Récupérer les 3 derniers projets
$stmt = $pdo->query("SELECT p.*, c.nom as categorie_nom 
                     FROM projets p 
                     LEFT JOIN categories c ON p.categorie_id = c.id 
                     WHERE p.afficher = TRUE 
                     ORDER BY p.created_at DESC 
                     LIMIT 3");
$derniers_projets = $stmt->fetchAll();

// Récupérer les 3 derniers articles
$stmt = $pdo->query("SELECT * FROM articles 
                     WHERE statut = 'publie' 
                     ORDER BY publie_le DESC 
                     LIMIT 3");
$derniers_articles = $stmt->fetchAll();

// Récupérer les compétences
$stmt = $pdo->query("SELECT * FROM competences ORDER BY ordre ASC");
$competences = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Accueil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2><?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?></h2>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Accueil</a></li>
                <li><a href="a-propos.php">À propos</a></li>
                <li><a href="portfolio.php">Portfolio</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="admin/" class="btn-admin"><i class="fas fa-lock"></i> Admin</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Bonjour, je suis <span class="text-primary"><?php echo $profil['nom_complet'] ?? 'Votre Nom'; ?></span></h1>
                <p class="hero-subtitle"><?php echo $profil['titre'] ?? 'Expert en Administration Réseau & Cybersécurité'; ?></p>
                <p class="hero-description"><?php echo $profil['bio'] ?? 'Passionné d\'informatique, je partage mes projets et mes connaissances.'; ?></p>
                <div class="hero-buttons">
                    <a href="portfolio.php" class="btn btn-primary">Voir mes projets</a>
                    <a href="contact.php" class="btn btn-secondary">Me contacter</a>
                </div>
                <div class="social-links">
                    <?php if ($profil['github']): ?>
                    <a href="<?php echo $profil['github']; ?>" target="_blank"><i class="fab fa-github"></i></a>
                    <?php endif; ?>
                    <?php if ($profil['linkedin']): ?>
                    <a href="<?php echo $profil['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <?php endif; ?>
                    <?php if ($profil['twitter']): ?>
                    <a href="<?php echo $profil['twitter']; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Compétences Section -->
    <section class="skills">
        <div class="container">
            <h2 class="section-title">Mes Compétences</h2>
            <div class="skills-grid">
                <?php 
                $categories_competences = [];
                foreach ($competences as $comp) {
                    $categories_competences[$comp['categorie']][] = $comp;
                }
                foreach ($categories_competences as $cat => $comps): 
                ?>
                <div class="skill-category">
                    <h3><?php echo $cat; ?></h3>
                    <?php foreach ($comps as $comp): ?>
                    <div class="skill-item">
                        <div class="skill-name"><?php echo $comp['nom']; ?></div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: <?php echo $comp['niveau']; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Projets Récents -->
    <section class="recent-projects">
        <div class="container">
            <h2 class="section-title">Projets Récents</h2>
            <div class="projects-grid">
                <?php foreach ($derniers_projets as $projet): ?>
                <div class="project-card">
                    <?php if ($projet['image_principale']): ?>
                    <img src="<?php echo UPLOAD_URL . 'projets/' . $projet['image_principale']; ?>" alt="<?php echo $projet['titre']; ?>">
                    <?php endif; ?>
                    <div class="project-content">
                        <span class="project-category"><?php echo $projet['categorie_nom']; ?></span>
                        <h3><?php echo $projet['titre']; ?></h3>
                        <p><?php echo truncate_text($projet['description_courte'], 100); ?></p>
                        <a href="projet.php?slug=<?php echo $projet['slug']; ?>" class="btn-link">Voir le projet <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="portfolio.php" class="btn btn-primary">Voir tous les projets</a>
            </div>
        </div>
    </section>

    <!-- Articles Récents -->
    <section class="recent-articles">
        <div class="container">
            <h2 class="section-title">Publications Récentes</h2>
            <div class="articles-grid">
                <?php foreach ($derniers_articles as $article): ?>
                <div class="article-card">
                    <?php if ($article['image_couverture']): ?>
                    <img src="<?php echo UPLOAD_URL . 'articles/' . $article['image_couverture']; ?>" alt="<?php echo $article['titre']; ?>">
                    <?php endif; ?>
                    <div class="article-content">
                        <div class="article-meta">
                            <span><i class="far fa-calendar"></i> <?php echo format_date($article['publie_le']); ?></span>
                            <span><i class="far fa-eye"></i> <?php echo $article['vues']; ?> vues</span>
                        </div>
                        <h3><?php echo $article['titre']; ?></h3>
                        <p><?php echo truncate_text($article['extrait'], 120); ?></p>
                        <a href="article.php?slug=<?php echo $article['slug']; ?>" class="btn-link">Lire l'article <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="blog.php" class="btn btn-primary">Voir toutes les publications</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?></h3>
                    <p><?php echo truncate_text($profil['bio'] ?? '', 150); ?></p>
                </div>
                <div class="footer-section">
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="a-propos.php">À propos</a></li>
                        <li><a href="portfolio.php">Portfolio</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p><i class="fas fa-envelope"></i> <?php echo $profil['email'] ?? 'contact@monsite.com'; ?></p>
                    <?php if ($profil['telephone']): ?>
                    <p><i class="fas fa-phone"></i> <?php echo $profil['telephone']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
