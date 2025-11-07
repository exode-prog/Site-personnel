<?php
$current_page = basename($_SERVER['PHP_SELF']);

// Récupérer le profil pour le nom
$stmt = $pdo->query("SELECT nom_complet FROM profil LIMIT 1");
$profil = $stmt->fetch();
?>
<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <h2><?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?></h2>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Accueil</a></li>
            <li><a href="a-propos.php" class="<?php echo $current_page === 'a-propos.php' ? 'active' : ''; ?>">À propos</a></li>
            <li><a href="portfolio.php" class="<?php echo $current_page === 'portfolio.php' ? 'active' : ''; ?>">Portfolio</a></li>
            <li><a href="blog.php" class="<?php echo $current_page === 'blog.php' ? 'active' : ''; ?>">Blog</a></li>
            <li><a href="contact.php" class="<?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
            <li><a href="admin/" class="btn-admin"><i class="fas fa-lock"></i> Admin</a></li>
        </ul>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
