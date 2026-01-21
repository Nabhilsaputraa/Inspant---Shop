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

    /* Reset background untuk dark theme */
    .container {
        background: var(--primary-bg);
        color: var(--text-primary);
        min-height: 100vh;
        padding: 2rem;
        position: relative;
    }

    /* Background layer */
    .container::before {
        content: '';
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

    /* Header */
    h1 {
        font-size: 2.5rem;
        font-weight: 900;
        background: linear-gradient(135deg, var(--text-primary), var(--accent-primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--glass-border);
    }

    /* Alert */
    .alert {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: var(--accent-danger);
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        backdrop-filter: blur(10px);
        border-left: 4px solid var(--accent-danger);
    }

    /* Form container */
    form {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 2rem;
        backdrop-filter: blur(10px);
    }

    /* Table styles */
    .table {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .table-bordered th,
    .table-bordered td {
        border-color: var(--glass-border);
        padding: 1rem;
    }

    .table thead th {
        background: var(--elevated-bg);
        color: var(--text-tertiary);
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--glass-border);
    }

    .table tbody tr {
        transition: background var(--transition-base);
        animation: fadeInRow 0.5s ease forwards;
        opacity: 0;
    }

    .table tbody tr:hover {
        background: var(--glass-hover);
    }

    /* Form controls */
    .form-control {
        background: var(--elevated-bg);
        border: 1px solid var(--glass-border);
        color: var(--text-primary);
        padding: 0.75rem;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        transition: all var(--transition-base);
        width: 120px;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--accent-primary);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background: var(--glass-hover);
    }

    .form-control:hover {
        background: var(--glass-hover);
    }

    /* Product info */
    .product-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .product-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    .product-price {
        color: var(--accent-primary);
        font-weight: 700;
        font-size: 1.125rem;
    }

    .product-stock {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-block;
    }

    /* Button */
    .btn-success {
        background: var(--accent-primary);
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--transition-base);
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-success:hover {
        background: var(--accent-secondary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    /* Stock colors */
    .stock-ok {
        background: rgba(16, 185, 129, 0.1);
        color: var(--accent-success);
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .stock-warning {
        background: rgba(245, 158, 11, 0.1);
        color: var(--accent-warning);
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .stock-danger {
        background: rgba(239, 68, 68, 0.1);
        color: var(--accent-danger);
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    /* Animation */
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
        .container {
            padding: 1rem;
        }
        
        h1 {
            font-size: 2rem;
        }
        
        .table {
            display: block;
            overflow-x: auto;
        }
        
        .form-control {
            width: 100px;
        }
    }
</style>

<div class="container">
    <h1>Buat Transaksi</h1>
    
    <!-- TIDAK ADA PERUBAHAN BACKEND - SAMA PERSIS -->
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <table class="table table-bordered">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Qty</th>
            </tr>
            @foreach($products as $index => $product)
            <tr style="animation-delay: {{ $index * 0.05 }}s">
                <td>
                    <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                    </div>
                </td>
                <td>
                    <div class="product-price">{{ $product->price }}</div>
                </td>
                <td>
                    @php
                        $stockClass = $product->stock > 10 ? 'stock-ok' : 
                                     ($product->stock > 0 ? 'stock-warning' : 'stock-danger');
                    @endphp
                    <div class="product-stock {{ $stockClass }}">
                        {{ $product->stock }}
                    </div>
                </td>
                <td>
                    <!-- BACKEND SAMA PERSIS TIDAK DIUBAH -->
                    <input type="number" 
                           name="quantity[]" 
                           min="0" 
                           max="{{ $product->stock }}" 
                           class="form-control" 
                           value="0">
                    <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                </td>
            </tr>
            @endforeach
        </table>
        <button class="btn btn-success">Simpan Transaksi</button>
    </form>
</div>
@endsection