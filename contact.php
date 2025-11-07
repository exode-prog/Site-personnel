<?php
require_once 'config.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean_input($_POST['nom']);
    $email = clean_input($_POST['email']);
    $sujet = clean_input($_POST['sujet']);
    $message = clean_input($_POST['message']);
    $errors = [];

    // Validation
    if (strlen($nom) < 2) {
        $errors[] = "Le nom doit contenir au moins 2 caractères.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    if (strlen($sujet) < 5) {
        $errors[] = "Le sujet doit contenir au moins 5 caractères.";
    }
    if (strlen($message) < 10) {
        $errors[] = "Le message doit contenir au moins 10 caractères.";
    }


// Si pas d'erreurs, enregistrer dans la base de données
if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (nom, email, sujet, message, ip_address) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $sujet, $message, $_SERVER['REMOTE_ADDR']]);
        
        // Envoyer un email de notification
        $to = "exode4141@gmail.com";
        $email_subject = "Nouveau message de contact : " . $sujet;
        $email_body = "Vous avez reçu un nouveau message depuis votre site.\n\n";
        $email_body .= "Nom: $nom\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Sujet: $sujet\n\n";
        $email_body .= "Message:\n$message\n";
        
        $headers = "From: noreply@sitepersonnel.com\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        mail($to, $email_subject, $email_body, $headers);
        
        set_flash_message("Votre message a été envoyé avec succès ! Je vous répondrai dans les plus brefs délais.", "success");
        redirect('contact.php');
    } catch (PDOException $e) {
        $errors[] = "Une erreur s'est produite lors de l'envoi du message.";
    }
}



}

// Récupérer les informations de profil
$stmt = $pdo->query("SELECT * FROM profil LIMIT 1");
$profil = $stmt->fetch();

// Afficher le message flash
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .contact-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--white);
            padding: 80px 0 60px;
            text-align: center;
        }
        .contact-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            padding: 4rem 0;
        }
        .contact-info {
            background: var(--light-gray);
            padding: 2rem;
            border-radius: 12px;
        }
        .contact-info h2 {
            color: var(--primary-color);
            margin-bottom: 2rem;
        }
        .info-item {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .info-content h3 {
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        .info-content p {
            color: var(--gray);
        }
        .contact-form {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-weight: 600;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        .flash-message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            transition: var(--transition);
        }
        .flash-message.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #059669;
        }
        .flash-message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #dc2626;
        }
        .error-list {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #dc2626;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .error-list ul {
            list-style: disc;
            margin-left: 1.5rem;
        }
        @media (max-width: 768px) {
            .contact-content {
                grid-template-columns: 1fr;
            }
            .contact-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/nav.php'; ?>

    <!-- Header -->
    <div class="contact-header">
        <div class="container">
            <h1>Me Contacter</h1>
            <p>N'hésitez pas à me contacter pour toute question ou collaboration</p>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <?php if ($flash): ?>
            <div class="flash-message <?php echo $flash['type']; ?>">
                <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="error-list">
                <strong><i class="fas fa-exclamation-triangle"></i> Erreurs :</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="contact-content">
                <!-- Informations de contact -->
                <div class="contact-info">
                    <h2>Informations de Contact</h2>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email</h3>
                            <p><?php echo $profil['email'] ?? 'contact@monsite.com'; ?></p>
                        </div>
                    </div>

                    <?php if (!empty($profil['telephone'])): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h3>Téléphone</h3>
                            <p><?php echo $profil['telephone']; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($profil['adresse'])): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Localisation</h3>
                            <p><?php echo $profil['adresse']; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Réseaux Sociaux</h3>
                            <div class="social-links" style="justify-content: start; gap: 0.5rem;">
                                <?php if ($profil['github']): ?>
                                <a href="<?php echo $profil['github']; ?>" target="_blank" style="width: 40px; height: 40px; font-size: 1.2rem;">
                                    <i class="fab fa-github"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($profil['linkedin']): ?>
                                <a href="<?php echo $profil['linkedin']; ?>" target="_blank" style="width: 40px; height: 40px; font-size: 1.2rem;">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($profil['twitter']): ?>
                                <a href="<?php echo $profil['twitter']; ?>" target="_blank" style="width: 40px; height: 40px; font-size: 1.2rem;">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de contact -->
                <div class="contact-form">
                    <h2>Envoyez-moi un Message</h2>
                    <form method="POST" id="contact-form">
                        <div class="form-group">
                            <label for="nom">Nom complet *</label>
                            <input type="text" id="nom" name="nom" required 
                                   value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="sujet">Sujet *</label>
                            <input type="text" id="sujet" name="sujet" required 
                                   value="<?php echo isset($_POST['sujet']) ? htmlspecialchars($_POST['sujet']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required maxlength="1000"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
