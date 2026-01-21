@extends('layouts.app')

@section('content')
    <!-- Background -->
    <div class="background-layer"></div>

    <!-- Admin Header -->
    <header class="admin-header">
        <div class="logo">
            Inspant<span>.</span>
        </div>
        <div class="admin-title">
            <h1>Transaction Management</h1>
            <div class="admin-subtitle">Manage all transactions in one place</div>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="admin-nav">
        <div class="nav-links">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <span class="nav-icon">📊</span>
                Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-link">
                <span class="nav-icon">📦</span>
                Products
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link">
                <span class="nav-icon">🏷️</span>
                Categories
            </a>
            <a href="{{ route('admin.transactions.manage') }}" class="nav-link active">
                <span class="nav-icon">💰</span>
                Transactions
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link">
                <span class="nav-icon">👥</span>
                Users
            </a>
        </div>

        <div class="user-section">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-weight: 600;">{{ Auth::user()->name }}</div>
                <div style="font-size: 0.875rem; color: var(--text-tertiary);">Administrator</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Tabs -->
    <div class="tabs-container">
        <div class="tabs">
            <button class="tab active" data-tab="create">
                <span>➕</span>
                Create Transaction
            </button>
            <button class="tab" data-tab="history">
                <span>📋</span>
                All Transactions
            </button>
        </div>
    </div>

    <!-- CREATE TRANSACTION SECTION -->
    <section id="create-section" class="content-section create-section active">
        <div class="section-title">
            <span>Create New Transaction</span>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="notification-success">
                <span style="margin-right: 0.5rem;">✅</span>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.transactions.store') }}" method="POST">
            @csrf
            <table class="create-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <input type="number" name="quantity[]" min="0" max="{{ $product->stock }}" class="form-control" value="0">
                            <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button class="btn-primary">
                <span>💾</span> Simpan Transaksi
            </button>
        </form>
    </section>

    <!-- ALL TRANSACTIONS SECTION -->
    <section id="history-section" class="content-section history-section">
        <div class="section-title">
            <span>All Transactions</span>
        </div>

        @if($transactions->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3>No Transactions Found</h3>
                <p>No transactions have been made yet.</p>
            </div>
        @else
            <!-- Transactions Table -->
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $index => $transaction)
                    <tr class="transaction-row" data-id="{{ $transaction->id }}">
                        <td>
                            <div class="transaction-number">{{ $index + 1 }}</div>
                        </td>
                        <td>
                            <div class="order-id">#TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td>
                            <div class="transaction-user">{{ $transaction->user->name ?? 'Unknown' }}</div>
                        </td>
                        <td>
                            <div class="transaction-date">{{ $transaction->created_at->format('Y-m-d') }}</div>
                            <div class="transaction-time">{{ $transaction->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div class="transaction-amount">${{ number_format($transaction->total_price, 2) }}</div>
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
                            <a href="{{ route('admin.transactions.show', $transaction) }}" class="action-btn">
                                <span>👁️</span> View
                            </a>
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
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching functionality
            const tabs = document.querySelectorAll('.tab');
            const sections = document.querySelectorAll('.content-section');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const target = this.dataset.tab;

                    // Update tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    // Update sections
                    sections.forEach(section => {
                        section.classList.remove('active');
                        if (section.id === `${target}-section`) {
                            section.classList.add('active');
                        }
                    });
                });
            });

            // Transaction row hover effect
            document.querySelectorAll('.transaction-row').forEach(row => {
                row.addEventListener('mouseenter', () => {
                    row.style.background = 'var(--glass-hover)';
                    row.style.transform = 'translateX(8px)';
                });
                row.addEventListener('mouseleave', () => {
                    row.style.background = '';
                    row.style.transform = '';
                });
            });

            // Status badge hover effect
            document.querySelectorAll('.status-badge').forEach(badge => {
                badge.addEventListener('mouseenter', () => badge.style.transform = 'scale(1.05)');
                badge.addEventListener('mouseleave', () => badge.style.transform = '');
            });
        });
    </script>
@endsection
