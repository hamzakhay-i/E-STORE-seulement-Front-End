<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Tech Store Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .admin-header {
            background: linear-gradient(135deg, #000000 0%, #dc2626 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            color: #dc2626;
            font-size: 2rem;
        }
        .stat-card p {
            margin: 0.5rem 0 0 0;
            color: #666;
        }
        .filters {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .filters select, .filters button {
            padding: 0.5rem 1rem;
            margin-right: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
        }
        .orders-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .status-en_attente { background: #fff3cd; color: #856404; }
        .status-confirmee { background: #d1ecf1; color: #0c5460; }
        .status-expediee { background: #d4edda; color: #155724; }
        .status-livree { background: #cce5ff; color: #004085; }
        .status-annulee { background: #f8d7da; color: #721c24; }
        .status-select {
            padding: 0.3rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-update {
            background: #dc2626;
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-update:hover {
            background: #b91c1c;
        }
        .loading {
            text-align: center;
            padding: 2rem;
            color: #666;
        }
        .no-orders {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🛍️ Tech Store - Gestion des Commandes</h1>
            <p>Panneau d'administration</p>
        </div>

        <div class="stats-grid" id="stats-grid">
            <div class="stat-card">
                <h3 id="total-orders">-</h3>
                <p>Total Commandes</p>
            </div>
            <div class="stat-card">
                <h3 id="total-revenue">-</h3>
                <p>Chiffre d'Affaires (MAD)</p>
            </div>
            <div class="stat-card">
                <h3 id="pending-orders">-</h3>
                <p>En Attente</p>
            </div>
            <div class="stat-card">
                <h3 id="confirmed-orders">-</h3>
                <p>Confirmées</p>
            </div>
        </div>

        <div class="filters">
            <label>Filtrer par statut :</label>
            <select id="status-filter" onchange="loadOrders()">
                <option value="">Toutes les commandes</option>
                <option value="en_attente">En attente</option>
                <option value="confirmee">Confirmées</option>
                <option value="expediee">Expédiées</option>
                <option value="livree">Livrées</option>
                <option value="annulee">Annulées</option>
            </select>
            <button onclick="loadOrders()" style="background: #dc2626; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer;">Actualiser</button>
        </div>

        <div class="orders-table">
            <div id="orders-content">
                <div class="loading">Chargement des commandes...</div>
            </div>
        </div>
    </div>

    <script>
        // Charger les commandes au démarrage
        document.addEventListener('DOMContentLoaded', () => {
            loadOrders();
            loadStats();
        });

        // Charger les commandes
        function loadOrders() {
            const status = document.getElementById('status-filter').value;
            let url = '../api/get_orders.php';
            if (status) {
                url += '?status=' + encodeURIComponent(status);
            }

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayOrders(data.orders);
                        updateStats(data.orders);
                    } else {
                        document.getElementById('orders-content').innerHTML = 
                            '<div class="no-orders">Erreur : ' + data.message + '</div>';
                    }
                })
                .catch(error => {
                    document.getElementById('orders-content').innerHTML = 
                        '<div class="no-orders">Erreur de connexion : ' + error.message + '</div>';
                });
        }

        // Afficher les commandes
        function displayOrders(orders) {
            const content = document.getElementById('orders-content');
            
            if (orders.length === 0) {
                content.innerHTML = '<div class="no-orders">Aucune commande trouvée</div>';
                return;
            }

            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Produit</th>
                            <th>Quantité</th>
                            <th>Prix Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            orders.forEach(order => {
                const date = new Date(order.created_at).toLocaleDateString('fr-FR', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                html += `
                    <tr>
                        <td><strong>${order.numero_commande}</strong></td>
                        <td>${date}</td>
                        <td>
                            <strong>${order.nom_client}</strong><br>
                            <small>${order.email}</small><br>
                            <small>${order.telephone}</small>
                        </td>
                        <td>${order.nom_produit}</td>
                        <td>${order.quantite}</td>
                        <td><strong>${parseFloat(order.prix_total).toLocaleString('fr-FR')} MAD</strong></td>
                        <td>
                            <span class="status-badge status-${order.statut}">${getStatusLabel(order.statut)}</span>
                        </td>
                        <td>
                            <select class="status-select" id="status-${order.id}" onchange="updateStatus(${order.id})">
                                <option value="en_attente" ${order.statut === 'en_attente' ? 'selected' : ''}>En attente</option>
                                <option value="confirmee" ${order.statut === 'confirmee' ? 'selected' : ''}>Confirmée</option>
                                <option value="expediee" ${order.statut === 'expediee' ? 'selected' : ''}>Expédiée</option>
                                <option value="livree" ${order.statut === 'livree' ? 'selected' : ''}>Livrée</option>
                                <option value="annulee" ${order.statut === 'annulee' ? 'selected' : ''}>Annulée</option>
                            </select>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            content.innerHTML = html;
        }

        // Mettre à jour le statut
        function updateStatus(orderId) {
            const status = document.getElementById('status-' + orderId).value;

            fetch('../api/update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: orderId,
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Statut mis à jour avec succès !');
                    loadOrders();
                    loadStats();
                } else {
                    alert('Erreur : ' + data.message);
                }
            })
            .catch(error => {
                alert('Erreur : ' + error.message);
            });
        }

        // Obtenir le libellé du statut
        function getStatusLabel(status) {
            const labels = {
                'en_attente': 'En attente',
                'confirmee': 'Confirmée',
                'expediee': 'Expédiée',
                'livree': 'Livrée',
                'annulee': 'Annulée'
            };
            return labels[status] || status;
        }

        // Charger les statistiques
        function loadStats() {
            fetch('../api/get_orders.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateStats(data.orders);
                    }
                });
        }

        // Mettre à jour les statistiques
        function updateStats(orders) {
            const total = orders.length;
            const revenue = orders.reduce((sum, order) => sum + parseFloat(order.prix_total), 0);
            const pending = orders.filter(o => o.statut === 'en_attente').length;
            const confirmed = orders.filter(o => o.statut === 'confirmee').length;

            document.getElementById('total-orders').textContent = total;
            document.getElementById('total-revenue').textContent = revenue.toLocaleString('fr-FR');
            document.getElementById('pending-orders').textContent = pending;
            document.getElementById('confirmed-orders').textContent = confirmed;
        }
    </script>
</body>
</html>
