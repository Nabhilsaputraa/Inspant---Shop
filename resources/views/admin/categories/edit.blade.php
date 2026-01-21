@extends('layouts.admin')

@section('title', 'Edit Category')
@section('subtitle', 'Update category information')

@section('content')
<section class="content-section">
    <div class="section-title">
        <span>Edit Category</span>
        <div class="section-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">← Back to Categories</a>
        </div>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" style="max-width: 600px; margin: 0 auto;">
        @csrf
        @method('PUT')

        <div style="display: grid; gap: 1.5rem;">
            <!-- Category Name -->
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    Category Name *
                </label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       style="width: 100%; padding: 0.75rem; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary);">
            </div>

            <!-- Description -->
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    Description
                </label>
                <textarea name="description" rows="4"
                          style="width: 100%; padding: 0.75rem; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary); resize: vertical;">
                    {{ old('description', $category->description) }}
                </textarea>
            </div>

            <!-- Product Count -->
            <div style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; padding: 1rem;">
                <div style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                    Products in this category:
                </div>
                <div style="color: var(--accent-primary); font-size: 1.5rem; font-weight: 700;">
                    {{ $category->products->count() }}
                </div>
                @if($category->products->count() > 0)
                    <div style="color: var(--text-tertiary); font-size: 0.875rem; margin-top: 0.5rem;">
                        Note: Deleting this category will require reassigning these products.
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="background: var(--accent-primary); color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" 
                   style="background: var(--glass-bg); color: var(--text-secondary); border: 1px solid var(--glass-border); padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</section>
@endsection
