<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

// Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);

// Si pas de JSON, essayer POST classique
if (!$data) {
    $data = $_POST;
}

// Validation des données
$required_fields = ['product_id', 'product_name', 'price', 'quantity', 'name', 'phone', 'email', 'city', 'address'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty($data[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => 'Champs manquants : ' . implode(', ', $missing_fields)
    ]);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Calculer le prix total
    $price = floatval($data['price']);
    $quantity = intval($data['quantity']);
    $total_price = $price * $quantity;
    
    // Générer le numéro de commande
    $order_number = generateOrderNumber($conn);
    
    // Préparer la requête d'insertion
    $stmt = $conn->prepare("
        INSERT INTO commandes (
            numero_commande, produit_id, nom_produit, prix_unitaire, 
            quantite, prix_total, nom_client, telephone, email, 
            ville, adresse, notes, statut
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')
    ");
    
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $conn->error);
    }
    
    // Nettoyer les données
    $product_id = $conn->real_escape_string($data['product_id']);
    $product_name = $conn->real_escape_string($data['product_name']);
    $client_name = $conn->real_escape_string($data['name']);
    $phone = $conn->real_escape_string($data['phone']);
    $email = $conn->real_escape_string($data['email']);
    $city = $conn->real_escape_string($data['city']);
    $address = $conn->real_escape_string($data['address']);
    $notes = isset($data['notes']) ? $conn->real_escape_string($data['notes']) : '';
    
    // Lier les paramètres
    $stmt->bind_param(
        "sssdiissssss",
        $order_number,
        $product_id,
        $product_name,
        $price,
        $quantity,
        $total_price,
        $client_name,
        $phone,
        $email,
        $city,
        $address,
        $notes
    );
    
    // Exécuter la requête
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        
        echo json_encode([
            'success' => true,
            'message' => 'Commande enregistrée avec succès',
            'order_number' => $order_number,
            'order_id' => $order_id
        ]);
    } else {
        throw new Exception("Erreur lors de l'enregistrement : " . $stmt->error);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur : ' . $e->getMessage()
    ]);
}
?>
