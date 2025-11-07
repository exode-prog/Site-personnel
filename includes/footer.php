<?php
// Récupérer le profil
$stmt = $pdo->query("SELECT * FROM profil LIMIT 1");
$profil = $stmt->fetch();
?>
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?></h3>
                <p><?php echo truncate_text($profil['bio'] ?? 'Expert en Administration Réseau, Cybersécurité & Développement', 150); ?></p>
                <div class="social-links" style="justify-content: flex-start;">
                    <?php if (!empty($profil['github'])): ?>
                    <a href="<?php echo $profil['github']; ?>" target="_blank"><i class="fab fa-github"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($profil['linkedin'])): ?>
                    <a href="<?php echo $profil['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($profil['twitter'])): ?>
                    <a href="<?php echo $profil['twitter']; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                </div>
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
                <?php if (!empty($profil['telephone'])): ?>
                <p><i class="fas fa-phone"></i> <?php echo $profil['telephone']; ?></p>
                <?php endif; ?>
                <?php if (!empty($profil['adresse'])): ?>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $profil['adresse']; ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $profil['nom_complet'] ?? 'Mon Portfolio'; ?>. Tous droits réservés.</p>
        </div>
    </div>
</footer>
