@extends('layouts.app')

@section('content')
<style>
    /* ===== CSS VARIABLES ===== */
    :root {
        /* Dark Theme Colors */
        --primary-bg: #0a0a0a;
        --secondary-bg: #111111;
        --surface-bg: #1a1a1a;
        --elevated-bg: #222222;
        
        /* Accent Colors */
        --accent-primary: #3b82f6;
        --accent-secondary: #2563eb;
        --accent-success: #10b981;
        --accent-warning: #f59e0b;
        --accent-danger: #ef4444;
        
        /* Text Colors */
        --text-primary: #ffffff;
        --text-secondary: #e5e5e5;
        --text-tertiary: #a3a3a3;
        --text-quaternary: #737373;
        
        /* Glass Effects */
        --glass-bg: rgba(255, 255, 255, 0.05);
        --glass-border: rgba(255, 255, 255, 0.1);
        --glass-hover: rgba(255, 255, 255, 0.08);
        
        /* Transitions */
        --transition-base: 0.3s ease;
    }

    /* Background layer */
    .background-layer {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: 
            radial-gradient(600px circle at 20% 30%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
            radial-gradient(400px circle at 80% 70%, rgba(239, 68, 68, 0.03) 0%, transparent 50%);
    }

    /* Container styling */
    .best-sellers-section {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 2rem;
        backdrop-filter: blur(10px);
        margin: 2rem;
    }

    /* Section title */
    .section-title {
        font-size: 2rem;
        font-weight: 900;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--glass-border);
    }

    .section-title span {
        background: linear-gradient(135deg, var(--text-primary), var(--accent-primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Section actions */
    .section-actions {
        display: flex;
        gap: 0.75rem;
    }

    /* Buttons */
    .btn-primary, .btn-secondary {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--transition-base);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }

    .btn-primary {
        background: var(--accent-primary);
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: var(--accent-secondary);
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: var(--glass-bg);
        color: var(--text-secondary);
        border: 1px solid var(--glass-border);
    }

    .btn-secondary:hover {
        background: var(--glass-hover);
        border-color: var(--accent-primary);
    }

    /* Notifications */
    .notification-success,
    .notification-error {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        backdrop-filter: blur(10px);
        animation: slideIn 0.3s ease;
    }

    .notification-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: var(--accent-success);
    }

    .notification-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: var(--accent-danger);
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        backdrop-filter: blur(10px);
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: var(--text-tertiary);
        margin-bottom: 2rem;
    }

    /* Table */
    .best-sellers-table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: 12px;
        border: 1px solid var(--glass-border);
    }

    .best-sellers-table thead {
        background: var(--elevated-bg);
    }

    .best-sellers-table th {
        padding: 1rem;
        text-align: left;
        color: var(--text-tertiary);
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--glass-border);
    }

    .best-sellers-table tbody tr {
        border-bottom: 1px solid var(--glass-border);
        transition: all var(--transition-base);
        animation: fadeInRow 0.5s ease forwards;
        opacity: 0;
    }

    .best-sellers-table tbody tr:hover {
        background: var(--glass-hover);
    }

    .best-sellers-table tbody tr:last-child {
        border-bottom: none;
    }

    .best-sellers-table td {
        padding: 1rem;
        color: var(--text-secondary);
    }

    /* Transaction elements */
    .transaction-number {
        width: 32px;
        height: 32px;
        background: var(--accent-primary);
        color: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.875rem;
    }

    .order-id {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    .transaction-date {
        font-weight: 600;
        color: var(--text-primary);
    }

    .transaction-time {
        font-size: 0.875rem;
        color: var(--text-tertiary);
        margin-top: 0.25rem;
    }

    .transaction-amount {
        color: var(--accent-primary);
        font-weight: 700;
        font-size: 1.25rem;
    }

    /* Status badge */
    .status-badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Action button */
    .action-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--glass-border);
        background: var(--glass-bg);
        color: var(--text-secondary);
        cursor: pointer;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all var(--transition-base);
        backdrop-filter: blur(10px);
    }

    .action-btn:hover {
        background: var(--glass-hover);
        color: var(--text-primary);
        border-color: var(--accent-primary);
        transform: translateY(-2px);
    }

    /* Details section */
    .transaction-details {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin: 0.5rem 0;
        backdrop-filter: blur(10px);
    }

    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--glass-border);
    }

    .details-header h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .details-meta {
        display: flex;
        gap: 1.5rem;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .meta-label {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .meta-value {
        font-size: 0.875rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .details-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    /* Product items */
    .products-list h5 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .product-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border: 1px solid transparent;
        transition: all var(--transition-base);
    }

    .product-item:hover {
        background: var(--glass-hover);
        border-color: var(--glass-border);
    }

    .product-name {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .product-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.875rem;
        color: var(--text-tertiary);
    }

    .product-subtotal {
        font-weight: 700;
        color: var(--accent-primary);
        font-size: 1.125rem;
    }

    /* Summary card */
    .summary-card {
        background: var(--elevated-bg);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 1.5rem;
    }

    .summary-card h5 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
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
        margin: 1rem 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .summary-total span:last-child {
        color: var(--accent-primary);
        font-size: 1.25rem;
    }

    /* Stats summary */
    .stats-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .stats-summary .stat-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 1.5rem;
        backdrop-filter: blur(10px);
        transition: all var(--transition-base);
    }

    .stats-summary .stat-card:hover {
        background: var(--glass-hover);
        border-color: var(--accent-primary);
        transform: translateY(-2px);
    }

    .stats-summary .stat-label {
        color: var(--text-tertiary);
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stats-summary .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1;
    }

    /* Pagination */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--glass-border);
    }

    .pagination-info {
        color: var(--text-tertiary);
        font-size: 0.875rem;
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInRow {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .best-sellers-section {
            margin: 1rem;
            padding: 1.5rem;
        }
        
        .section-title {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .section-actions {
            width: 100%;
            justify-content: flex-start;
        }
        
        .best-sellers-table {
            display: block;
            overflow-x: auto;
        }
        
        .details-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .details-content {
            grid-template-columns: 1fr;
        }
        
        .stats-summary {
            grid-template-columns: 1fr;
        }
        
        .pagination-container {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>

<!-- TIDAK ADA PERUBAHAN HTML BACKEND - SAMA PERSIS -->
<div class="background-layer"></div>

<section class="best-sellers-section">
    <div class="section-title">
        <span>Transaction History</span>
        <div class="section-actions">
            <button class="btn-secondary" onclick="window.print()">
                <span style="margin-right: 0.5rem;">🖨️</span> Print Report
            </button>
            @if(Route::has('store.index'))
                <a href="{{ route('store.index') }}" class="btn-primary">
                    <span style="margin-right: 0.5rem;">🛒</span> Continue Shopping
                </a>
            @endif
        </div>
    </div>
    
    @if(session('success'))
        <div class="notification-success">
            <span style="margin-right: 0.5rem;">✅</span>
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="notification-error">
            <span style="margin-right: 0.5rem;">⚠️</span>
            {{ session('error') }}
        </div>
    @endif
    
    @if($transactions->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>No Transactions Found</h3>
            <p>You haven't made any purchases yet.</p>
            @if(Route::has('store.index'))
                <a href="{{ route('store.index') }}" class="btn-primary">
                    Start Shopping
                </a>
            @endif
        </div>
    @else
        <!-- Transactions Table -->
        <table class="best-sellers-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Order ID</th>
                    <th>Date & Time</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $index => $transaction)
                <tr class="transaction-row" data-id="{{ $transaction->id }}" style="animation-delay: {{ $index * 0.1 }}s">
                    <td>
                        <div class="transaction-number">{{ $index + 1 }}</div>
                    </td>
                    <td>
                        <div class="order-id">#TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td>
                        <div class="transaction-date">
                            {{ $transaction->created_at->format('Y-m-d') }}
                        </div>
                        <div class="transaction-time">
                            {{ $transaction->created_at->format('H:i') }}
                        </div>
                    </td>
                    <td>
                        <div class="transaction-amount">
                            ${{ number_format($transaction->total_price, 2) }}
                        </div>
                    </td>
                    <td>
                        @php
                            $statusColors = [
                                'completed' => 'var(--accent-success)',
                                'pending' => 'var(--accent-warning)',
                                'processing' => 'var(--accent-primary)',
                                'cancelled' => 'var(--accent-danger)',
                                'refunded' => 'var(--text-tertiary)',
                            ];
                            
                            $status = $transaction->status ?? 'completed';
                            $statusColor = $statusColors[$status] ?? 'var(--text-tertiary)';
                        @endphp
                        <span class="status-badge" style="background: {{ str_replace('var(--', 'rgba(', $statusColor) }}, 0.1); color: {{ $statusColor }}; border: 1px solid {{ str_replace('var(--', 'rgba(', $statusColor) }}, 0.3);">
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                    <td>
                        <button class="action-btn action-btn-view" data-id="{{ $transaction->id }}">
                            <span>👁️</span> View Details
                        </button>
                    </td>
                </tr>
                
                <!-- Details Row (Hidden by default) -->
                <tr class="details-row" id="details-{{ $transaction->id }}" style="display: none;">
                    <td colspan="6">
                        <div class="transaction-details">
                            <div class="details-header">
                                <h4>Order Details - #TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</h4>
                                <div class="details-meta">
                                    <div class="meta-item">
                                        <span class="meta-label">Date:</span>
                                        <span class="meta-value">{{ $transaction->created_at->format('F d, Y') }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-label">Time:</span>
                                        <span class="meta-value">{{ $transaction->created_at->format('h:i A') }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-label">Items:</span>
                                        <span class="meta-value">{{ $transaction->transactionDetails->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="details-content">
                                <div class="products-list">
                                    <h5>Purchased Items</h5>
                                    @foreach($transaction->transactionDetails as $detail)
                                    <div class="product-item">
                                        <div class="product-info">
                                            <div class="product-name">{{ $detail->product->name ?? 'Product' }}</div>
                                            <div class="product-meta">
                                                <span>Qty: {{ $detail->quantity }}</span>
                                                <span>Price: ${{ number_format($detail->product->price ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                        <div class="product-subtotal">
                                            ${{ number_format($detail->subtotal, 2) }}
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <div class="summary-card">
                                    <h5>Order Summary</h5>
                                    <div class="summary-row">
                                        <span>Subtotal:</span>
                                        <span>${{ number_format($transaction->total_price, 2) }}</span>
                                    </div>
                                    <div class="summary-row">
                                        <span>Shipping:</span>
                                        <span>$0.00</span>
                                    </div>
                                    <div class="summary-row">
                                        <span>Tax:</span>
                                        <span>$0.00</span>
                                    </div>
                                    <div class="summary-divider"></div>
                                    <div class="summary-total">
                                        <span>Total:</span>
                                        <span>${{ number_format($transaction->total_price, 2) }}</span>
                                    </div>
                                    
                                    <div class="action-buttons">
                                        @if($transaction->status == 'completed')
                                            <button class="btn-secondary">
                                                <span>📦</span> Track Order
                                            </button>
                                            <button class="btn-secondary">
                                                <span>📄</span> Download Invoice
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Pagination -->
        @if($transactions->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of {{ $transactions->total() }} transactions
            </div>
            <div class="pagination-links">
                {{ $transactions->links('vendor.pagination.custom') }}
            </div>
        </div>
        @endif
        
        <!-- Stats Summary -->
        <div class="stats-summary">
            <div class="stat-card">
                <div class="stat-label">Total Transactions</div>
                <div class="stat-value">{{ $transactions->total() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Spent</div>
                <div class="stat-value">${{ number_format($transactions->sum('total_price'), 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Average Order</div>
                <div class="stat-value">${{ number_format($transactions->avg('total_price') ?? 0, 2) }}</div>
            </div>
        </div>
    @endif
</section>

<!-- JavaScript SAMA PERSIS TIDAK DIUBAH -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // View Details Toggle
    document.querySelectorAll('.action-btn-view').forEach(button => {
        button.addEventListener('click', function() {
            const transactionId = this.dataset.id;
            const detailsRow = document.getElementById(`details-${transactionId}`);
            const transactionRow = this.closest('.transaction-row');
            
            // Close other open details
            document.querySelectorAll('.details-row').forEach(row => {
                if (row.id !== `details-${transactionId}` && row.style.display !== 'none') {
                    row.style.display = 'none';
                    row.previousElementSibling.classList.remove('active');
                }
            });
            
            // Toggle current details
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
                detailsRow.style.animation = 'slideIn 0.3s ease';
                transactionRow.classList.add('active');
                this.innerHTML = '<span>👁️</span> Hide Details';
                this.style.background = 'var(--accent-primary)';
                this.style.color = 'white';
                this.style.borderColor = 'var(--accent-primary)';
            } else {
                detailsRow.style.display = 'none';
                transactionRow.classList.remove('active');
                this.innerHTML = '<span>👁️</span> View Details';
                this.style.background = '';
                this.style.color = '';
                this.style.borderColor = '';
            }
        });
    });
    
    // Add hover effect to transaction rows
    document.querySelectorAll('.transaction-row').forEach(row => {
        row.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.background = 'var(--glass-hover)';
                this.style.transform = 'translateX(8px)';
            }
        });
        
        row.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.background = '';
                this.style.transform = '';
            }
        });
    });
    
    // Animation for transaction rows
    const transactionRows = document.querySelectorAll('.transaction-row');
    transactionRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Print report functionality
    const printButton = document.querySelector('button[onclick="window.print()"]');
    if (printButton) {
        printButton.addEventListener('click', function() {
            this.innerHTML = '<span>⏳</span> Preparing...';
            setTimeout(() => {
                this.innerHTML = '<span>🖨️</span> Print Report';
            }, 1000);
        });
    }
    
    // Status badge hover effect
    document.querySelectorAll('.status-badge').forEach(badge => {
        badge.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.3)';
        });
        
        badge.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
});
</script>

<script>
class InspantStore {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.updateCartCount();
    }
    
    async updateCartCount() {
        try {
            const response = await fetch('{{ route("store.cart.count") }}');
            const data = await response.json();
            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                cartCount.textContent = data.count || 0;
            }
        } catch (error) {
            console.log('Cart count error:', error);
        }
    }
    
    async checkStock(productId) {
        try {
            const response = await fetch(`{{ url('store/check-stock') }}/${productId}`);
            return await response.json();
        } catch (error) {
            return { success: false, message: 'Error checking stock' };
        }
    }
    
    bindEvents() {
        // Filter products
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                e.target.classList.add('active');
                const filter = e.target.dataset.filter;
                this.filterProducts(filter);
            });
        });
        
        // Add to cart buttons
        document.addEventListener('click', async (e) => {
            const addToCartBtn = e.target.closest('.add-to-cart');
            if (!addToCartBtn) return;
            
            if (addToCartBtn.disabled) return;
            
            const productId = addToCartBtn.dataset.id;
            const productName = addToCartBtn.dataset.name;
            const maxStock = parseInt(addToCartBtn.dataset.stock) || 0;
            
            // Check stock first
            const stockCheck = await this.checkStock(productId);
            
            if (!stockCheck.success) {
                this.showNotification(stockCheck.message, 'error');
                return;
            }
            
            if (stockCheck.stock <= 0) {
                this.showNotification(`${productName} is out of stock!`, 'error');
                addToCartBtn.disabled = true;
                addToCartBtn.innerHTML = '<span class="cart-icon">🛒</span> Sold Out';
                return;
            }
            
            // Show quantity selector for stock > 1
            let quantity = 1;
            if (stockCheck.stock > 1) {
                quantity = prompt(`Enter quantity (1-${stockCheck.stock}):`, '1');
                if (quantity === null) return; // User cancelled
                
                quantity = parseInt(quantity);
                if (isNaN(quantity) || quantity < 1 || quantity > stockCheck.stock) {
                    this.showNotification(`Please enter a valid quantity between 1 and ${stockCheck.stock}`, 'error');
                    return;
                }
            }
            
            // Show loading
            const originalText = addToCartBtn.innerHTML;
            addToCartBtn.innerHTML = 'Adding...';
            addToCartBtn.disabled = true;
            
            try {
                const response = await fetch(`/store/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({ quantity: quantity })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Update cart count
                    await this.updateCartCount();
                    
                    // Update stock display
                    const newStock = stockCheck.stock - quantity;
                    addToCartBtn.dataset.stock = newStock;
                    
                    if (newStock <= 0) {
                        addToCartBtn.innerHTML = '<span class="cart-icon">🛒</span> Sold Out';
                        addToCartBtn.disabled = true;
                    } else {
                        addToCartBtn.innerHTML = originalText;
                        addToCartBtn.disabled = false;
                    }
                    
                    this.showNotification(`${quantity} x ${productName} added to cart!`);
                    
                } else {
                    this.showNotification(data.message || 'Failed to add to cart', 'error');
                    addToCartBtn.innerHTML = originalText;
                    addToCartBtn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                this.showNotification('Error adding to cart. Please try again.', 'error');
                addToCartBtn.innerHTML = originalText;
                addToCartBtn.disabled = false;
            }
        });
    }
    
    filterProducts(filter) {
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
    
    showNotification(message, type = 'success') {
        // Create notification element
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
            box-shadow: var(--shadow-lg);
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
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
}

// Initialize store when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Add CSS animations if not already in stylesheet
    if (!document.querySelector('#store-animations')) {
        const style = document.createElement('style');
        style.id = 'store-animations';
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
            
            .product-card {
                transition: opacity 0.3s ease, transform 0.3s ease;
            }
        `;
        document.head.appendChild(style);
    }
    
    // Initialize store
    window.store = new InspantStore();
});
</script>
@endsection