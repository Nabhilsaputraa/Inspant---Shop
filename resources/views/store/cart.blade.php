@extends('layouts.store')

@section('title', 'Shopping Cart - Inspant Store')

@section('content')
<section class="store-hero">
    <div class="hero-badge">
        <span>🛒</span>
        Shopping Cart
    </div>
    
    <h1 class="hero-title">
        Your Cart
    </h1>
    
    <p class="hero-subtitle">
        Review your items before checkout. All merchandise comes with our quality guarantee.
    </p>
</section>

<section class="cart-section" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem 4rem;">
    @if(count($cartItems) > 0)
        <!-- Cart Header -->
        <div class="cart-header-container">
            <h2 class="cart-main-title">Items in Cart <span class="cart-count">({{ count($cartItems) }})</span></h2>
            <form method="POST" action="{{ route('store.cart.clear') }}" onsubmit="return confirm('Are you sure you want to clear your cart?')">
                @csrf
                <button type="submit" class="cart-clear-btn">
                    <span class="clear-icon">🗑️</span>
                    Clear Cart
                </button>
            </form>
        </div>

        <!-- Cart Items List -->
        <div class="cart-items-container">
            @foreach($cartItems as $item)
                <div class="cart-item-card" data-id="{{ $item['id'] }}">
                    <!-- Item Header -->
                    <div class="cart-item-header">
                        <div class="cart-item-image" style="margin-right: 1rem;">
                            @if(isset($item['image']) && $item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" 
                                    alt="{{ $item['name'] }}"
                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div style="width: 80px; height: 80px; background: var(--glass-bg); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 1.5rem; color: var(--text-tertiary);">📦</span>
                                </div>
                            @endif
                        </div>
                        <div class="cart-item-info">
                            <h3 class="cart-item-name">{{ $item['name'] }}</h3>
                            <div class="cart-item-price">${{ number_format($item['price'], 2) }}</div>
                        </div>
                        
                        <!-- Stock Status -->
                        <div class="cart-item-stock">
                            @if($item['stock'] < $item['quantity'])
                                <div class="stock-status warning">
                                    <span class="stock-icon">⚠️</span>
                                    <span class="stock-text">Only {{ $item['stock'] }} available</span>
                                </div>
                            @elseif($item['stock'] == 0)
                                <div class="stock-status error">
                                    <span class="stock-icon">❌</span>
                                    <span class="stock-text">Out of stock</span>
                                </div>
                            @else
                                <div class="stock-status success">
                                    <span class="stock-icon">✅</span>
                                    <span class="stock-text">{{ $item['stock'] }} available</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Controls -->
                    <div class="cart-item-controls">
                        <div class="quantity-wrapper">
                            <form method="POST" action="{{ route('store.cart.update') }}" class="quantity-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="quantity-btn minus" 
                                        {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                    <span>-</span>
                                </button>
                            </form>
                            
                            <span class="quantity-display">{{ $item['quantity'] }}</span>
                            
                            <form method="POST" action="{{ route('store.cart.update') }}" class="quantity-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="quantity-btn plus"
                                        {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }}>
                                    <span>+</span>
                                </button>
                            </form>
                        </div>
                        
                        <form method="POST" action="{{ route('store.cart.update') }}" class="remove-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="remove-btn">
                                <span class="remove-icon">×</span> Remove
                            </button>
                        </form>
                    </div>
                    
                    <!-- Subtotal -->
                    <div class="cart-item-subtotal">
                        <span class="subtotal-label">Subtotal:</span>
                        <span class="subtotal-value">${{ number_format($item['subtotal'], 2) }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Cart Summary -->
        <div class="cart-summary-container">
            <div class="summary-card">
                <h3 class="summary-title">Order Summary</h3>
                
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value">${{ number_format($total, 2) }}</span>
                </div>
                
                <div class="summary-row">
                    <span class="summary-label">Shipping</span>
                    <span class="summary-value">Free</span>
                </div>
                
                <div class="summary-row">
                    <span class="summary-label">Tax</span>
                    <span class="summary-value">Included</span>
                </div>
                
                <div class="summary-divider"></div>
                
                <div class="summary-total-row">
                    <span class="total-label">Total</span>
                    <span class="total-amount">${{ number_format($total, 2) }}</span>
                </div>
                
                @auth
                    <form method="POST" action="{{ route('store.checkout') }}" id="checkoutForm">
                        @csrf
                        <button type="submit" class="checkout-btn" id="checkoutButton">
                            Proceed to Checkout
                        </button>
                    </form>
                    
                    <!-- Stock Validation Messages -->
                    <div id="stockErrors" class="stock-errors-container">
                        <div class="alert alert-danger" id="errorMessages"></div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="checkout-btn">
                        Login to Checkout
                    </a>
                @endauth
                
                <a href="{{ route('store.index') }}" class="continue-shopping-link">
                    ← Continue Shopping
                </a>
            </div>
        </div>
    @else
        <!-- Empty Cart State -->
        <div class="empty-cart-container">
            <div class="empty-cart-icon">🛒</div>
            <h2 class="empty-cart-title">Your cart is empty</h2>
            <p class="empty-cart-message">Looks like you haven't added any items to your cart yet.</p>
            <a href="{{ route('store.index') }}" class="browse-products-btn">
                Browse Products
            </a>
        </div>
    @endif
</section>

<style>
/* Cart Section */
.cart-section {
    font-family: 'Inter', sans-serif;
}

/* Cart Header */
.cart-header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--glass-border);
}

