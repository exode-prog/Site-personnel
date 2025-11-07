<?php
require_once 'config.php';

// Récupérer le slug du projet
$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

if (empty($slug)) {
    redirect('portfolio.php');
}

// Récupérer le projet
$stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug 
                       FROM projets p 
                       LEFT JOIN categories c ON p.categorie_id = c.id 
                       WHERE p.slug = ? AND p.afficher = TRUE");
$stmt->execute([$slug]);
$projet = $stmt->fetch();

if (!$projet) {
    redirect('portfolio.php');
}

// Récupérer les images du projet
$stmt = $pdo->prepare("SELECT * FROM projet_images WHERE projet_id = ? ORDER BY ordre ASC");
$stmt->execute([$projet['id']]);
$images = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($projet['titre']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/nav.php'; ?>

    <section style="padding: 60px 0;">
        <div class="container">
            <a href="portfolio.php" style="color: var(--primary-color); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
                <i class="fas fa-arrow-left"></i> Retour au portfolio
            </a>

            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($projet['titre']); ?></h1>
            
            <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
                <span style="padding: 0.5rem 1rem; background: var(--primary-color); color: white; border-radius: 20px;">
                    <?php echo $projet['categorie_nom']; ?>
                </span>
                <span style="padding: 0.5rem 1rem; background: var(--light-gray); border-radius: 20px;">
                    <i class="far fa-calendar"></i> <?php echo format_date($projet['date_realisation'] ?? $projet['created_at']); ?>
                </span>
                <span style="padding: 0.5rem 1rem; background: var(--light-gray); border-radius: 20px;">
                    <?php echo ucfirst(str_replace('_', ' ', $projet['statut'])); ?>
                </span>
            </div>

            <?php if ($projet['image_principale']): ?>
            <img src="<?php echo UPLOAD_URL . 'projets/' . $projet['image_principale']; ?>" 
                 alt="<?php echo htmlspecialchars($projet['titre']); ?>"
                 style="width: 100%; max-height: 500px; object-fit: cover; border-radius: 12px; margin-bottom: 3rem;">
            <?php endif; ?>

            <div style="line-height: 1.8; color: var(--dark-gray);">
                <?php echo nl2br(htmlspecialchars($projet['description_complete'])); ?>
            </div>

            <?php if ($projet['technologies']): ?>
            <div style="margin-top: 3rem;">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Technologies utilisées</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <?php 
                    $techs = explode(',', $projet['technologies']);
                    foreach ($techs as $tech): 
                    ?>
                    <span style="padding: 0.5rem 1rem; background: var(--light-gray); border-radius: 8px;">
                        <?php echo trim($tech); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($projet['lien_demo'] || $projet['lien_github']): ?>
            <div style="display: flex; gap: 1rem; margin-top: 3rem;">
                <?php if ($projet['lien_demo']): ?>
                <a href="<?php echo $projet['lien_demo']; ?>" class="btn btn-primary" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Voir la démo
                </a>
                <?php endif; ?>
                <?php if ($projet['lien_github']): ?>
                <a href="<?php echo $projet['lien_github']; ?>" class="btn btn-secondary" target="_blank">
                    <i class="fab fa-github"></i> Voir sur GitHub
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (count($images) > 0): ?>
            <div style="margin-top: 3rem;">
                <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Galerie</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                    <?php foreach ($images as $image): ?>
                    <img src="<?php echo UPLOAD_URL . 'projets/' . $image['image_url']; ?>" 
                         alt="<?php echo htmlspecialchars($image['legende'] ?? ''); ?>"
                         style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
