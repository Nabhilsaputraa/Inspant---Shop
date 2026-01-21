@extends('layouts.admin')

@section('title', 'Add New Category')
@section('subtitle', 'Create a new product category')

@section('content')
<section class="content-section">
    <div class="section-title">
        <span>Add New Category</span>
        <div class="section-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">← Back to Categories</a>
        </div>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" style="max-width: 600px; margin: 0 auto;">
        @csrf
        <div style="display: grid; gap: 1.5rem;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    Category Name *
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       style="width: 100%; padding: 0.75rem; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary);"
                       placeholder="e.g., Electronics, Clothing, Food">
                @error('name')
                    <div style="color: var(--accent-danger); margin-top: 0.5rem; font-size: 0.875rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                    Description
                </label>
                <textarea name="description" rows="4"
                          style="width: 100%; padding: 0.75rem; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary); resize: vertical;"
                          placeholder="Optional description for this category">{{ old('description') }}</textarea>
            </div>

            <div>
                <button type="submit"
                        style="background: var(--accent-primary); color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    Create Category
                </button>
            </div>
        </div>
    </form>
</section>
@endsection
