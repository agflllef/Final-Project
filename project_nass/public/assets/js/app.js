// TechStore JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Add to Cart functionality
    setupAddToCart();
    
    // Update Cart Count
    updateCartCount();
    
    // Mobile Menu Toggle
    setupMobileMenu();
});

/**
 * Setup Add to Cart buttons
 */
function setupAddToCart() {
    const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');
    
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const quantity = document.getElementById('quantity') ? 
                            parseInt(document.getElementById('quantity').value) : 1;
            
            if (quantity > 0) {
                // Show toast notification
                showToast('Product added to cart! 🛒');
                
                // Redirect to add to cart
                window.location.href = `cart.php?action=add&id=${productId}&quantity=${quantity}`;
            } else {
                alert('Please enter a valid quantity');
            }
        });
    });
}

/**
 * Show Toast Notification
 */
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'alert alert-success';
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        min-width: 250px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease-out;
    `;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Add CSS animations for toast
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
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
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

/**
 * Update cart count in navbar
 */
function updateCartCount() {
    // Cart count is handled server-side, but we can add client-side enhancements here
}

/**
 * Mobile Menu Toggle
 */
function setupMobileMenu() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            const navbarCollapse = document.querySelector('.navbar-collapse');
            navbarCollapse.classList.toggle('show');
        });
    }
}

/**
 * Format currency for display
 */
function formatCurrency(value) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
}

/**
 * Validate email address
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate phone number
 */
function isValidPhone(phone) {
    const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
    return phoneRegex.test(phone);
}

/**
 * Smooth scroll to top
 */
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

/**
 * Add scroll to top button
 */
window.addEventListener('scroll', function() {
    let scrollTopBtn = document.getElementById('scrollTopBtn');
    
    if (!scrollTopBtn && window.scrollY > 300) {
        scrollTopBtn = document.createElement('button');
        scrollTopBtn.id = 'scrollTopBtn';
        scrollTopBtn.className = 'btn btn-primary';
        scrollTopBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            display: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            padding: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        `;
        scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollTopBtn.addEventListener('click', scrollToTop);
        document.body.appendChild(scrollTopBtn);
    }
    
    if (scrollTopBtn) {
        scrollTopBtn.style.display = window.scrollY > 300 ? 'block' : 'none';
    }
});

/**
 * Lazy load images
 */
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.src = entry.target.dataset.src;
                entry.target.removeAttribute('data-src');
                observer.unobserve(entry.target);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', lazyLoadImages);
} else {
    lazyLoadImages();
}

/**
 * Cart utilities
 */
const CartUtils = {
    /**
     * Add item to cart
     */
    addItem(productId, quantity = 1) {
        const url = `cart.php?action=add&id=${productId}&quantity=${quantity}`;
        window.location.href = url;
    },
    
    /**
     * Remove item from cart
     */
    removeItem(productId) {
        const url = `cart.php?action=remove&id=${productId}`;
        window.location.href = url;
    },
    
    /**
     * Update cart quantity
     */
    updateQuantity(productId, quantity) {
        if (quantity < 1) {
            alert('Quantity must be at least 1');
            return;
        }
        
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `cart.php?action=update&id=${productId}`;
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = `quantity[${productId}]`;
        input.value = quantity;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
};

/**
 * Product search
 */
function searchProducts(query) {
    if (query.length < 2) {
        alert('Please enter at least 2 characters');
        return;
    }
    
    window.location.href = `products.php?search=${encodeURIComponent(query)}`;
}

/**
 * Sort products
 */
function sortProducts(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortBy);
    window.location.href = url.toString();
}

/**
 * Filter products by category
 */
function filterByCategory(category) {
    window.location.href = `products.php?category=${encodeURIComponent(category)}`;
}

/**
 * Check coupon code
 */
function applyCoupon(couponCode) {
    const validCoupons = {
        'TECH20': 0.20,
        'SAVE10': 0.10,
        'SUMMER15': 0.15
    };
    
    if (validCoupons[couponCode]) {
        const discount = validCoupons[couponCode];
        alert(`Coupon "${couponCode}" applied! ${(discount * 100)}% discount`);
        return discount;
    } else {
        alert('Invalid coupon code');
        return 0;
    }
}

/**
 * Form validation
 */
function validateCheckoutForm() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();
    const city = document.getElementById('city').value.trim();
    const state = document.getElementById('state').value.trim();
    const zip = document.getElementById('zip').value.trim();
    
    if (!firstName || !lastName || !email || !phone || !address || !city || !state || !zip) {
        alert('Please fill out all required fields');
        return false;
    }
    
    if (!isValidEmail(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    if (!isValidPhone(phone)) {
        alert('Please enter a valid phone number');
        return false;
    }
    
    return true;
}

// Export CartUtils for use in other scripts
window.CartUtils = CartUtils;
