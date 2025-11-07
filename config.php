<?php

// Encodage UTF-8
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

// config.php - Configuration de la base de données et du site

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'site_personnel');
define('DB_USER', 'exode'); // Modifier selon votre configuration
define('DB_PASS', 'passer');     // Modifier selon votre configuration
define('DB_CHARSET', 'utf8mb4');

// Configuration du site
define('SITE_NAME', 'Mon Site Personnel');
//define('SITE_URL', 'http://localhost/monsite'); // Modifier selon votre URL
// Détection automatique de l'URL du site
// Détection automatique de l'URL du site
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// Détecter le chemin du dossier racine du site
$script_path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$site_folder = '';

// Si le script est dans un sous-dossier (ex: /sitePersonnel/index.php)
if (strpos($script_path, '/') !== false) {
    $parts = explode('/', trim($script_path, '/'));
    // Prendre le premier élément (le dossier principal)
    if (!empty($parts[0])) {
        $site_folder = '/' . $parts[0];
    }
}

define('SITE_URL', $protocol . '://' . $host . $site_folder);
///////////

define('ADMIN_EMAIL', 'admin@monsite.com');

// Chemins des dossiers
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Connexion à la base de données avec PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Fonction pour nettoyer les entrées utilisateur
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fonction pour générer un slug
function generate_slug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

// Fonction pour vérifier si l'utilisateur est connecté
function is_logged_in() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Fonction pour rediriger
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fonction pour afficher les messages flash
function set_flash_message($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'];
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Fonction pour formater les dates
function format_date($date) {
    $timestamp = strtotime($date);
    $mois = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
        5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
        9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
    ];
    return date('j', $timestamp) . ' ' . $mois[date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

// Fonction pour tronquer un texte
function truncate_text($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

// Créer le dossier uploads s'il n'existe pas
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
    mkdir(UPLOAD_DIR . 'projets/', 0777, true);
    mkdir(UPLOAD_DIR . 'articles/', 0777, true);
    mkdir(UPLOAD_DIR . 'profil/', 0777, true);
}

?>
