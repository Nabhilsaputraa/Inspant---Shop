@extends('layouts.store')

@section('title', 'Order Confirmation')

@section('content')
<section class="store-hero">
    <div class="hero-badge">
        <span>✅</span>
        Order Confirmed
    </div>
    
    <h1 class="hero-title">
        Thank You for Your Purchase!
    </h1>
    
    <p class="hero-subtitle">
        Your order #{{ $transaction->id }} has been confirmed. 
        You will receive an email confirmation shortly.
    </p>
</section>

<section class="order-details">
    <div class="order-card">
        <div class="order-header">
            <h2>Order Details</h2>
            <div class="order-status">
                <span class="status-badge completed">Completed</span>
            </div>
        </div>
        
        <div class="order-info">
            <div class="info-row">
                <span>Order Number</span>
                <strong>#{{ $transaction->id }}</strong>
            </div>
            <div class="info-row">
                <span>Order Date</span>
                <span>{{ $transaction->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Total Amount</span>
                <strong class="price">${{ number_format($transaction->total_price, 2) }}</strong>
            </div>
        </div>
        
        <div class="order-items">
            <h3>Order Items</h3>
            @foreach($transaction->transactionDetails as $detail)
            <div class="order-item">
                <div class="item-info">
                    <div class="item-name">{{ $detail->product->name }}</div>
                    <div class="item-details">
                        <span class="item-quantity">Qty: {{ $detail->quantity }}</span>
                        <span class="item-price">${{ number_format($detail->price, 2) }} each</span>
                    </div>
                </div>
                <div class="item-subtotal">
                    ${{ number_format($detail->subtotal, 2) }}
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="order-summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <span>${{ number_format($transaction->total_price, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span>Free</span>
            </div>
            <div class="summary-divider"></div>
            <div class="summary-total">
                <span>Total</span>
                <span class="total-amount">${{ number_format($transaction->total_price, 2) }}</span>
            </div>
        </div>
        
        <div class="order-actions">
            <a href="{{ route('transactions.index') }}" class="btn-secondary">
                View All Orders
            </a>
            <a href="{{ route('store.index') }}" class="btn-primary">
                Continue Shopping
            </a>
        </div>
    </div>
</section>

<style>
.order-details {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 1rem 4rem;
}

.order-card {
    background: var(--surface-bg);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 2rem;
    backdrop-filter: blur(10px);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--glass-border);
}

.order-header h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-badge.completed {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.order-info {
    margin-bottom: 2rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    color: var(--text-secondary);
}

.info-row strong {
    color: var(--text-primary);
}

.price {
    color: var(--accent-primary);
    font-size: 1.25rem;
}

.order-items {
    margin-bottom: 2rem;
}

.order-items h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    margin-bottom: 0.75rem;
}

.item-info {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.item-details {
    display: flex;
    gap: 1rem;
    color: var(--text-tertiary);
    font-size: 0.875rem;
}

.item-subtotal {
    font-weight: 700;
    color: var(--text-primary);
    font-size: 1.125rem;
}

.order-summary {
    margin-bottom: 2rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    color: var(--text-secondary);
}

.summary-divider {
    height: 1px;
    background: var(--glass-border);
    margin: 1.5rem 0;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
}

.total-amount {
    color: var(--accent-primary);
    font-size: 1.5rem;
}

.order-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn-secondary {
    background: var(--glass-bg);
    color: var(--text-primary);
    border: 1px solid var(--glass-border);
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: var(--glass-hover);
}

.btn-primary {
    background: var(--accent-primary);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: var(--accent-secondary);
    transform: translateY(-2px);
}

@media (max-width: 640px) {
    .order-actions {
        flex-direction: column;
    }
    
    .order-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .item-subtotal {
        align-self: flex-end;
    }
}
</style>
@endsection