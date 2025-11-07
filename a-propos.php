<?php
require_once 'config.php';

// Récupérer le profil
$stmt = $pdo->query("SELECT * FROM profil LIMIT 1");
$profil = $stmt->fetch();

// Récupérer les compétences par catégorie
$stmt = $pdo->query("SELECT * FROM competences ORDER BY categorie, ordre ASC");
$competences = $stmt->fetchAll();

$categories_competences = [];
foreach ($competences as $comp) {
    $categories_competences[$comp['categorie']][] = $comp;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/nav.php'; ?>

    <section class="hero" style="padding: 60px 0;">
        <div class="container">
            <h1 class="hero-title">À Propos de Moi</h1>
            <p class="hero-subtitle"><?php echo $profil['titre'] ?? ''; ?></p>
        </div>
    </section>

    <section style="padding: 60px 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem; align-items: start;">
                <div>
                    <?php if ($profil['photo']): ?>
                    <img src="<?php echo UPLOAD_URL . 'profil/' . $profil['photo']; ?>" 
                         alt="<?php echo $profil['nom_complet']; ?>"
                         style="width: 100%; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <?php endif; ?>
                </div>
                <div>
                    <h2 style="color: var(--primary-color); margin-bottom: 1rem;">Qui suis-je ?</h2>
                    <p style="line-height: 1.8; color: var(--dark-gray); margin-bottom: 2rem;">
                        <?php echo nl2br($profil['bio'] ?? ''); ?>
                    </p>
                    
                    <?php if ($profil['cv_fichier']): ?>
                    <a href="<?php echo UPLOAD_URL . 'profil/' . $profil['cv_fichier']; ?>" 
                       class="btn btn-primary" download>
                        <i class="fas fa-download"></i> Télécharger mon CV
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="skills" style="background: var(--light-gray);">
        <div class="container">
            <h2 class="section-title">Mes Compétences</h2>
            <div class="skills-grid">
                <?php foreach ($categories_competences as $cat => $comps): ?>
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

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
