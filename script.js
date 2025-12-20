// Script pour les interactions du mini-store

// Fonction pour ajouter au panier (simulation)
function addToCart(productName) {
    // Afficher une notification
    showNotification(`${productName} ajouté au panier !`);
    
    // Mettre à jour le compteur de panier (si vous l'ajoutez plus tard)
    updateCartCount();
}

// Fonction pour afficher une notification
function showNotification(message) {
    // Créer l'élément de notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #000000 0%, #dc2626 100%);
        color: white;
        padding: 1rem 2rem;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
        font-weight: bold;
    `;
    notification.textContent = message;
    
    // Ajouter au DOM
    document.body.appendChild(notification);
    
    // Supprimer après 3 secondes
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Fonction pour mettre à jour le compteur de panier
function updateCartCount() {
    // Récupérer le panier depuis localStorage
    let cart = JSON.parse(localStorage.getItem('mini-store-cart')) || [];
    
    // Mettre à jour le compteur si l'élément existe
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        cartCount.textContent = cart.length;
    }
}

// Ajouter les animations CSS pour les notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialiser le compteur de panier au chargement
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    initSlider();
    initContactForm();
    initProductDetail();
});

// Fonction pour initialiser le slider
function initSlider() {
    const sliderTrack = document.getElementById('slider-track');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const dotsContainer = document.getElementById('slider-dots');

    if (!sliderTrack || !prevBtn || !nextBtn) return;

    const items = sliderTrack.querySelectorAll('.slider-item');
    const totalItems = items.length;
    let currentIndex = 0;
    const itemsPerView = 3; // Nombre d'items visibles
    const itemWidth = 280 + 32; // largeur item + gap (2rem = 32px)

    // Créer les dots
    if (dotsContainer) {
        for (let i = 0; i < totalItems; i++) {
            const dot = document.createElement('div');
            dot.className = 'dot';
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
    }

    // Fonction pour mettre à jour le slider
    function updateSlider() {
        const maxIndex = Math.max(0, totalItems - itemsPerView);
        const translateX = -currentIndex * itemWidth;
        sliderTrack.style.transform = `translateX(${translateX}px)`;

        // Mettre à jour les dots
        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        }

        // Masquer/afficher les boutons selon la position
        if (prevBtn) prevBtn.style.opacity = currentIndex === 0 ? '0.5' : '1';
        if (nextBtn) nextBtn.style.opacity = currentIndex >= maxIndex ? '0.5' : '1';
    }

    // Fonction pour aller à une slide spécifique
    function goToSlide(index) {
        const maxIndex = Math.max(0, totalItems - itemsPerView);
        currentIndex = Math.max(0, Math.min(index, maxIndex));
        updateSlider();
    }

    // Bouton précédent
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });
    }

    // Bouton suivant
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const maxIndex = Math.max(0, totalItems - itemsPerView);
            if (currentIndex < maxIndex) {
                currentIndex++;
                updateSlider();
            }
        });
    }

    // Auto-play (optionnel)
    let autoPlayInterval;
    function startAutoPlay() {
        autoPlayInterval = setInterval(() => {
            const maxIndex = Math.max(0, totalItems - itemsPerView);
            if (currentIndex < maxIndex) {
                currentIndex++;
            } else {
                currentIndex = 0;
            }
            updateSlider();
        }, 5000);
    }

    // Démarrer l'auto-play
    startAutoPlay();

    // Arrêter l'auto-play au survol
    const sliderContainer = document.querySelector('.slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', () => {
            if (autoPlayInterval) clearInterval(autoPlayInterval);
        });
        sliderContainer.addEventListener('mouseleave', () => {
            startAutoPlay();
        });
    }

    // Initialiser le slider
    updateSlider();

    // Ajuster pour mobile
    function handleResize() {
        if (window.innerWidth <= 768) {
            const maxIndex = totalItems - 1;
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
        } else {
            const maxIndex = Math.max(0, totalItems - itemsPerView);
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
        }
        updateSlider();
    }

    window.addEventListener('resize', handleResize);
    handleResize();
}

// Fonction pour initialiser le formulaire de contact
function initContactForm() {
    const contactForm = document.getElementById('contact-form');
    if (!contactForm) return;

    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Récupérer les données du formulaire
        const formData = new FormData(contactForm);
        const data = Object.fromEntries(formData);

        // Validation basique
        if (!data.name || !data.email || !data.subject || !data.message) {
            showNotification('Veuillez remplir tous les champs obligatoires', 'error');
            return;
        }

        // Simuler l'envoi
        const submitBtn = contactForm.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Envoi en cours...';
        submitBtn.style.opacity = '0.7';

        setTimeout(() => {
            showNotification('Message envoyé avec succès ! Nous vous répondrons bientôt.', 'success');
            contactForm.reset();
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            submitBtn.style.opacity = '1';
        }, 2000);
    });
}

// Fonction améliorée pour les notifications
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' 
        ? 'linear-gradient(135deg, #000000 0%, #dc2626 100%)'
        : 'linear-gradient(135deg, #dc2626 0%, #b91c1c 100%)';
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 1rem 2rem;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
        font-weight: bold;
        max-width: 400px;
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Fonction pour initialiser la page de détail produit
function initProductDetail() {
    const productDetailContainer = document.getElementById('product-detail');
    if (!productDetailContainer) return;

    // Récupérer l'ID du produit depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('product');

    if (!productId) {
        renderProductNotFound();
        return;
    }

    const product = getProductById(productId);
    if (!product) {
        renderProductNotFound();
        return;
    }

    renderProductDetail(product);
    initOrderForm(product);
}

// Fonction pour rendre le détail du produit
function renderProductDetail(product) {
    const container = document.getElementById('product-detail');
    
    container.innerHTML = `
        <div class="product-detail-content">
            <div class="product-detail-image">
                <img src="${product.image}" alt="${product.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="fallback-image" style="display: none; width: 100%; height: 400px; background: linear-gradient(45deg, #f0f0f0, #e0e0e0); align-items: center; justify-content: center; font-size: 4rem; color: #999;">${product.name.charAt(0)}</div>
            </div>
            
            <div class="product-detail-info">
                <h1 class="product-detail-title">${product.name}</h1>
                <span class="product-detail-category">${product.category}</span>
                
                <div class="product-detail-price">${product.price.toLocaleString('fr-FR')} MAD</div>
                
                <div class="product-detail-description">
                    ${product.description}
                </div>
                
                <div class="product-detail-features">
                    <div class="features-title">Caractéristiques principales :</div>
                    <ul class="features-list">
                        ${product.features.map(feature => `<li>${feature}</li>`).join('')}
                    </ul>
                </div>
                
                <div class="product-detail-actions">
                    <div class="quantity-selector">
                        <label for="quantity">Quantité :</label>
                        <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="10">
                    </div>
                    <button class="order-btn" onclick="showOrderForm()">Commander maintenant</button>
                </div>
            </div>
        </div>
        
        <div class="order-form-container" id="order-form" style="display: none;">
            <h3>Formulaire de Commande</h3>
            <form id="orderForm">
                <div class="order-form-grid">
                    <div class="form-group">
                        <label for="order-name">Nom complet *</label>
                        <input type="text" id="order-name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="order-phone">Téléphone *</label>
                        <input type="tel" id="order-phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="order-email">Email *</label>
                        <input type="email" id="order-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="order-city">Ville *</label>
                        <input type="text" id="order-city" name="city" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="order-address">Adresse complète *</label>
                        <input type="text" id="order-address" name="address" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="order-notes">Notes (optionnel)</label>
                        <textarea id="order-notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div id="order-summary" style="background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                    <h4>Résumé de la commande</h4>
                    <p><strong>Produit :</strong> <span id="summary-product"></span></p>
                    <p><strong>Quantité :</strong> <span id="summary-quantity"></span></p>
                    <p><strong>Prix unitaire :</strong> <span id="summary-price"></span> MAD</p>
                    <p><strong>Total :</strong> <span id="summary-total" style="color: #dc2626; font-size: 1.2rem; font-weight: bold;"></span> MAD</p>
                </div>
                <button type="submit" class="submit-btn">Confirmer la commande</button>
            </form>
        </div>
    `;

    // Mettre à jour le titre de la page
    document.title = `${product.name} - Tech Store`;
}

// Fonction pour afficher le formulaire de commande
function showOrderForm() {
    const orderForm = document.getElementById('order-form');
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('product');
    const product = getProductById(productId);

    if (!product) return;

    // Mettre à jour le résumé
    document.getElementById('summary-product').textContent = product.name;
    document.getElementById('summary-quantity').textContent = quantity;
    document.getElementById('summary-price').textContent = product.price.toLocaleString('fr-FR');
    document.getElementById('summary-total').textContent = (product.price * quantity).toLocaleString('fr-FR');

    // Afficher le formulaire
    orderForm.style.display = 'block';
    orderForm.scrollIntoView({ behavior: 'smooth' });
}

// Fonction pour initialiser le formulaire de commande
function initOrderForm(product) {
    const orderForm = document.getElementById('orderForm');
    if (!orderForm) return;

    // Mettre à jour le résumé quand la quantité change
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        quantityInput.addEventListener('change', () => {
            const quantity = parseInt(quantityInput.value) || 1;
            document.getElementById('summary-quantity').textContent = quantity;
            document.getElementById('summary-total').textContent = (product.price * quantity).toLocaleString('fr-FR');
        });
    }

    orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const formData = new FormData(orderForm);
        const data = Object.fromEntries(formData);
        const quantity = parseInt(document.getElementById('quantity').value) || 1;

        // Validation
        if (!data.name || !data.phone || !data.email || !data.city || !data.address) {
            showNotification('Veuillez remplir tous les champs obligatoires', 'error');
            return;
        }

        // Préparer les données pour l'API
        const orderData = {
            product_id: product.id,
            product_name: product.name,
            price: product.price,
            quantity: quantity,
            name: data.name,
            phone: data.phone,
            email: data.email,
            city: data.city,
            address: data.address,
            notes: data.notes || ''
        };

        // Envoyer la commande au serveur PHP
        const submitBtn = orderForm.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Traitement en cours...';
        submitBtn.style.opacity = '0.7';

        fetch('api/save_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(orderData)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showNotification(
                    `Commande confirmée ! Numéro : ${result.order_number}. Merci pour votre achat de ${product.name}. Nous vous contacterons bientôt.`, 
                    'success'
                );
                orderForm.reset();
                
                // Rediriger après quelques secondes
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 3000);
            } else {
                showNotification('Erreur : ' + result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur de connexion. Veuillez réessayer.', 'error');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            submitBtn.style.opacity = '1';
        });
    });
}

// Fonction pour rendre "produit non trouvé"
function renderProductNotFound() {
    const container = document.getElementById('product-detail');
    container.innerHTML = `
        <div class="product-not-found">
            <h2>Produit non trouvé</h2>
            <p>Le produit que vous recherchez n'existe pas ou a été supprimé.</p>
            <a href="index.html" style="display: inline-block; background: linear-gradient(135deg, #000000 0%, #dc2626 100%); color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none; margin-top: 1rem;">
                Retour à l'accueil
            </a>
        </div>
    `;
}
