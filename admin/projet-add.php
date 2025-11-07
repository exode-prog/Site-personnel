<?php
require_once '../config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Récupérer les catégories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $stmt->fetchAll();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = clean_input($_POST['titre']);
    $description_courte = clean_input($_POST['description_courte']);
    $description_complete = $_POST['description_complete']; // Garder le HTML
    $categorie_id = (int)$_POST['categorie_id'];
    $technologies = clean_input($_POST['technologies']);
    //$date_realisation = $_POST['date_realisation'];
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
    if (strlen($description_courte) < 10) {
        $errors[] = "La description courte doit contenir au moins 10 caractères.";
    }
    if (strlen($description_complete) < 20) {
        $errors[] = "La description complète doit contenir au moins 20 caractères.";
    }
    if ($categorie_id === 0) {
        $errors[] = "Veuillez sélectionner une catégorie.";
    }
    
    // Gestion de l'upload d'image
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $errors[] = "Format d'image non autorisé. Utilisez JPG, PNG, GIF ou WebP.";
        } else {
            $image_name = uniqid() . '.' . $ext;
            $upload_path = '../uploads/projets/' . $image_name;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $errors[] = "Erreur lors de l'upload de l'image.";
                $image_name = null;
            }
        }
    }
    
    // Si pas d'erreurs, insérer dans la base de données
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO projets 
                (titre, slug, description_courte, description_complete, categorie_id, 
                 technologies, image_principale, date_realisation, lien_demo, lien_github, 
                 statut, afficher) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $titre, $slug, $description_courte, $description_complete, $categorie_id,
                $technologies, $image_name, $date_realisation, $lien_demo, $lien_github,
                $statut, $afficher
            ]);
            
            set_flash_message("Projet ajouté avec succès !", "success");
            redirect('projets.php');
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'ajout du projet : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un projet - Administration</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-container {
            background: var(--white);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        .form-full {
            grid-column: 1 / -1;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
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
                <h1 class="page-title" style="margin: 0;">Ajouter un Projet</h1>
            </div>

            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label for="titre">Titre du projet *</label>
                            <input type="text" id="titre" name="titre" class="form-control" required
                                   value="<?php echo isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="categorie_id">Catégorie *</label>
                            <select id="categorie_id" name="categorie_id" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo (isset($_POST['categorie_id']) && $_POST['categorie_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nom']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="statut">Statut</label>
                            <select id="statut" name="statut" class="form-control">
                                <option value="termine" <?php echo (isset($_POST['statut']) && $_POST['statut'] === 'termine') ? 'selected' : ''; ?>>Terminé</option>
                                <option value="en_cours" <?php echo (isset($_POST['statut']) && $_POST['statut'] === 'en_cours') ? 'selected' : ''; ?>>En cours</option>
                                <option value="archive" <?php echo (isset($_POST['statut']) && $_POST['statut'] === 'archive') ? 'selected' : ''; ?>>Archivé</option>
                            </select>
                        </div>

                        <div class="form-group form-full">
                            <label for="description_courte">Description courte *</label>
                            <textarea id="description_courte" name="description_courte" class="form-control" 
                                      rows="3" required><?php echo isset($_POST['description_courte']) ? htmlspecialchars($_POST['description_courte']) : ''; ?></textarea>
                        </div>

                        <div class="form-group form-full">
                            <label for="description_complete">Description complète *</label>
                            <textarea id="description_complete" name="description_complete" class="form-control" 
                                      rows="8" required><?php echo isset($_POST['description_complete']) ? htmlspecialchars($_POST['description_complete']) : ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="technologies">Technologies (séparées par des virgules)</label>
                            <input type="text" id="technologies" name="technologies" class="form-control"
                                   placeholder="Ex: PHP, MySQL, JavaScript"
                                   value="<?php echo isset($_POST['technologies']) ? htmlspecialchars($_POST['technologies']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="date_realisation">Date de réalisation</label>
                            <input type="date" id="date_realisation" name="date_realisation" class="form-control"
                                   value="<?php echo isset($_POST['date_realisation']) ? $_POST['date_realisation'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="lien_demo">Lien de démonstration</label>
                            <input type="url" id="lien_demo" name="lien_demo" class="form-control"
                                   placeholder="https://demo.exemple.com"
                                   value="<?php echo isset($_POST['lien_demo']) ? htmlspecialchars($_POST['lien_demo']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="lien_github">Lien GitHub</label>
                            <input type="url" id="lien_github" name="lien_github" class="form-control"
                                   placeholder="https://github.com/username/repo"
                                   value="<?php echo isset($_POST['lien_github']) ? htmlspecialchars($_POST['lien_github']) : ''; ?>">
                        </div>

                        <div class="form-group form-full">
                            <label for="image">Image principale</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                            <small style="color: var(--gray); display: block; margin-top: 0.5rem;">
                                Formats acceptés : JPG, PNG, GIF, WebP. Taille maximale : 5 MB
                            </small>
                        </div>

                        <div class="form-group form-full">
                            <div class="checkbox-group">
                                <input type="checkbox" id="afficher" name="afficher" value="1" 
                                    <?php echo (!isset($_POST['afficher']) || isset($_POST['afficher'])) ? 'checked' : ''; ?>>
                                <label for="afficher" style="margin: 0;">Afficher ce projet sur le site</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer le projet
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
