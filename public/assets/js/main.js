/**
 * Bebida Mansão Maromba - JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
    initSearch();
    initCart();
    initProductCards();
});

/**
 * Menu Mobile
 */
function initMobileMenu() {
    const menuBtn = document.querySelector('[data-mobile-menu-btn]');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
}

/**
 * Busca
 */
function initSearch() {
    const searchInputs = document.querySelectorAll('input[placeholder*="Pesquisar"]');
    
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    window.location.href = 'busca.php?q=' + encodeURIComponent(query);
                }
            }
        });
    });
}

/**
 * Carrinho
 */
function initCart() {
    updateCartCount();
}

function getCart() {
    const cart = localStorage.getItem('cart');
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
}

function addToCart(product) {
    const cart = getCart();
    const existingIndex = cart.findIndex(item => item.slug === product.slug);
    
    if (existingIndex > -1) {
        cart[existingIndex].quantity += product.quantity || 1;
    } else {
        cart.push({
            ...product,
            quantity: product.quantity || 1
        });
    }
    
    saveCart(cart);
    showToast('Produto adicionado ao carrinho!', 'success');
}

function removeFromCart(slug) {
    let cart = getCart();
    cart = cart.filter(item => item.slug !== slug);
    saveCart(cart);
}

function updateCartCount() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    const countElements = document.querySelectorAll('[data-cart-count], .cart-count');
    countElements.forEach(el => {
        el.textContent = totalItems;
    });
    
    // Atualizar badge no header
    const badges = document.querySelectorAll('a[href*="carrinho"] span.absolute');
    badges.forEach(badge => {
        badge.textContent = totalItems;
    });
}

function getCartTotal() {
    const cart = getCart();
    return cart.reduce((sum, item) => sum + (item.price_value * item.quantity), 0);
}

/**
 * Cards de Produto
 */
function initProductCards() {
    const addToCartButtons = document.querySelectorAll('[data-add-to-cart]');
    
    addToCartButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productData = this.dataset;
            addToCart({
                slug: productData.slug,
                title: productData.title,
                price: productData.price,
                price_value: parseFloat(productData.priceValue) || 0,
                image: productData.image,
                quantity: 1
            });
        });
    });
}

/**
 * Toast Notifications
 */
function showToast(message, type = 'success') {
    const existingToast = document.querySelector('.toast');
    if (existingToast) {
        existingToast.remove();
    }
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="flex items-center space-x-3">
            <span class="text-${type === 'success' ? 'green' : 'red'}-500">
                ${type === 'success' ? '✓' : '✗'}
            </span>
            <span class="text-white">${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Formatação de Preço
 */
function formatPrice(value) {
    return 'R$ ' + value.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * Lazy Loading de Imagens
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

/**
 * Scroll Suave
 */
function smoothScrollTo(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

/**
 * Debounce
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}
