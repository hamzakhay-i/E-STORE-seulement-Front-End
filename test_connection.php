<?php
// Fichier de test pour vérifier la connexion à la base de données
require_once 'config/database.php';

echo "<h1>Test de Connexion - Tech Store</h1>";

try {
    $conn = getDBConnection();
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie !</p>";
    
    // Tester la requête
    $result = $conn->query("SELECT COUNT(*) as total FROM produits");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>✅ Nombre de produits dans la base : <strong>" . $row['total'] . "</strong></p>";
    }
    
    // Tester les commandes
    $result = $conn->query("SELECT COUNT(*) as total FROM commandes");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>✅ Nombre de commandes dans la base : <strong>" . $row['total'] . "</strong></p>";
    }
    
    $conn->close();
    echo "<p style='color: green;'>✅ Tous les tests sont passés avec succès !</p>";
    echo "<p><a href='index.html'>Retour au site</a> | <a href='admin/orders.php'>Panneau Admin</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur : " . $e->getMessage() . "</p>";
    echo "<p>Vérifiez :</p>";
    echo "<ul>";
    echo "<li>Que MySQL est démarré dans XAMPP</li>";
    echo "<li>Que la base de données 'tech_store' existe</li>";
    echo "<li>Les paramètres dans config/database.php</li>";
    echo "</ul>";
}
?>
