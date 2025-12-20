<?php
session_start();
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les commandes
$sql = "SELECT c.*, COUNT(dc.id) as nb_produits, SUM(dc.quantite * dc.prix_unitaire) as montant_total 
        FROM commandes c 
        LEFT JOIN details_commande dc ON c.id = dc.commande_id 
        GROUP BY c.id 
        ORDER BY c.date_commande DESC";
$result = mysqli_query($conn, $sql);
$commandes = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

// Fonction pour afficher le badge de statut
function getStatusBadge($status) {
    $classes = [
        'en_attente' => 'bg-warning',
        'traitement' => 'bg-info',
        'expédiée' => 'bg-primary',
        'livrée' => 'bg-success'
    ];
    $texts = [
        'en_attente' => 'En attente',
        'traitement' => 'En cours de traitement',
        'expédiée' => 'Expédiée',
        'livrée' => 'Livrée'
    ];
    $class = $classes[$status] ?? 'bg-secondary';
    $text = $texts[$status] ?? ucfirst($status);
    return "<span class='badge $class'>$text</span>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Administration</a>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Gestion des commandes</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Produits</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($commandes) > 0): ?>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td>#<?php echo $commande['id']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($commande['nom_client']); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($commande['email']); ?></small>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($commande['date_commande'])); ?></td>
                                <td><?php echo $commande['nb_produits']; ?> produits</td>
                                <td><?php echo number_format($commande['montant_total'] ?? 0, 2, ',', ' '); ?> €</td>
                                <td><?php echo getStatusBadge($commande['statut']); ?></td>
                                <td>
                                    <a href="view_order.php?id=<?php echo $commande['id']; ?>" 
                                       class="btn btn-sm btn-primary" 
                                       title="Voir les détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit_order.php?id=<?php echo $commande['id']; ?>" 
                                       class="btn btn-sm btn-warning" 
                                       title="Modifier le statut">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Aucune commande trouvée</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
