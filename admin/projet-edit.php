<?php
require_once '../config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    redirect('projets.php');
}

// Récupérer le projet
$stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->execute([$id]);
$projet = $stmt->fetch();

if (!$projet) {
    set_flash_message("Projet introuvable", "error");
    redirect('projets.php');
}

// Récupérer les catégories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $stmt->fetchAll();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = clean_input($_POST['titre']);
    $description_courte = clean_input($_POST['description_courte']);
    $description_complete = $_POST['description_complete'];
    $categorie_id = (int)$_POST['categorie_id'];
    $technologies = clean_input($_POST['technologies']);
    $date_realisation = !empty($_POST['date_realisation']) ? $_POST['date_realisation'] : NULL;
    $lien_demo = clean_input($_POST['lien_demo']);
    $lien_github = clean_input($_POST['lien_github']);
    $statut = $_POST['statut'];
    $afficher = isset($_POST['afficher']) ? 1 : 0;
    $slug = generate_slug($titre);
    
    $errors = [];
    
    // Validation
    if (strlen($titre) < 3) {
        $errors[] = "Le titre doit contenir au moins 3 caractères.";
    }
    
    // Gestion de l'upload d'image
    $image_name = $projet['image_principale']; // Garder l'ancienne image par défaut
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $errors[] = "Format d'image non autorisé.";
        } else {
            $clean_name = preg_replace('/[^a-z0-9_-]/i', '_', pathinfo($filename, PATHINFO_FILENAME));
            $image_name = $clean_name . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/projets/' . $image_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Supprimer l'ancienne image
                if ($projet['image_principale'] && file_exists('../uploads/projets/' . $projet['image_principale'])) {
                    unlink('../uploads/projets/' . $projet['image_principale']);
                }
            } else {
                $errors[] = "Erreur lors de l'upload de l'image.";
                $image_name = $projet['image_principale'];
            }
        }
    }
    
    // Si pas d'erreurs, mettre à jour
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE projets SET 
                titre = ?, slug = ?, description_courte = ?, description_complete = ?, 
                categorie_id = ?, technologies = ?, image_principale = ?, date_realisation = ?, 
                lien_demo = ?, lien_github = ?, statut = ?, afficher = ?
                WHERE id = ?");
            
            $stmt->execute([
                $titre, $slug, $description_courte, $description_complete, $categorie_id,
                $technologies, $image_name, $date_realisation, $lien_demo, $lien_github,
                $statut, $afficher, $id
            ]);
            
            set_flash_message("Projet modifié avec succès !", "success");
            redirect('projets.php');
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la modification : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le projet - Administration</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-container { background: var(--white); border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .form-full { grid-column: 1 / -1; }
        .checkbox-group { display: flex; align-items: center; gap: 0.5rem; }
        .checkbox-group input[type="checkbox"] { width: 20px; height: 20px; cursor: pointer; }
        .form-actions { display: flex; gap: 1rem; margin-top: 2rem; }
        .current-image { max-width: 300px; border-radius: 8px; margin-top: 1rem; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="dashboard-container">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <?php foreach ($errors as $error): ?>
                    <div><?php echo $error; ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="page-header" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                <a href="projets.php" class="btn-icon" style="background: var(--gray);">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="page-title" style="margin: 0;">Modifier le Projet</h1>
            </div>

            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label for="titre">Titre du projet *</label>
                            <input type="text" id="titre" name="titre" class="form-control" required
                                   value="<?php echo htmlspecialchars($projet['titre']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="categorie_id">Catégorie *</label>
                            <select id="categorie_id" name="categorie_id" class="form-control" required>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $projet['categorie_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nom']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="statut">Statut</label>
                            <select id="statut" name="statut" class="form-control">
                                <option value="termine" <?php echo $projet['statut'] === 'termine' ? 'selected' : ''; ?>>Terminé</option>
                                <option value="en_cours" <?php echo $projet['statut'] === 'en_cours' ? 'selected' : ''; ?>>En cours</option>
                                <option value="archive" <?php echo $projet['statut'] === 'archive' ? 'selected' : ''; ?>>Archivé</option>
                            </select>
                        </div>

                        <div class="form-group form-full">
                            <label for="description_courte">Description courte *</label>
                            <textarea id="description_courte" name="description_courte" class="form-control" 
                                      rows="3" required><?php echo htmlspecialchars($projet['description_courte']); ?></textarea>
                        </div>

                        <div class="form-group form-full">
                            <label for="description_complete">Description complète *</label>
                            <textarea id="description_complete" name="description_complete" class="form-control" 
                                      rows="8" required><?php echo htmlspecialchars($projet['description_complete']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="technologies">Technologies</label>
                            <input type="text" id="technologies" name="technologies" class="form-control"
                                   value="<?php echo htmlspecialchars($projet['technologies']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="date_realisation">Date de réalisation</label>
                            <input type="date" id="date_realisation" name="date_realisation" class="form-control"
                                   value="<?php echo $projet['date_realisation']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="lien_demo">Lien de démonstration</label>
                            <input type="url" id="lien_demo" name="lien_demo" class="form-control"
                                   value="<?php echo htmlspecialchars($projet['lien_demo']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="lien_github">Lien GitHub</label>
                            <input type="url" id="lien_github" name="lien_github" class="form-control"
                                   value="<?php echo htmlspecialchars($projet['lien_github']); ?>">
                        </div>

                        <div class="form-group form-full">
                            <label>Image actuelle</label>
                            <?php if ($projet['image_principale']): ?>
                            <img src="<?php echo UPLOAD_URL . 'projets/' . $projet['image_principale']; ?>" 
                                 alt="Image actuelle" class="current-image">
                            <?php endif; ?>
                        </div>

                        <div class="form-group form-full">
                            <label for="image">Nouvelle image (laisser vide pour garder l'actuelle)</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="form-group form-full">
                            <div class="checkbox-group">
                                <input type="checkbox" id="afficher" name="afficher" value="1" 
                                    <?php echo $projet['afficher'] ? 'checked' : ''; ?>>
                                <label for="afficher" style="margin: 0;">Afficher ce projet sur le site</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="projets.php" class="btn" style="background: var(--gray); color: var(--white);">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/admin.js"></script>
</body>
</html>
