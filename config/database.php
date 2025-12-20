<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tech_store');

// Connexion à la base de données
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Vérifier la connexion
        if ($conn->connect_error) {
            die("Erreur de connexion : " . $conn->connect_error);
        }
        
        // Définir le charset UTF-8
        $conn->set_charset("utf8mb4");
        
        return $conn;
    } catch (Exception $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}

// Fonction pour générer un numéro de commande unique
function generateOrderNumber($conn) {
    $query = "SELECT MAX(CAST(SUBSTRING(numero_commande, 4) AS UNSIGNED)) as max_num FROM commandes";
    $result = $conn->query($query);
    
    if ($result && $row = $result->fetch_assoc()) {
        $next_num = ($row['max_num'] ?? 0) + 1;
    } else {
        $next_num = 1;
    }
    
    return 'CMD' . str_pad($next_num, 6, '0', STR_PAD_LEFT);
}
?>
