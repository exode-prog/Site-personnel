<?php
require_once 'config.php';

echo "<h1>🔍 Test de connexion - Diagnostic</h1>";
echo "<hr>";

// Test 1 : Connexion à la base de données
echo "<h2>✅ Test 1 : Connexion à la base de données</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admin");
    $count = $stmt->fetch()['count'];
    echo "<p style='color:green'>✅ Connexion réussie ! {$count} administrateur(s) trouvé(s)</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur de connexion : " . $e->getMessage() . "</p>";
    exit;
}

echo "<hr>";

// Test 2 : Lister les utilisateurs
echo "<h2>📋 Test 2 : Liste des utilisateurs</h2>";
$stmt = $pdo->query("SELECT id, username, email, nom_complet FROM admin");
$users = $stmt->fetchAll();

echo "<table border='1' cellpadding='10' style='border-collapse:collapse'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Nom</th></tr>";
foreach ($users as $user) {
    echo "<tr>";
    echo "<td>{$user['id']}</td>";
    echo "<td><strong>{$user['username']}</strong></td>";
    echo "<td>{$user['email']}</td>";
    echo "<td>{$user['nom_complet']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";

// Test 3 : Tester les mots de passe
echo "<h2>🔐 Test 3 : Vérification des mots de passe</h2>";

$tests = [
    ['username' => 'admin', 'password' => 'admin123'],
    ['username' => 'exode', 'password' => 'passer'],
    ['username' => 'exode', 'password' => 'admin123'],
];

foreach ($tests as $test) {
    echo "<div style='background:#f0f0f0; padding:15px; margin:10px 0; border-radius:8px'>";
    echo "<h3>Test : {$test['username']} / {$test['password']}</h3>";
    
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$test['username']]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "✅ Utilisateur trouvé<br>";
        echo "📦 Hash en BDD : <code>" . substr($admin['password'], 0, 30) . "...</code><br>";
        
        if (password_verify($test['password'], $admin['password'])) {
            echo "<strong style='color:green; font-size:18px'>✅ MOT DE PASSE CORRECT !</strong><br>";
            echo "👉 Vous pouvez vous connecter avec : <strong>{$test['username']}</strong> / <strong>{$test['password']}</strong>";
        } else {
            echo "<strong style='color:red'>❌ MOT DE PASSE INCORRECT</strong><br>";
            
            // Générer un nouveau hash
            $new_hash = password_hash($test['password'], PASSWORD_DEFAULT);
            echo "<br>🔧 <strong>SOLUTION :</strong> Exécutez cette commande MySQL :<br>";
            echo "<textarea style='width:100%; height:60px; font-family:monospace; padding:10px'>";
            echo "UPDATE admin SET password = '{$new_hash}' WHERE username = '{$test['username']}';";
            echo "</textarea>";
        }
    } else {
        echo "❌ Utilisateur non trouvé";
    }
    echo "</div>";
}

echo "<hr>";
echo "<h2>🎯 Recommandation finale</h2>";
echo "<p>Si aucun mot de passe ne fonctionne, copiez et exécutez les commandes SQL ci-dessus dans votre terminal MySQL.</p>";
echo "<p><strong>⚠️ N'oubliez pas de supprimer ce fichier après le test !</strong></p>";
?>
