<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #fffaf5;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
        }

        .brand {
            color: #e85d04;
            font-weight: bold;
            font-size: 25px;
        }

        .detail-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px #00000010;
        }

        .detail-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .product-name {
            color: #431407;
            font-weight: bold;
        }

        .product-price {
            color: #ea580c;
            font-weight: bold;
            font-size: 28px;
        }

        .btn-order {
            background: #ea580c;
            color: white;
            border-radius: 10px;
        }

        .btn-order:hover {
            background: #c2410c;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('products.index') }}">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>
        </a>

        <a href="{{ route('cart.index') }}"
           class="btn btn-outline-warning">
            🛒 Keranjang
        </a>
    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('products.index') }}"
       class="btn btn-outline-secondary mb-4">
        ← Kembali ke Menu
    </a>

    <div class="detail-card">
        <div class="row g-0">

            <div class="col-md-6">

                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="detail-image"
                    >
                @else
                    <div class="detail-image d-flex align-items-center justify-content-center"
                         style="background:#ffedd5;font-size:150px;">
                        🥟
                    </div>
                @endif

            </div>

            <div class="col-md-6">
                <div class="p-4 p-md-5">

                    <span class="badge bg-warning text-dark mb-3">
                        {{ $product->category->name ?? 'Dimsum' }}
                    </span>

                    <h1 class="product-name">
                        {{ $product->name }}
                    </h1>

                    <div class="product-price my-3">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <p class="text-muted">
                        {{ $product->description }}
                    </p>

                    <p>
                        <strong>Stok tersedia:</strong>
                        {{ $product->stock }}
                    </p>

                    @if ($product->is_available && $product->stock > 0)

                        <form action="{{ route('cart.add', $product->id) }}"
                              method="POST">

                            @csrf

                            <label for="quantity" class="form-label">
                                Jumlah Pesanan
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                class="form-control mb-3"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                                required
                            >

                            <button type="submit"
                                    class="btn btn-order btn-lg w-100">
                                🛒 Pesan Sekarang
                            </button>

                        </form>

                    @else

                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            Stok Habis
                        </button>

                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

<footer class="text-center py-4 bg-white">
    <p class="text-muted mb-0">
        &copy; 2026 Dimsum Maknyus. Wildanun Maknun.
    </p>
</footer>

</body>
</html>