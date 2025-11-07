<?php
require_once 'config.php';

$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

if (empty($slug)) {
    redirect('blog.php');
}

// Récupérer l'article
$stmt = $pdo->prepare("SELECT a.*, ac.nom as categorie_nom 
                       FROM articles a 
                       LEFT JOIN article_categories ac ON a.categorie_id = ac.id 
                       WHERE a.slug = ? AND a.statut = 'publie'");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    redirect('blog.php');
}

// Incrémenter les vues
$stmt = $pdo->prepare("UPDATE articles SET vues = vues + 1 WHERE id = ?");
$stmt->execute([$article['id']]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['titre']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/nav.php'; ?>

    <section style="padding: 60px 0;">
        <div class="container" style="max-width: 800px;">
            <a href="blog.php" style="color: var(--primary-color); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
                <i class="fas fa-arrow-left"></i> Retour au blog
            </a>

            <?php if ($article['image_couverture']): ?>
            <img src="<?php echo UPLOAD_URL . 'articles/' . $article['image_couverture']; ?>" 
                 alt="<?php echo htmlspecialchars($article['titre']); ?>"
                 style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 2rem;">
            <?php endif; ?>

            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($article['titre']); ?></h1>
            
            <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem; color: var(--gray); flex-wrap: wrap;">
                <?php if ($article['categorie_nom']): ?>
                <span><i class="fas fa-folder"></i> <?php echo $article['categorie_nom']; ?></span>
                <?php endif; ?>
                <span><i class="far fa-calendar"></i> <?php echo format_date($article['publie_le']); ?></span>
                <span><i class="far fa-eye"></i> <?php echo $article['vues'] + 1; ?> vues</span>
            </div>

            <div style="line-height: 1.8; color: var(--dark-gray);">
                <?php echo nl2br(htmlspecialchars($article['contenu'])); ?>
            </div>

            <?php if ($article['tags']): ?>
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                <strong>Tags : </strong>
                <?php 
                $tags = explode(',', $article['tags']);
                foreach ($tags as $tag): 
                ?>
                <span style="padding: 0.3rem 0.8rem; background: var(--light-gray); border-radius: 15px; margin-right: 0.5rem;">
                    <?php echo trim($tag); ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
