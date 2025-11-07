<?php
require_once 'config.php';

echo "<h1>🔍 Test de configuration des URLs</h1>";
echo "<hr>";
echo "<h2>URLs détectées :</h2>";
echo "<p><strong>SITE_URL :</strong> " . SITE_URL . "</p>";
echo "<p><strong>UPLOAD_URL :</strong> " . UPLOAD_URL . "</p>";
echo "<p><strong>UPLOAD_DIR :</strong> " . UPLOAD_DIR . "</p>";

echo "<hr>";
echo "<h2>Test d'accès à une image :</h2>";

// Lister les images dans uploads/projets
$images = glob(UPLOAD_DIR . 'projets/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
if (count($images) > 0) {
    echo "<p>✅ " . count($images) . " image(s) trouvée(s) :</p>";
    foreach ($images as $image) {
        $filename = basename($image);
        $url = UPLOAD_URL . 'projets/' . $filename;
        echo "<div style='margin:20px 0; padding:20px; background:#f0f0f0; border-radius:8px;'>";
        echo "<p><strong>Fichier :</strong> $filename</p>";
        echo "<p><strong>URL :</strong> <a href='$url' target='_blank'>$url</a></p>";
        echo "<img src='$url' style='max-width:300px; border:2px solid #ccc; border-radius:8px;'>";
        echo "</div>";
    }
} else {
    echo "<p>❌ Aucune image trouvée dans uploads/projets/</p>";
}

echo "<hr>";
echo "<p>✅ Si les images s'affichent, la configuration est correcte !</p>";
?>
