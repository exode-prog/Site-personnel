<?php
require_once '../config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Gérer la suppression
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Récupérer l'image avant suppression
    $stmt = $pdo->prepare("SELECT image_principale FROM projets WHERE id = ?");
    $stmt->execute([$id]);
    $projet = $stmt->fetch();
    
    // Supprimer le projet
    $stmt = $pdo->prepare("DELETE FROM projets WHERE id = ?");
    if ($stmt->execute([$id])) {
        // Supprimer l'image si elle existe
        if ($projet && $projet['image_principale']) {
            $image_path = '../uploads/projets/' . $projet['image_principale'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        set_flash_message("Projet supprimé avec succès", "success");
    } else {
        set_flash_message("Erreur lors de la suppression", "error");
    }
    redirect('projets.php');
}

// Récupérer tous les projets
$stmt = $pdo->query("SELECT p.*, c.nom as categorie_nom 
                     FROM projets p 
                     LEFT JOIN categories c ON p.categorie_id = c.id 
                     ORDER BY p.ordre ASC, p.created_at DESC");
$projets = $stmt->fetchAll();

$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets - Administration</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="dashboard-container">
            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 class="page-title">Gestion des Projets</h1>
                <a href="projet-add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter un projet
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-body">
                    <?php if (count($projets) > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Titre</th>
                                    <th>Catégorie</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Visible</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projets as $projet): ?>
                                <tr>
                                    <td>
                                        <?php if ($projet['image_principale']): ?>
                                        <img src="<?php echo UPLOAD_URL . 'projets/' . $projet['image_principale']; ?>" 
                                             alt="<?php echo htmlspecialchars($projet['titre']); ?>"
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                        <div style="width: 60px; height: 60px; background: var(--light); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-image" style="color: var(--gray);"></i>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($projet['titre']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($projet['categorie_nom']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $projet['statut']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $projet['statut'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo format_date($projet['created_at']); ?></td>
                                    <td>
                                        <?php if ($projet['afficher']): ?>
                                        <span style="color: var(--success);"><i class="fas fa-check-circle"></i> Oui</span>
                                        <?php else: ?>
                                        <span style="color: var(--danger);"><i class="fas fa-times-circle"></i> Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="projet-edit.php?id=<?php echo $projet['id']; ?>" 
                                               class="btn-icon" 
                                               title="Modifier"
                                               style="background: var(--warning);">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../projet.php?slug=<?php echo $projet['slug']; ?>" 
                                               class="btn-icon" 
                                               title="Voir"
                                               target="_blank"
                                               style="background: var(--info);">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="projets.php?delete=<?php echo $projet['id']; ?>" 
                                               class="btn-icon" 
                                               title="Supprimer"
                                               style="background: var(--danger);"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-briefcase"></i>
                        <h3>Aucun projet</h3>
                        <p>Commencez par ajouter votre premier projet</p>
                        <a href="projet-add.php" class="btn btn-primary" style="margin-top: 1rem;">
                            <i class="fas fa-plus"></i> Ajouter un projet
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/admin.js"></script>
</body>
</html>
