<?php
session_start();
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Accès refusé');
}

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit('Méthode non autorisée');
}

// Récupérer et valider les données
$commande_id = isset($_POST['commande_id']) ? (int)$_POST['commande_id'] : 0;
$statut = isset($_POST['statut']) ? trim($_POST['statut']) : '';

// Liste des statuts autorisés
$statuts_autorises = ['en_attente', 'traitement', 'expédiée', 'livrée'];

// Validation
if ($commande_id <= 0 || !in_array($statut, $statuts_autorises)) {
    header('HTTP/1.1 400 Bad Request');
    exit('Données invalides');
}

try {
    // Préparer et exécuter la requête de mise à jour
    $sql = "UPDATE commandes SET statut = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        throw new Exception('Erreur de préparation de la requête : ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, 'si', $statut, $commande_id);
    $result = mysqli_stmt_execute($stmt);
    
    if (!$result) {
        throw new Exception('Erreur lors de la mise à jour du statut : ' . mysqli_error($conn));
    }
    
    // Rediriger vers la page de détail avec un message de succès
    $_SESSION['success_message'] = 'Le statut de la commande a été mis à jour avec succès.';
    header("Location: view_order.php?id=$commande_id");
    exit;
    
} catch (Exception $e) {
    // En cas d'erreur, rediriger avec un message d'erreur
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: view_order.php?id=$commande_id");
    exit;
}
?>
