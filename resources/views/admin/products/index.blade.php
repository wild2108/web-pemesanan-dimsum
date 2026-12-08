<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Dimsum Maknyus</title>

    <link rel="stylesheet" href="{{ asset('css/admin-product-index.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="product-page">

    <div class="page-header">
        <div>
            <span class="header-label">ADMIN PANEL</span>
            <h1>Kelola Produk</h1>
            <p>Kelola menu dimsum yang tersedia di Dimsum Maknyus.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn-add">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($products->count() > 0)

        <div class="product-summary">
            <div>
                <span class="summary-label">Total Produk</span>
                <h2>{{ $products->total() }}</h2>
            </div>

            <div class="summary-icon">🍽️</div>
        </div>

        <div class="product-card">

            <div class="table-header">
                <div>
                    <h2>Daftar Menu</h2>
                    <p>Daftar produk yang terdaftar di sistem.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="product-info">
                                        @if($product->image)
                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                class="product-image"
                                            >
                                        @else
                                            <div class="no-image">🍜</div>
                                        @endif

                                        <div class="product-detail">
                                            <strong>{{ $product->name }}</strong>
                                            <span>
                                                {{ Str::limit($product->description ?? 'Tidak ada deskripsi', 45) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ $product->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                <td class="price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="stock-badge {{ $product->stock <= 5 ? 'stock-low' : 'stock-normal' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                <td>
                                    @if($product->is_available)
                                        <span class="status-badge status-active">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="status-badge status-inactive">
                                            Tidak Tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

    <a
        href="{{ route('admin.products.edit', $product->id) }}"
        class="btn-edit"
    >
        Edit
    </a>

    <a
        href="{{ route('admin.products.stock', $product->id) }}"
        class="btn-stock"
    >
        Kelola Stok
    </a>

    <form
        action="{{ route('admin.products.destroy', $product->id) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit" class="btn-delete">
            Hapus
        </button>
    </form>

</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-container">
                {{ $products->links() }}
            </div>

        </div>

    @else

        <div class="empty-state">
            <div class="empty-icon">🍜</div>
            <h2>Belum Ada Produk</h2>
            <p>Mulai tambahkan produk dimsum ke dalam daftar menu.</p>

            <a href="{{ route('admin.products.create') }}" class="btn-add">
                + Tambah Produk
            </a>
        </div>

    @endif

</div>

</body>
</html>
