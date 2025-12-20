<?php
// Inclure la configuration de la base de données
require_once 'includes/config.php';

// Vérifier si un ID de produit est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: /Projet%20Front%20end/');
    exit();
}

$product_id = (int)$_GET['id'];

// Récupérer les informations du produit depuis la base de données
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Vérifier si le produit existe
if (mysqli_num_rows($result) === 0) {
    $_SESSION['message'] = "Produit introuvable.";
    $_SESSION['message_type'] = 'danger';
    header('Location: /Projet%20Front%20end/');
    exit();
}

$product = mysqli_fetch_assoc($result);

// Définir le titre de la page
$page_title = $product['name'];

// Inclure l'en-tête
include 'includes/header.php';

// Récupérer des produits similaires (même catégorie)
$similar_products = [];
$sql_similar = "SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4";
$stmt_similar = mysqli_prepare($conn, $sql_similar);
mysqli_stmt_bind_param($stmt_similar, 'ii', $product['category_id'], $product_id);
mysqli_stmt_execute($stmt_similar);
$result_similar = mysqli_stmt_get_result($stmt_similar);

if ($result_similar && mysqli_num_rows($result_similar) > 0) {
    while ($row = mysqli_fetch_assoc($result_similar)) {
        $similar_products[] = $row;
    }
}
?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Projet%20Front%20end/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="/Projet%20Front%20end/products/?categorie=<?php echo urlencode(strtolower($product['category_name'])); ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Images du produit -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="product-image-container">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         class="img-fluid rounded" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <?php if (!empty($product['image_url_2'])): ?>
                <div class="row mt-3">
                    <div class="col-3">
                        <img src="<?php echo htmlspecialchars($product['image_url_2']); ?>" 
                             class="img-fluid border rounded" 
                             alt="Vue supplémentaire du produit">
                    </div>
                    <?php if (!empty($product['image_url_3'])): ?>
                    <div class="col-3">
                        <img src="<?php echo htmlspecialchars($product['image_url_3']); ?>" 
                             class="img-fluid border rounded" 
                             alt="Vue supplémentaire du produit">
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Détails du produit -->
        <div class="col-md-6">
            <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="d-flex align-items-center mb-3">
                <div class="me-3">
                    <span class="h3 text-primary"><?php echo number_format($product['price'], 2, ',', ' '); ?> €</span>
                    <?php if ($product['old_price'] > $product['price']): ?>
                        <span class="text-muted text-decoration-line-through ms-2"><?php echo number_format($product['old_price'], 2, ',', ' '); ?> €</span>
                        <span class="badge bg-danger ms-2">-<?php echo number_format((1 - $product['price'] / $product['old_price']) * 100, 0); ?>%</span>
                    <?php endif; ?>
                </div>
                <div class="text-warning">
                    <?php
                    $rating = isset($product['average_rating']) ? (float)$product['average_rating'] : 4.5;
                    $full_stars = floor($rating);
                    $has_half_star = $rating - $full_stars >= 0.5;
                    
                    for ($i = 1; $i <= 5; $i++):
                        if ($i <= $full_stars) {
                            echo '<i class="fas fa-star"></i>';
                        } elseif ($i == $full_stars + 1 && $has_half_star) {
                            echo '<i class="fas fa-star-half-alt"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    endfor;
                    ?>
                    <span class="text-muted ms-1">(<?php echo isset($product['review_count']) ? (int)$product['review_count'] : 0; ?> avis)</span>
                </div>
            </div>

            <div class="mb-4">
                <p class="mb-3"><?php echo nl2br(htmlspecialchars($product['short_description'])); ?></p>
                
                <div class="d-flex align-items-center mb-3">
                    <span class="me-4">
                        <i class="fas fa-check-circle text-success me-1"></i> 
                        En stock: <strong><?php echo (int)$product['stock_quantity']; ?> unités</strong>
                    </span>
                    <span>
                        <i class="fas fa-shipping-fast text-primary me-1"></i> 
                        Livraison sous 2-3 jours
                    </span>
                </div>

                <?php if ($product['stock_quantity'] > 0): ?>
                    <form action="/Projet%20Front%20end/cart.php" method="post" class="mb-4">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="row g-3 align-items-center mb-3">
                            <div class="col-auto">
                                <label for="quantity" class="col-form-label">Quantité :</label>
                            </div>
                            <div class="col-auto">
                                <select name="quantity" id="quantity" class="form-select" style="width: 80px;">
                                    <?php for ($i = 1; $i <= min(10, $product['stock_quantity']); $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-shopping-cart me-2"></i>Ajouter au panier
                        </button>
                        
                        <button type="button" class="btn btn-outline-secondary btn-lg w-100" id="wishlist-btn">
                            <i class="far fa-heart me-2"></i>Ajouter à la liste de souhaits
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i> Ce produit est actuellement en rupture de stock.
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-lg w-100" id="notify-me" data-bs-toggle="modal" data-bs-target="#notifyModal">
                        <i class="fas fa-bell me-2"></i>Me prévenir quand disponible
                    </button>
                <?php endif; ?>

                <div class="mt-4">
                    <p class="mb-1"><i class="fas fa-shield-alt text-muted me-2"></i> Garantie: <?php echo $product['warranty_months'] ?? 12; ?> mois</p>
                    <p class="mb-1"><i class="fas fa-undo text-muted me-2"></i> Retours acceptés sous 30 jours</p>
                    <p class="mb-0"><i class="fas fa-credit-card text-muted me-2"></i> Paiement sécurisé</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Description détaillée et spécifications -->
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                        Description
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">
                        Spécifications
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                        Avis (<?php echo isset($product['review_count']) ? (int)$product['review_count'] : 0; ?>)
                    </button>
                </li>
            </ul>
            
            <div class="tab-content p-4 border border-top-0 rounded-bottom" id="productTabsContent">
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                
                <div class="tab-pane fade" id="specs" role="tabpanel">
                    <?php if (!empty($product['specifications'])): ?>
                        <?php 
                        $specs = json_decode($product['specifications'], true);
                        if (is_array($specs)): 
                        ?>
                            <div class="row">
                                <?php foreach ($specs as $category => $items): ?>
                                    <div class="col-md-6">
                                        <h5 class="mb-3"><?php echo htmlspecialchars($category); ?></h5>
                                        <table class="table table-striped">
                                            <tbody>
                                                <?php foreach ($items as $key => $value): ?>
                                                    <tr>
                                                        <th style="width: 40%;"><?php echo htmlspecialchars($key); ?></th>
                                                        <td><?php echo is_array($value) ? implode(', ', array_map('htmlspecialchars', $value)) : htmlspecialchars($value); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>Les spécifications ne sont pas disponibles pour le moment.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>Les spécifications ne sont pas disponibles pour le moment.</p>
                    <?php endif; ?>
                </div>
                
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div class="display-4 text-warning mb-2">
                                <?php echo number_format($rating, 1); ?>/5
                            </div>
                            <div class="mb-2">
                                <?php
                                for ($i = 1; $i <= 5; $i++):
                                    if ($i <= $full_stars) {
                                        echo '<i class="fas fa-star text-warning"></i>';
                                    } elseif ($i == $full_stars + 1 && $has_half_star) {
                                        echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-warning"></i>';
                                    }
                                endfor;
                                ?>
                            </div>
                            <p class="text-muted">Basé sur <?php echo isset($product['review_count']) ? (int)$product['review_count'] : 0; ?> avis</p>
                            
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                <i class="fas fa-pen me-1"></i> Écrire un avis
                            </button>
                        </div>
                        
                        <div class="col-md-8">
                            <!-- Ici, vous pourriez afficher les avis existants -->
                            <div class="text-center py-5">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits similaires -->
    <?php if (!empty($similar_products)): ?>
    <section class="mt-5">
        <h3 class="mb-4">Vous aimerez peut-être aussi</h3>
        <div class="row">
            <?php foreach ($similar_products as $similar): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($similar['image_url']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($similar['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="/Projet%20Front%20end/product-detail.php?id=<?php echo $similar['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($similar['name']); ?>
                                </a>
                            </h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0"><?php echo number_format($similar['price'], 2, ',', ' '); ?> €</span>
                                <?php if (isset($similar['old_price']) && $similar['old_price'] > $similar['price']): ?>
                                    <small class="text-muted text-decoration-line-through"><?php echo number_format($similar['old_price'], 2, ',', ' '); ?> €</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="/Projet%20Front%20end/product-detail.php?id=<?php echo $similar['id']; ?>" class="btn btn-outline-primary w-100">
                                Voir le produit
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<!-- Modal Avis -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewModalLabel">Donner votre avis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="/Projet%20Front%20end/api/submit_review.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
                                <label for="star<?php echo $i; ?>">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo $i; ?> étoile<?php echo $i > 1 ? 's' : ''; ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reviewTitle" class="form-label">Titre de l'avis</label>
                        <input type="text" class="form-control" id="reviewTitle" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reviewText" class="form-label">Votre avis</label>
                        <textarea class="form-control" id="reviewText" name="review" rows="4" required></textarea>
                    </div>
                    
                    <?php if (!is_logged_in()): ?>
                        <div class="alert alert-info">
                            <p class="mb-2">Pour laisser un avis, veuillez vous connecter ou créer un compte.</p>
                            <a href="/Projet%20Front%20end/login.php?redirect=<?php echo urlencode('/Projet%20Front%20end/product-detail.php?id=' . $product_id); ?>" class="btn btn-sm btn-primary me-2">
                                Se connecter
                            </a>
                            <a href="/Projet%20Front%20end/register.php" class="btn btn-sm btn-outline-primary">
                                Créer un compte
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <?php if (is_logged_in()): ?>
                        <button type="submit" class="btn btn-primary">Envoyer l'avis</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Notification de disponibilité -->
<div class="modal fade" id="notifyModal" tabindex="-1" aria-labelledby="notifyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notifyModalLabel">Prévenez-moi quand disponible</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="/Projet%20Front%20end/api/notify_me.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    
                    <p>Nous vous enverrons un email dès que ce produit sera de nouveau disponible.</p>
                    
                    <div class="mb-3">
                        <label for="notifyEmail" class="form-label">Votre adresse email</label>
                        <input type="email" class="form-control" id="notifyEmail" name="email" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Me prévenir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>
