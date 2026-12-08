<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - Dimsum Maknyus</title>

    <link rel="stylesheet" href="{{ asset('css/admin-product.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="product-page">
    <div class="product-container">

        <div class="product-header">
            <div>
                <h1>Tambah Produk Dimsum</h1>
                <p>Tambahkan produk baru ke katalog Dimsum Maknyus.</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="btn-back">
                ← Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data kamu:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="productForm"
              action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="product-card">

            @csrf

            <div class="form-section">
                <h3>Informasi Produk</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Dimsum Ayam"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kategori Produk</label>
                        <select name="category_id" required>
                            <option value="">Pilih kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Deskripsi Produk</label>
                        <textarea name="description"
                                  placeholder="Deskripsikan produk dimsum...">{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h3>Harga dan Stok</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price"
                               value="{{ old('price') }}"
                               min="0"
                               placeholder="15000"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Stok Produk</label>
                        <input type="number" name="stock"
                               value="{{ old('stock') }}"
                               min="0"
                               placeholder="50"
                               required>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h3>Foto Produk</h3>

                <div class="image-upload">
                    <p>Upload foto produk dimsum kamu</p>

                    <input type="file" name="image" id="image"
                           accept="image/jpeg,image/png,image/webp">

                    <img id="imagePreview"
                         class="image-preview"
                         src=""
                         alt="Preview foto"
                         style="display: none;">
                </div>
            </div>

            <div class="form-section">
                <div class="availability-box">
                    <input type="checkbox" name="is_available"
                           id="is_available" value="1"
                           {{ old('is_available') ? 'checked' : '' }}>

                    <label for="is_available">
                        Produk tersedia untuk dipesan
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.products.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" id="submitButton" class="btn-submit">
                    Simpan Produk
                </button>
            </div>

        </form>

    </div>
</div>

<script src="{{ asset('js/admin-product.js') }}"></script>

</body>
</html>
