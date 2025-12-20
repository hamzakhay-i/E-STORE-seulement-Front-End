<?php
// Définir le titre de la page
$page_title = "Accueil";

// Inclure l'en-tête
include 'includes/header.php';

// Inclure les fonctions
require_once 'includes/functions.php';
?>

<!-- Bannière principale -->
<div class="jumbotron bg-light p-5 mb-4 rounded-3">
    <div class="container">
        <h1 class="display-4">Bienvenue sur <?php echo SITE_NAME; ?></h1>
        <p class="lead">Découvrez notre sélection de produits de haute qualité à des prix imbattables.</p>
        <hr class="my-4">
        <p>Livraison gratuite à partir de 50€ d'achat.</p>
        <a class="btn btn-primary btn-lg" href="/Projet%20Front%20end/products/" role="button">Voir nos produits</a>
    </div>
</div>

<!-- Section des catégories -->
<section class="mb-5">
    <h2 class="text-center mb-4">Nos Catégories</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="/Projet%20Front%20end/images/phone1.jpg" class="card-img-top" alt="Téléphones">
                <div class="card-body text-center">
                    <h5 class="card-title">Téléphones</h5>
                    <p class="card-text">Découvrez nos derniers modèles de smartphones.</p>
                    <a href="/Projet%20Front%20end/products/?categorie=telephones" class="btn btn-outline-primary">Voir les téléphones</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="/Projet%20Front%20end/images/pc1.jpg" class="card-img-top" alt="Ordinateurs">
                <div class="card-body text-center">
                    <h5 class="card-title">Ordinateurs</h5>
                    <p class="card-text">Des ordinateurs puissants pour tous vos besoins.</p>
                    <a href="/Projet%20Front%20end/products/?categorie=ordinateurs" class="btn btn-outline-primary">Voir les ordinateurs</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="/Projet%20Front%20end/images/tablet1.jpg" class="card-img-top" alt="Tablettes">
                <div class="card-body text-center">
                    <h5 class="card-title">Tablettes</h5>
                    <p class="card-text">Légères et performantes pour une utilisation nomade.</p>
                    <a href="/Projet%20Front%20end/products/?categorie=tablettes" class="btn btn-outline-primary">Voir les tablettes</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section des produits phares -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Produits Phares</h2>
        <a href="/Projet%20Front%20end/products/" class="btn btn-outline-primary">Voir tous les produits</a>
    </div>
    
    <div class="row">
        <?php
        // Récupérer les produits phares
        $featured_products = [];
        $sql = "SELECT * FROM products WHERE is_featured = 1 LIMIT 4";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while($product = mysqli_fetch_assoc($result)) {
                $featured_products[] = $product;
            }
        } else {
            // Afficher un message si aucun produit phare n'est disponible
            echo '<div class="col-12"><div class="alert alert-info">Aucun produit phare pour le moment.</div></div>';
        }
        
        // Afficher les produits phares
        foreach ($featured_products as $product) {
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 product-card">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text">
                            <?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 mb-0 text-primary"><?php echo number_format($product['price'], 2, ',', ' '); ?> €</span>
                            <a href="/Projet%20Front%20end/product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">Voir le produit</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</section>

<!-- Section avantages -->
<section class="bg-light p-5 mb-5 rounded-3">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="p-3">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h4>Livraison Rapide</h4>
                    <p class="mb-0">Livraison sous 24/48h</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="p-3">
                    <i class="fas fa-undo fa-3x text-primary mb-3"></i>
                    <h4>Retour Facile</h4>
                    <p class="mb-0">30 jours pour changer d'avis</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                    <h4>Paiement Sécurisé</h4>
                    <p class="mb-0">Paiement 100% sécurisé</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
