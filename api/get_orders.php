<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

try {
    $conn = getDBConnection();
    
    // Récupérer le paramètre de statut (optionnel)
    $status = isset($_GET['status']) ? $_GET['status'] : '';
    
    // Construire la requête
    $query = "SELECT * FROM commandes";
    if (!empty($status)) {
        $status = $conn->real_escape_string($status);
        $query .= " WHERE statut = '$status'";
    }
    $query .= " ORDER BY created_at DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Erreur de requête : " . $conn->error);
    }
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'count' => count($orders),
        'orders' => $orders
    ]);
    
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur : ' . $e->getMessage()
    ]);
}
?>
