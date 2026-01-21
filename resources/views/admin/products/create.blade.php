@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <h1 style="color: var(--text-primary); margin-bottom: 30px; font-size: 2rem;">Tambah Produk</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Kategori -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Kategori</label>
            <select name="category_id" required
                    style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Nama Produk -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">
            @error('name')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3"
                      style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">{{ old('description') }}</textarea>
            @error('description')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Harga -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" required
                   style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">
            @error('price')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Stok -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Stok</label>
            <input type="number" name="stock" value="{{ old('stock') }}" min="0" required
                   style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">
            @error('stock')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gambar Produk -->
        <div style="margin-bottom: 20px;">
            <label style="color: var(--text-secondary); display: block; margin-bottom: 8px; font-weight: 500;">Gambar Produk (Opsional)</label>
            <input type="file" name="image" accept="image/*"
                   style="background: #222; border: 1px solid #444; color: var(--text-primary); padding: 10px 15px; border-radius: 6px; width: 100%;">
            <small style="color: #888; font-size: 0.875rem; display: block; margin-top: 5px;">Format: JPEG, PNG, JPG, GIF, WEBP. Maksimal 2MB</small>
            @error('image')
                <div style="color: #ef4444; font-size: 0.875rem; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 10px;">
            <button type="submit"
                    style="background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.products.index') }}"
               style="background: #444; color: #ccc; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; cursor: pointer;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
