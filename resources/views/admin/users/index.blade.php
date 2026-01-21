@extends('layouts.admin')

@section('title', 'User Management')
@section('subtitle', 'Manage system users')

@section('content')
<section class="content-section">
    <div class="section-title">
        <span>User List</span>
        <div class="section-actions">
            <a href="{{ route('register') }}" class="btn-primary" target="_blank">
                <span>+</span> Register New User
            </a>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined Date</th>
                <th>Total Orders</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>#{{ $user->id }}</td>
                <td>
                    <div class="user-name">{{ $user->name }}</div>
                </td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->role === 'admin')
                        <span class="role-badge role-admin">Admin</span>
                    @else
                        <span class="role-badge role-user">User</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <span class="order-count">
                        {{ $user->transactions_count ?? $user->transactions->count() }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text-tertiary); padding: 2rem;">
                    No users found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</section>

<style>
    .role-badge {
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.875rem;
    }
    .role-admin {
        color: var(--accent-primary);
    }
    .role-user {
        color: var(--text-tertiary);
    }
    .order-count {
        color: var(--accent-success);
        font-weight: 600;
    }
</style>
@endsection
