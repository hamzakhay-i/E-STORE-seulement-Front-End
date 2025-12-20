-- Base de données pour Tech Store
-- Créer la base de données
CREATE DATABASE IF NOT EXISTS tech_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tech_store;

-- Table des produits
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id VARCHAR(100) UNIQUE NOT NULL,
    nom VARCHAR(255) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    stock BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_commande VARCHAR(50) UNIQUE NOT NULL,
    produit_id VARCHAR(100) NOT NULL,
    nom_produit VARCHAR(255) NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    prix_total DECIMAL(10, 2) NOT NULL,
    nom_client VARCHAR(255) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    adresse TEXT NOT NULL,
    notes TEXT,
    statut ENUM('en_attente', 'confirmee', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_statut (statut),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer les produits initiaux
INSERT INTO produits (product_id, nom, prix, categorie, description, image, stock) VALUES
('iphone-15-pro', 'iPhone 15 Pro', 13200.00, 'Téléphones', 'Le dernier iPhone avec écran Super Retina XDR et puce A17 Pro', 'images/phone1.jpg', TRUE),
('samsung-galaxy-s24', 'Samsung Galaxy S24', 9500.00, 'Téléphones', 'Smartphone Android premium avec écran AMOLED dynamique', 'images/phone2.jpg', TRUE),
('xiaomi-14-pro', 'Xiaomi 14 Pro', 7800.00, 'Téléphones', 'Smartphone haut de gamme avec écran AMOLED courbe et caméra Leica', 'images/phone3.jpg', TRUE),
('huawei-p60-pro', 'Huawei P60 Pro', 6500.00, 'Téléphones', 'Smartphone premium avec système de caméra XMAGE', 'images/phone4.jpg', TRUE),
('pc-portable-premium', 'PC Portable Premium', 12500.00, 'PC & Tablettes', 'Ordinateur portable haute performance', 'images/pc1.jpg', TRUE),
('pc-gaming', 'PC Gaming', 15800.00, 'PC & Tablettes', 'Ordinateur gaming haute performance', 'images/pc2.jpg', TRUE),
('tablette-android', 'Tablette Android', 3200.00, 'PC & Tablettes', 'Tablette Android polyvalente', 'images/tablet1.jpg', TRUE),
('ipad-pro', 'iPad Pro', 8900.00, 'PC & Tablettes', 'Tablette Apple premium avec puce M2', 'images/tablet2.jpg', TRUE);

-- Vue pour les statistiques des commandes
CREATE OR REPLACE VIEW v_commandes_stats AS
SELECT 
    DATE(created_at) as date_commande,
    COUNT(*) as nombre_commandes,
    SUM(prix_total) as total_ventes,
    SUM(quantite) as total_produits
FROM commandes
GROUP BY DATE(created_at);

-- Procédure pour générer un numéro de commande unique
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS generate_order_number(OUT order_number VARCHAR(50))
BEGIN
    DECLARE new_number INT;
    SET new_number = COALESCE((SELECT MAX(CAST(SUBSTRING(numero_commande, 4) AS UNSIGNED)) FROM commandes), 0) + 1;
    SET order_number = CONCAT('CMD', LPAD(new_number, 6, '0'));
END //
DELIMITER ;