.cart-main-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.cart-count {
    color: var(--accent-primary);
    font-weight: 800;
}

.cart-clear-btn {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.3);
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    font-family: inherit;
    font-size: 0.875rem;
}

.cart-clear-btn:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: #ef4444;
    transform: translateY(-1px);
}

.clear-icon {
    font-size: 1rem;
}

/* Cart Items Container */
.cart-items-container {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

/* Cart Item Card */
.cart-item-card {
    background: var(--surface-bg);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 1.5rem;
    backdrop-filter: blur(10px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.cart-item-card:hover {
    background: var(--glass-hover);
    border-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

/* Cart Item Header */
.cart-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1.5rem;
}

.cart-item-info {
    flex: 1;
}

.cart-item-name {
    font-weight: 600;
    font-size: 1.25rem;
    color: var(--text-primary);
    margin: 0 0 0.5rem 0;
    line-height: 1.4;
}

.cart-item-price {
    color: var(--accent-primary);
    font-weight: 700;
    font-size: 1.25rem;
}

/* Stock Status */
.cart-item-stock {
    margin-left: 1.5rem;
    text-align: right;
}

.stock-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
}

.stock-status.success {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.stock-status.warning {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.2);
}

.stock-status.error {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.stock-icon {
    font-size: 1rem;
}

/* Cart Item Controls */
.cart-item-controls {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 1.5rem;
}

.quantity-wrapper {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    padding: 0.25rem;
}

.quantity-form {
    display: flex;
}

.quantity-btn {
    width: 40px;
    height: 40px;
    background: transparent;
    border: none;
    border-radius: 8px;
    color: var(--text-primary);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 600;
    transition: all 0.2s ease;
    font-family: inherit;
}

.quantity-btn:hover:not(:disabled) {
    background: var(--glass-hover);
}

.quantity-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

.quantity-display {
    min-width: 50px;
    text-align: center;
    font-weight: 700;
    font-size: 1.125rem;
    color: var(--text-primary);
}

.remove-form {
    display: flex;
}

.remove-btn {
    background: transparent;
    border: none;
    color: var(--text-tertiary);
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-family: inherit;
    font-size: 0.875rem;
}

.remove-btn:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.remove-icon {
    font-size: 1.25rem;
    font-weight: 600;
}

/* Subtotal */
.cart-item-subtotal {
    text-align: right;
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
}

.subtotal-label {
    color: var(--text-secondary);
    margin-right: 0.5rem;
}

.subtotal-value {
    color: var(--accent-primary);
    font-size: 1.25rem;
}

/* Cart Summary */
.cart-summary-container {
    display: flex;
    justify-content: flex-end;
}

.summary-card {
    width: 100%;
    max-width: 400px;
    background: var(--surface-bg);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 2rem;
    backdrop-filter: blur(10px);
}

.summary-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 1.5rem 0;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    color: var(--text-secondary);
}

.summary-label {
    font-weight: 500;
}

.summary-value {
    font-weight: 600;
}

.summary-divider {
    height: 1px;
    background: var(--glass-border);
    margin: 1.5rem 0;
}

.summary-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 2rem;
}

.total-label {
    font-size: 1.125rem;
}

.total-amount {
    color: var(--accent-primary);
    font-size: 1.5rem;
}

/* Checkout Button */
.checkout-btn {
    width: 100%;
    background: var(--accent-primary);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
    font-family: inherit;
    text-align: center;
    text-decoration: none;
    display: block;
}

.checkout-btn:hover {
    background: var(--accent-secondary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* Stock Errors */
.stock-errors-container {
    display: none;
    margin-top: 1rem;
}

.alert {
    padding: 1rem 1.25rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #ef4444;
}

/* Continue Shopping */
.continue-shopping-link {
    display: block;
    text-align: center;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
    padding: 0.5rem;
}

.continue-shopping-link:hover {
    color: var(--accent-primary);
}

/* Empty Cart State */
.empty-cart-container {
    text-align: center;
    padding: 4rem 2rem;
    background: var(--surface-bg);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    margin: 2rem 0;
    backdrop-filter: blur(10px);
}

.empty-cart-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.5;
}

.empty-cart-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 1rem 0;
}

.empty-cart-message {
    color: var(--text-secondary);
    margin-bottom: 2rem;
    line-height: 1.6;
}

.browse-products-btn {
    display: inline-block;
    background: var(--accent-primary);
    color: white;
    padding: 0.875rem 2.5rem;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.browse-products-btn:hover {
    background: var(--accent-secondary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-section {
        padding: 0 1rem 3rem;
    }
    
    .cart-header-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .cart-item-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .cart-item-stock {
        margin-left: 0;
        text-align: left;
        align-self: flex-start;
    }
    
    .cart-item-controls {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .quantity-wrapper {
        width: 100%;
        justify-content: space-between;
    }
    
    .cart-summary-container {
        justify-content: center;
    }
    
    .summary-card {
        max-width: 100%;
    }
}

@media (max-width: 480px) {
    .cart-main-title {
        font-size: 1.5rem;
    }
    
    .cart-item-name {
        font-size: 1.125rem;
    }
    
    .cart-item-price {
        font-size: 1.125rem;
    }
    
    .stock-status {
        font-size: 0.75rem;
        padding: 0.375rem 0.5rem;
    }
    
    .quantity-btn {
        width: 36px;
        height: 36px;
    }
    
    .quantity-display {
        min-width: 40px;
    }
}
</style>
@endsection

@section('scripts')
<script>
class CartManager {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        this.initCartEvents();
    }
    
    initCartEvents() {
        // Validate stock before checkout
        const checkoutForm = document.getElementById('checkoutForm');
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const checkoutBtn = document.getElementById('checkoutButton');
                const originalText = checkoutBtn.innerHTML;
                
                // Show loading
                checkoutBtn.innerHTML = 'Checking stock...';
                checkoutBtn.disabled = true;
                
                try {
                    // Validate all items in cart
                    const cartItems = document.querySelectorAll('.cart-item-card');
                    const errors = [];
                    
                    for (const item of cartItems) {
                        const productId = item.dataset.id;
                        const quantity = parseInt(item.querySelector('.quantity-display').textContent);
                        const stockElement = item.querySelector('.stock-text');
                        const stock = stockElement ? parseInt(stockElement.textContent.match(/\d+/)[0]) : 0;
                        
                        if (quantity > stock) {
                            const productName = item.querySelector('.cart-item-name').textContent;
                            errors.push(`"${productName}": Requested ${quantity}, Available ${stock}`);
                        }
                    }
                    
                    if (errors.length > 0) {
                        // Show errors
                        const errorDiv = document.getElementById('stockErrors');
                        const errorMessages = document.getElementById('errorMessages');
                        
                        errorMessages.innerHTML = `
                            <strong>Stock Issues:</strong><br>
                            ${errors.map(error => `• ${error}`).join('<br>')}
                        `;
                        errorDiv.style.display = 'block';
                        
                        // Reset button
                        checkoutBtn.innerHTML = originalText;
                        checkoutBtn.disabled = false;
                        
                        // Scroll to errors
                        errorDiv.scrollIntoView({ behavior: 'smooth' });
                    } else {
                        // All stock valid, submit form
                        checkoutForm.submit();
                    }
                } catch (error) {
                    console.error('Checkout error:', error);
                    checkoutBtn.innerHTML = originalText;
                    checkoutBtn.disabled = false;
                }
            });
        }
        
        // Quantity button animations
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const button = e.currentTarget;
                button.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    button.style.transform = 'scale(1)';
                }, 150);
            });
        });
        
        // Remove button confirmation
        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const form = e.currentTarget.closest('form');
                const item = e.currentTarget.closest('.cart-item-card');
                const productName = item.querySelector('.cart-item-name').textContent;
                
                if (confirm(`Remove "${productName}" from cart?`)) {
                    // Add visual feedback
                    item.style.opacity = '0.5';
                    item.style.transform = 'translateX(-20px)';
                    
                    // Submit form after animation
                    setTimeout(() => {
                        form.submit();
                    }, 300);
                }
            });
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.cartManager = new CartManager();
});
</script>
@endsection