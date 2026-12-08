
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok - Dimsum Maknyus</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7ed;
            padding: 30px;
            color: #333;
        }

        .stock-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        h1 {
            color: #c2410c;
            margin-bottom: 8px;
        }

        .description {
            color: #777;
            margin-bottom: 25px;
        }

        .product-name {
            background: #fff7ed;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .product-name strong {
            display: block;
            font-size: 18px;
        }

        .current-stock {
            color: #c2410c;
            font-weight: 600;
            margin-top: 5px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-save {
            background: #ea580c;
            color: white;
        }

        .btn-back {
            background: #f3f4f6;
            color: #333;
        }
    </style>
</head>
<body>

<div class="stock-container">

    <h1>📦 Kelola Stok</h1>
    <p class="description">Atur jumlah stok produk Dimsum Klawing.</p>

    <div class="product-name">
        <strong>{{ $produk->name }}</strong>
        <div class="current-stock">
            Stok saat ini: {{ $produk->stock }} pcs
        </div>
    </div>

    <form action="{{ route('admin.products.stock.update', $produk->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <label for="stock">Jumlah Stok Baru</label>

        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            value="{{ old('stock', $produk->stock) }}"
            required
        >

        @error('stock')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="buttons">
            <a href="{{ route('admin.products.index') }}" class="btn btn-back">
                Kembali
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Stok
            </button>
        </div>
    </form>

</div>

</body>
</html>
