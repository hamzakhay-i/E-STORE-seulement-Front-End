<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

$response = array('success' => false, 'message' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données du formulaire
    $nom_client = clean_input($_POST['nom_client']);
    $email = clean_input($_POST['email']);
    $telephone = clean_input($_POST['telephone']);
    $adresse = clean_input($_POST['adresse']);
    $ville = clean_input($_POST['ville']);
    $code_postal = clean_input($_POST['code_postal']);
    $panier = json_decode($_POST['panier'], true);

    // Validation des données
    if (empty($nom_client) || empty($email) || empty($adresse) || empty($ville) || empty($code_postal)) {
        $response['message'] = 'Tous les champs obligatoires doivent être remplis.';
        echo json_encode($response);
        exit;
    }

    // Vérification du format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Le format de l\'email est invalide.';
        echo json_encode($response);
        exit;
    }

    // Début de la transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insertion de la commande
        $sql = "INSERT INTO commandes (nom_client, email, telephone, adresse, ville, code_postal) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssssss', $nom_client, $email, $telephone, $adresse, $ville, $code_postal);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Erreur lors de l'enregistrement de la commande.");
        }
        
        $commande_id = mysqli_insert_id($conn);
        
        // Insertion des détails de la commande
        $sql = "INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire) 
                VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        
        foreach ($panier as $item) {
            $produit_id = intval($item['id']);
            $quantite = intval($item['quantity']);
            $prix = floatval($item['price']);
            
            mysqli_stmt_bind_param($stmt, 'iiid', $commande_id, $produit_id, $quantite, $prix);
            
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Erreur lors de l'enregistrement des détails de la commande.");
            }
            
            // Mise à jour du stock (optionnel)
            // $update_stock = mysqli_prepare($conn, "UPDATE produits SET stock = stock - ? WHERE id = ?");
            // mysqli_stmt_bind_param($update_stock, 'ii', $quantite, $produit_id);
            // mysqli_stmt_execute($update_stock);
            // mysqli_stmt_close($update_stock);
        }
        
        // Si tout s'est bien passé, on valide la transaction
        mysqli_commit($conn);
        
        $response['success'] = true;
        $response['message'] = 'Votre commande a été enregistrée avec succès !';
        $response['commande_id'] = $commande_id;
        
    } catch (Exception $e) {
        // En cas d'erreur, on annule la transaction
        mysqli_rollback($conn);
        $response['message'] = 'Une erreur est survenue : ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}
?>
