<?php
// Fonction pour nettoyer les entrées utilisateur
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fonction pour afficher les messages d'erreur/succès
function display_message($type, $message) {
    $class = ($type == 'error') ? 'alert-danger' : 'alert-success';
    return "<div class='alert $class alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
}

// Fonction pour récupérer tous les produits
function get_products($conn, $categorie = null) {
    $products = array();
    $sql = "SELECT * FROM produits";
    
    if ($categorie) {
        $sql .= " WHERE categorie = '" . mysqli_real_escape_string($conn, $categorie) . "'";
    }
    
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Fonction pour récupérer un produit par son ID
function get_product_by_id($conn, $id) {
    $sql = "SELECT * FROM produits WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}
?>
