@extends('layouts.admin')

@section('title', 'Create Transaction')
@section('subtitle', 'Create a new transaction manually')

@section('content')
    <section class="content-section">
        <div class="section-title">
            <span>Create New Transaction</span>
            <div class="section-actions">
                <a href="{{ route('admin.transactions.index') }}" class="btn-secondary">
                    ← Back to Transactions
                </a>
            </div>
        </div>

        @if(session('error'))
            <div class="notification-error">
                <span style="margin-right: 0.5rem;">⚠️</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.transactions.store') }}" method="POST">
            @csrf

            <!-- Customer Selection -->
            <div style="margin-bottom: 2rem; max-width: 400px;">
                <label>Customer</label>
                <select name="user_id" required
                        style="width: 100%; padding: 0.75rem; background: var(--glass-bg); 
                               border: 1px solid var(--glass-border); border-radius: 8px; 
                               color: var(--text-primary);">
                    <option value="">Select Customer</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div style="color: var(--accent-danger); margin-top: 0.5rem; font-size: 0.875rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Products Table -->
            <table class="data-table" style="margin-bottom: 2rem;">
                <thead>
                    <tr>
                        <th style="width: 40%;">Produk</th>
                        <th style="width: 15%;">Harga</th>
                        <th style="width: 15%;">Stok</th>
                        <th style="width: 15%;">Qty</th>
                        <th style="width: 15%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                        <tr data-product-id="{{ $product->id }}" data-price="{{ $product->price }}">
                            <td>
                                <div style="font-weight: 600; color: var(--text-primary);">
                                    {{ $product->name }}
                                </div>
                            </td>
                            <td>
                                <div style="color: var(--accent-primary); font-weight: 700;">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </td>
                            <td>
                                <div class="product-qty {{ $product->stock > 10 ? 'badge-success' : ($product->stock > 0 ? 'badge-warning' : 'badge-danger') }}"
                                     style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 12px;">
                                    {{ $product->stock }}
                                </div>
                            </td>
                            <td>
                                <input type="number" 
                                       name="quantity[]" 
                                       min="0" 
                                       max="{{ $product->stock }}" 
                                       class="quantity-input"
                                       value="0"
                                       onchange="updateSubtotal(this)"
                                       style="width: 80px; padding: 0.5rem; background: var(--glass-bg); 
                                              border: 1px solid var(--glass-border); border-radius: 6px; 
                                              color: var(--text-primary); text-align: center;">
                                <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                            </td>
                            <td>
                                <div class="subtotal-display" 
                                     style="color: var(--text-tertiary); font-weight: 600;">
                                    $0.00
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary Card -->
            <div style="background: var(--elevated-bg); border: 1px solid var(--glass-border); 
                        border-radius: 12px; padding: 1.5rem; max-width: 400px; margin-left: auto;">
                <h4 style="margin-bottom: 1rem; color: var(--text-primary);">Order Summary</h4>

                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="color: var(--text-secondary);">Total Items:</span>
                    <span id="total-items" style="font-weight: 600;">0</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="color: var(--text-secondary);">Subtotal:</span>
                    <span id="subtotal" style="font-weight: 600;">$0.00</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="color: var(--text-secondary);">Tax (10%):</span>
                    <span id="tax" style="font-weight: 600;">$0.00</span>
                </div>

                <div style="height: 1px; background: var(--glass-border); margin: 1rem 0;"></div>

                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-primary); font-weight: 700; font-size: 1.125rem;">Total:</span>
                    <span id="total" style="color: var(--accent-primary); font-weight: 700; font-size: 1.25rem;">
                        $0.00
                    </span>
                </div>
            </div>

            <!-- Submit Button -->
            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <button type="submit" 
                        style="background: var(--accent-primary); color: white; border: none; 
                               padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; 
                               cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;">
                    <span>💾</span>
                    Create Transaction
                </button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            updateSummary();
        });

        function updateSubtotal(input) {
            const row = input.closest('tr');
            const price = parseFloat(row.dataset.price);
            const quantity = parseInt(input.value) || 0;
            const subtotal = price * quantity;

            const subtotalDisplay = row.querySelector('.subtotal-display');
            subtotalDisplay.textContent = `$${subtotal.toFixed(2)}`;

            updateSummary();
        }

        function updateSummary() {
            let totalItems = 0;
            let subtotal = 0;

            const quantityInputs = document.querySelectorAll('.quantity-input');
            quantityInputs.forEach(input => {
                const quantity = parseInt(input.value) || 0;
                totalItems += quantity;

                const row = input.closest('tr');
                const price = parseFloat(row.dataset.price);
                subtotal += price * quantity;
            });

            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('total-items').textContent = totalItems;
            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }
    </script>
@endsection
