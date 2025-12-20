<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure la configuration de la base de données
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Projet%20Front%20end/assets/css/style.css">
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/Projet%20Front%20end/"><?php echo SITE_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/Projet%20Front%20end/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Projet%20Front%20end/products/">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Projet%20Front%20end/contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="/Projet%20Front%20end/cart.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-shopping-cart"></i> Panier 
                        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="badge bg-danger"><?php echo count($_SESSION['cart']); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                            <a href="/Projet%20Front%20end/admin/" class="btn btn-outline-light me-2">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                        <?php endif; ?>
                        <a href="/Projet%20Front%20end/account.php" class="btn btn-outline-light me-2">
                            <i class="fas fa-user"></i> Mon Compte
                        </a>
                        <a href="/Projet%20Front%20end/logout.php" class="btn btn-outline-light">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="/Projet%20Front%20end/login.php" class="btn btn-outline-light me-2">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                        <a href="/Projet%20Front%20end/register.php" class="btn btn-light">
                            <i class="fas fa-user-plus"></i> Inscription
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Conteneur principal -->
    <div class="container my-4">
        <?php
        // Afficher les messages de session
        if(isset($_SESSION['message'])) {
            $message_type = $_SESSION['message_type'] ?? 'success';
            echo '<div class="alert alert-' . $message_type . ' alert-dismissible fade show" role="alert">';
            echo $_SESSION['message'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            
            // Supprimer le message après l'avoir affiché
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>
