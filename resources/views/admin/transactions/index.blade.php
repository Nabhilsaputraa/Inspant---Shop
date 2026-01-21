@extends('layouts.admin')

@section('title', 'Transaction Management')
@section('subtitle', 'View and manage all transactions')

@section('content')
    <section class="content-section">
        <div class="section-title">
            <span>All Transactions</span>
            <div class="section-actions">
                <a href="{{ route('admin.transactions.create') }}" class="btn-primary">
                    <span>+</span> Create New Transaction
                </a>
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

        <table class="data-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date & Time</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">
                                #TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">
                                {{ $transaction->user->name ?? 'Unknown' }}
                            </div>
                            <div style="font-size: 0.875rem; color: var(--text-tertiary); margin-top: 0.25rem;">
                                {{ $transaction->user->email ?? '' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">
                                {{ $transaction->created_at->format('Y-m-d') }}
                            </div>
                            <div style="font-size: 0.875rem; color: var(--text-tertiary); margin-top: 0.25rem;">
                                {{ $transaction->created_at->format('H:i') }}
                            </div>
                        </td>
                        <td>
                            <div style="color: var(--accent-primary); font-weight: 700;">
                                {{ $transaction->transactionDetails->count() }}
                            </div>
                        </td>
                        <td>
                            <div style="color: var(--accent-primary); font-weight: 700; font-size: 1.125rem;">
                                ${{ number_format($transaction->total_price, 2) }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'completed' => 'badge-success',
                                    'pending' => 'badge-warning',
                                    'processing' => 'badge-primary',
                                    'cancelled' => 'badge-danger',
                                    'refunded' => 'badge-secondary',
                                ];

                                $status = $transaction->status ?? 'completed';
                                $statusClass = $statusColors[$status] ?? 'badge-secondary';
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.transactions.show', $transaction) }}" 
                                   class="action-btn action-btn-edit" title="View Details">
                                    👁️
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-tertiary);">
                            No transactions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($transactions->hasPages())
            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $transactions->links() }}
            </div>
        @endif
    </section>
@endsection
