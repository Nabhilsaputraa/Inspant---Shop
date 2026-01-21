@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1 style="color: var(--text-primary); margin-bottom: 30px; font-size: 2rem;">Produk</h1>

    <!-- Tambah Produk -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('products.create') }}" 
           style="background: var(--accent-primary); color: white; padding: 8px 16px; border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Table Produk -->
    <div style="overflow-x:auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #111; border-radius: 8px; overflow: hidden;">
            <thead>
                <tr>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">No</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Gambar</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Nama Produk</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Kategori</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Harga</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Stok</th>
                    <th style="background: #222; color: var(--text-primary); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #333;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                <tr style="border-bottom: 1px solid #333;">
                    <td style="padding: 15px; color: var(--text-secondary); vertical-align: middle;">{{ $index + 1 }}</td>

                    <!-- Gambar -->
                    <td style="padding: 15px; vertical-align: middle;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                        @else
                            <div style="width: 60px; height: 60px; background: #222; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #666;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>

                    <!-- Nama Produk & Deskripsi -->
                    <td style="padding: 15px; color: var(--text-secondary); vertical-align: middle;">
                        <strong>{{ $product->name }}</strong>
                        @if($product->description)
                            <br>
                            <small style="color: #888;">{{ Str::limit($product->description, 50) }}</small>
                        @endif
                    </td>

                    <td style="padding: 15px; color: var(--text-secondary); vertical-align: middle;">{{ $product->category->name }}</td>
                    <td style="padding: 15px; color: var(--text-secondary); vertical-align: middle;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <!-- Stok -->
                    <td style="padding: 15px; vertical-align: middle;">
                        <span style="color: {{ $product->stock == 0 ? '#ef4444' : ($product->stock < 10 ? '#f59e0b' : '#10b981') }}; font-weight: 600;">
                            {{ $product->stock }}
                        </span>
                    </td>

                    <!-- Aksi -->
                    <td style="padding: 15px; vertical-align: middle;">
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('products.edit', $product->id) }}"
                               style="background: #f59e0b; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; cursor: pointer;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin menghapus produk ini?')"
                                        style="background: #ef4444; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $products->links() }}
    </div>
</div>

<!-- Font Awesome untuk icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
