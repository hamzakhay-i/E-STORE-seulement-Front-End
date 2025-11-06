// Base de données des produits
const productsData = {
    // Téléphones
    'iphone-15-pro': {
        id: 'iphone-15-pro',
        name: 'iPhone 15 Pro',
        price: 13200,
        image: 'images/phone1.jpg',
        category: 'Téléphones',
        description: 'Le dernier iPhone avec écran Super Retina XDR et puce A17 Pro. Performances exceptionnelles et design premium.',
        features: [
            'Écran Super Retina XDR 6.1 pouces',
            'Puce A17 Pro ultra-rapide',
            'Caméra 48MP avec système avancé',
            '5G ultra-rapide',
            'Batterie longue durée',
            'Résistant à l\'eau IP68'
        ],
        stock: true
    },
    'samsung-galaxy-s24': {
        id: 'samsung-galaxy-s24',
        name: 'Samsung Galaxy S24',
        price: 9500,
        image: 'images/phone2.jpg',
        category: 'Téléphones',
        description: 'Smartphone Android premium avec écran AMOLED dynamique et performances exceptionnelles.',
        features: [
            'Écran AMOLED 6.2 pouces',
            'Processeur Snapdragon 8 Gen 3',
            'Caméra 50MP triple',
            '5G et Wi-Fi 6E',
            'Batterie 4000mAh',
            'Recharge rapide 25W'
        ],
        stock: true
    },
    'xiaomi-14-pro': {
        id: 'xiaomi-14-pro',
        name: 'Xiaomi 14 Pro',
        price: 7800,
        image: 'images/phone3.jpg',
        category: 'Téléphones',
        description: 'Smartphone haut de gamme avec écran AMOLED courbe et caméra Leica.',
        features: [
            'Écran AMOLED courbe 6.73 pouces',
            'Processeur Snapdragon 8 Gen 3',
            'Caméra Leica 50MP',
            'Batterie 4880mAh',
            'Recharge ultra-rapide 120W',
            'Résistant à l\'eau IP68'
        ],
        stock: true
    },
    'huawei-p60-pro': {
        id: 'huawei-p60-pro',
        name: 'Huawei P60 Pro',
        price: 6500,
        image: 'images/phone4.jpg',
        category: 'Téléphones',
        description: 'Smartphone premium avec système de caméra XMAGE et design élégant.',
        features: [
            'Écran OLED 6.67 pouces',
            'Processeur Snapdragon 8+ Gen 1',
            'Caméra XMAGE 48MP',
            'Batterie 4815mAh',
            'Recharge rapide 88W',
            'Design premium'
        ],
        stock: true
    },
    
    // PC & Tablettes
    'pc-portable-premium': {
        id: 'pc-portable-premium',
        name: 'PC Portable Premium',
        price: 12500,
        image: 'images/pc1.jpg',
        category: 'PC & Tablettes',
        description: 'Ordinateur portable haute performance avec processeur puissant et écran haute résolution.',
        features: [
            'Processeur Intel Core i7 13ème génération',
            '16GB RAM DDR5',
            'SSD 512GB NVMe',
            'Écran 15.6 pouces Full HD',
            'Carte graphique dédiée',
            'Batterie longue durée'
        ],
        stock: true
    },
    'pc-gaming': {
        id: 'pc-gaming',
        name: 'PC Gaming',
        price: 15800,
        image: 'images/pc2.jpg',
        category: 'PC & Tablettes',
        description: 'Ordinateur gaming haute performance pour les jeux les plus exigeants.',
        features: [
            'Processeur Intel Core i9',
            '32GB RAM DDR5',
            'SSD 1TB NVMe',
            'Carte graphique RTX 4070',
            'Écran 17.3 pouces 144Hz',
            'Rétroéclairage RGB'
        ],
        stock: true
    },
    'tablette-android': {
        id: 'tablette-android',
        name: 'Tablette Android',
        price: 3200,
        image: 'images/tablet1.jpg',
        category: 'PC & Tablettes',
        description: 'Tablette Android polyvalente avec écran haute résolution et performance optimale.',
        features: [
            'Écran 10.1 pouces Full HD',
            'Processeur Octa-core',
            '4GB RAM',
            '64GB stockage extensible',
            'Batterie 7000mAh',
            'Android 13'
        ],
        stock: true
    },
    'ipad-pro': {
        id: 'ipad-pro',
        name: 'iPad Pro',
        price: 8900,
        image: 'images/tablet2.jpg',
        category: 'PC & Tablettes',
        description: 'Tablette Apple premium avec puce M2 et écran Liquid Retina XDR.',
        features: [
            'Écran Liquid Retina XDR 12.9 pouces',
            'Puce M2 ultra-rapide',
            '12GB RAM',
            'Stockage jusqu\'à 2TB',
            'Support Apple Pencil',
            'Caméra 12MP'
        ],
        stock: true
    }
};

// Fonction pour obtenir un produit par son ID
function getProductById(id) {
    return productsData[id] || null;
}
