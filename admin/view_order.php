<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Récupérer l'ID de la commande
$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer les informations de la commande
$sql = "SELECT * FROM commandes WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $commande_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$commande = mysqli_fetch_assoc($result);

if (!$commande) {
    header('Location: index.php');
    exit;
}

// Récupérer les détails de la commande
$sql = "SELECT dc.*, p.nom as produit_nom, p.image as produit_image 
        FROM details_commande dc 
        JOIN produits p ON dc.produit_id = p.id 
        WHERE dc.commande_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $commande_id);
mysqli_stmt_execute($stmt);
$details = mysqli_stmt_get_result($stmt);
$produits = [];
$total = 0;

while ($row = mysqli_fetch_assoc($details)) {
    $produits[] = $row;
    $total += $row['quantite'] * $row['prix_unitaire'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la commande #<?php echo $commande_id; ?> - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Administration</a>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Commande #<?php echo $commande_id; ?></h2>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la liste
            </a>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Produits commandés</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Prix unitaire</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produits as $produit): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($produit['produit_image'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($produit['produit_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($produit['produit_nom']); ?>" 
                                                         style="width: 50px; height: 50px; object-fit: cover;" class="me-3">
                                                <?php endif; ?>
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($produit['produit_nom']); ?></h6>
                                                    <small class="text-muted">Ref: PROD-<?php echo $produit['produit_id']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><?php echo $produit['quantite']; ?></td>
                                        <td class="text-end"><?php echo number_format($produit['prix_unitaire'], 2, ',', ' '); ?> €</td>
                                        <td class="text-end"><?php echo number_format($produit['quantite'] * $produit['prix_unitaire'], 2, ',', ' '); ?> €</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total HT:</td>
                                    <td class="text-end fw-bold"><?php echo number_format($total, 2, ',', ' '); ?> €</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">TVA (20%):</td>
                                    <td class="text-end"><?php echo number_format($total * 0.2, 2, ',', ' '); ?> €</td>
                                </tr>
                                <tr class="table-active">
                                    <td colspan="3" class="text-end fw-bold">Total TTC:</td>
                                    <td class="text-end fw-bold"><?php echo number_format($total * 1.2, 2, ',', ' '); ?> €</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Informations de livraison</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2"><?php echo htmlspecialchars($commande['nom_client']); ?></h6>
                        <p class="mb-1">
                            <i class="bi bi-envelope me-2"></i>
                            <a href="mailto:<?php echo htmlspecialchars($commande['email']); ?>">
                                <?php echo htmlspecialchars($commande['email']); ?>
                            </a>
                        </p>
                        <?php if (!empty($commande['telephone'])): ?>
                            <p class="mb-1">
                                <i class="bi bi-telephone me-2"></i>
                                <a href="tel:<?php echo htmlspecialchars($commande['telephone']); ?>">
                                    <?php echo htmlspecialchars($commande['telephone']); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                        <hr>
                        <h6 class="card-subtitle mb-2">Adresse de livraison</h6>
                        <address class="mb-0">
                            <?php echo nl2br(htmlspecialchars($commande['adresse'])); ?><br>
                            <?php echo htmlspecialchars($commande['code_postal'] . ' ' . $commande['ville']); ?>
                        </address>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Statut de la commande</h5>
                    </div>
                    <div class="card-body">
                        <form action="update_status.php" method="POST" class="mb-3">
                            <input type="hidden" name="commande_id" value="<?php echo $commande_id; ?>">
                            <div class="mb-3">
                                <label for="statut" class="form-label">Modifier le statut :</label>
                                <select class="form-select" id="statut" name="statut">
                                    <option value="en_attente" <?php echo $commande['statut'] == 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="traitement" <?php echo $commande['statut'] == 'traitement' ? 'selected' : ''; ?>>En cours de traitement</option>
                                    <option value="expédiée" <?php echo $commande['statut'] == 'expédiée' ? 'selected' : ''; ?>>Expédiée</option>
                                    <option value="livrée" <?php echo $commande['statut'] == 'livrée' ? 'selected' : ''; ?>>Livrée</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Mettre à jour le statut</button>
                        </form>
                        <div class="alert alert-info mb-0">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                Dernière mise à jour : 
                                <?php 
                                    $date = new DateTime($commande['date_commande']);
                                    echo $date->format('d/m/Y à H:i');
                                ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
