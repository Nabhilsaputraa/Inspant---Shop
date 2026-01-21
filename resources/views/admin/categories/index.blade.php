@extends('layouts.admin')

@section('title', 'Category Management')
@section('subtitle', 'Manage product categories')

@section('content')
<section class="content-section">
    <div class="section-title">
        <span>Category List</span>
        <div class="section-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn-primary">
                <span>+</span> Add New Category
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: var(--accent-success); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--accent-danger); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('error') }}
        </div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Product Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>#{{ $category->id }}</td>
                    <td>
                        <div class="product-name">{{ $category->name }}</div>
                    </td>
                    <td>
                        @if($category->description)
                            <div style="color: var(--text-tertiary);">
                                {{ Str::limit($category->description, 60) }}
                            </div>
                        @else
                            <span style="color: var(--text-quaternary); font-style: italic;">No description</span>
                        @endif
                    </td>
                    <td>
                        <span style="color: var(--accent-primary); font-weight: 600;">
                            {{ $category->products_count ?? $category->products->count() }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" 
                               class="action-btn action-btn-edit" title="Edit">✏️</a>

                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-btn-delete" title="Delete">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-tertiary);">
                        No categories found. <a href="{{ route('admin.categories.create') }}" style="color: var(--accent-primary);">Create one</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($categories->hasPages())
        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $categories->links() }}
        </div>
    @endif
</section>
@endsection
