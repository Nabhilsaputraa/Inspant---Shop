@extends('layouts.store')

@section('title', 'Inspant Store - Official Merchandise')

@section('content')
    <!-- Hero Section -->
    <section class="store-hero">
        <h1 class="hero-title">
            Inspant Pro Gear
        </h1>
        
        <p class="hero-subtitle">
            High-performance apparel and equipment designed for athletes who demand excellence. 
            Official merchandise from the leading sports analytics platform.
        </p>
    </section>

    <!-- Products Section -->
    <section class="products-container">
        <div class="filter-controls">
            <button class="filter-btn active" data-filter="all">All Products</button>
            @foreach($categories as $category)
            <button class="filter-btn" data-filter="{{ $category->id }}">
                {{ $category->name }}
            </button>
            @endforeach
        </div>

        <div class="products-grid" id="productsGrid">
            @forelse($products as $product)
            <div class="product-card" data-id="{{ $product->id }}" data-category="{{ $product->category_id }}">
                @if($product->stock < 10 && $product->stock > 0)
                    <div class="product-badge">Low Stock</div>
                @elseif($product->stock == 0)
                    <div class="product-badge" style="background: var(--accent-danger);">Sold Out</div>
                @endif
                
                <div class="product-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}"
                             loading="lazy">
                    @else
                        <div style="font-size: 3rem; color: var(--text-tertiary);">
                            📦
                        </div>
                    @endif
                </div>
                
                <div class="product-content">
                    <div class="product-category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                    <h3 class="product-title">{{ $product->name }}</h3>
                    @if($product->description)
                        <p class="product-description">{{ $product->description }}</p>
                    @endif
                    
                    <div class="product-footer">
                        <div class="product-price">
                            ${{ number_format($product->price, 2) }}
                        </div>
                        <button class="add-to-cart" 
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}"
                                {{ $product->stock == 0 ? 'disabled' : '' }}>
                            <span class="cart-icon">🛒</span>
                            {{ $product->stock == 0 ? 'Sold Out' : 'Add to Cart' }}
                        </button>
                    </div>
                    
                    @if($product->stock > 0)
                        <div style="margin-top: 0.5rem; font-size: 0.875rem; color: var(--text-tertiary);">
                            Stock: {{ $product->stock }} items
                        </div>
                    @endif
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-tertiary);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">😔</div>
                <h3 style="color: var(--text-primary); margin-bottom: 1rem;">No Products Available</h3>
                <p>Check back later for new merchandise!</p>
            </div>
            @endforelse
        </div>
    </section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time stock validation for add to cart buttons
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        // Disable button if stock is 0
        const stock = parseInt(button.dataset.stock) || 0;
        if (stock <= 0) {
            button.disabled = true;
            button.innerHTML = '<span class="cart-icon">🛒</span> Sold Out';
        }
        
        // Add click event with stock validation
        button.addEventListener('click', async function(e) {
            if (this.disabled) return;
            
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            const currentStock = parseInt(this.dataset.stock) || 0;
            
            // Check stock in real-time
            try {
                const response = await fetch(`/store/check-stock/${productId}`);
                const data = await response.json();
                
                if (!data.success) {
                    showNotification(data.message, 'error');
                    return;
                }
                
                if (data.stock <= 0) {
                    showNotification(`${productName} is out of stock!`, 'error');
                    this.disabled = true;
                    this.innerHTML = '<span class="cart-icon">🛒</span> Sold Out';
                    return;
                }
                
                // Show quantity selector
                let quantity = 1;
                if (data.stock > 1) {
                    const quantityInput = prompt(
                        `Enter quantity for ${productName} (1-${data.stock}):`,
                        '1'
                    );
                    
                    if (quantityInput === null) return; // User cancelled
                    
                    quantity = parseInt(quantityInput);
                    if (isNaN(quantity) || quantity < 1 || quantity > data.stock) {
                        showNotification(`Please enter a valid quantity between 1 and ${data.stock}`, 'error');
                        return;
                    }
                }
                
                // Add to cart
                addToCart(productId, quantity, this);
                
            } catch (error) {
                console.error('Stock check error:', error);
                showNotification('Error checking stock availability', 'error');
            }
        });
    });
    
    async function addToCart(productId, quantity, button) {
        const originalText = button.innerHTML;
        
        button.innerHTML = 'Adding...';
        button.disabled = true;
        
        try {
            const response = await fetch(`/store/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity: quantity })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update cart count
                updateCartCount();
                
                // Update button if stock is now 0
                const newStock = parseInt(button.dataset.stock) - quantity;
                button.dataset.stock = newStock;
                
                if (newStock <= 0) {
                    button.innerHTML = '<span class="cart-icon">🛒</span> Sold Out';
                    button.disabled = true;
                } else {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
                
                showNotification(data.message, 'success');
            } else {
                showNotification(data.message, 'error');
                button.innerHTML = originalText;
                button.disabled = false;
            }
        } catch (error) {
            console.error('Add to cart error:', error);
            showNotification('Error adding to cart', 'error');
            button.innerHTML = originalText;
            button.disabled = false;
        }
    }
    
    async function updateCartCount() {
        try {
            const response = await fetch('/store/cart/count');
            const data = await response.json();
            if (data.success) {
                const cartCount = document.getElementById('cartCount');
                if (cartCount) {
                    cartCount.textContent = data.count;
                }
            }
        } catch (error) {
            console.error('Update cart count error:', error);
        }
    }
    
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: inherit;
        `;
        
        const icon = type === 'success' ? '✓' : '⚠️';
        notification.innerHTML = `
            <span style="font-size: 1.2rem;">${icon}</span>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Filter products
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            e.target.classList.add('active');
            const filter = e.target.dataset.filter;
            filterProducts(filter);
        });
    });
    
    function filterProducts(filter) {
        const cards = document.querySelectorAll('.product-card');
        
        cards.forEach(card => {
            if (filter === 'all' || card.dataset.category == filter) {
                card.style.display = 'block';
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 10);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    }
});
</script>
@endsection