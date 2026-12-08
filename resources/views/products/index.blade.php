
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimsum Maknyus | Pesan Dimsum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
       .hero {
    background: linear-gradient(120deg, #ffedd5 0%, #fff7ed 55%, #fed7aa 100%);
    padding: 65px 35px;
    border-radius: 25px;
    margin-top: 25px;
    overflow: hidden;
    position: relative;
}

.hero h1 {
    font-size: 45px;
    font-weight: 800;
    color: #9a3412;
    line-height: 1.2;
}

.hero p {
    color: #78350f;
    font-size: 18px;
    line-height: 1.7;
}

.hero-image {
    width: 100%;
    max-height: 330px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 12px 25px #9a341230;
}

.hero-badge {
    display: inline-block;
    background: #ffedd5;
    color: #c2410c;
    padding: 8px 16px;
    border-radius: 30px;
    font-weight: bold;
    margin-bottom: 15px;
}

.category-filter {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 30px;
}

.category-btn {
    border: 1px solid #ea580c;
    background: white;
    color: #ea580c;
    padding: 10px 22px;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}

.category-btn:hover,
.category-btn.active {
    background: #ea580c;
    color: white;
}
.product-image {
    position: relative;
}

.badge-best-seller {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #ea580c;
    color: white;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    z-index: 2;
}

.badge-stock {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    z-index: 2;
}

.badge-stock-limited {
    background: #fef3c7;
    color: #92400e;
}

.badge-stock-empty {
    background: #fee2e2;
    color: #991b1b;
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
    

    <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>
<a href="{{ route('tracking.index') }}"
   class="btn btn-outline-warning">
    📦 Lacak Pesanan
</a>
        <div class="ms-auto">
            <a href="{{ route('home') }}" class="btn btn-outline-warning">
                Beranda
            </a>
        </div>
    </div>
</nav>

    <section id="menu" class="py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Menu Dimsum Kami</h2>
            <p class="text-muted">
                Pilih menu favorit kamu
            </p>
        </div>
<div class="category-filter">

    <button class="category-btn active" data-category="all">
        Semua Menu
    </button>

    @foreach ($products->pluck('category.name')->filter()->unique() as $category)
        <button
            class="category-btn"
            data-category="{{ strtolower($category) }}"
        >
            {{ $category }}
        </button>
    @endforeach

</div>
<div class="row justify-content-center mb-4">
    <div class="col-md-6">
        <div class="input-group input-group-lg">
            <span class="input-group-text bg-white">🔍</span>

            <input
                type="text"
                id="searchProduct"
                class="form-control"
                placeholder="Cari dimsum favorit kamu..."
            >
        </div>
    </div>
</div>

        <div class="row g-4">

            @forelse ($products as $product)

                <div
    class="col-md-6 col-lg-4 product-item"
    data-category="{{ strtolower($product->category->name ?? 'dimsum') }}"
>
                    <div class="card product-card h-100">

                        <div class="product-image">
                            @if (str_contains(strtolower($product->name), 'mentai'))
    <span class="badge-best-seller">
        🔥 Best Seller
    </span>
@endif
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    style="width:100%;height:190px;object-fit:cover;"
                                >
                            @else
                                🥟
                            @endif
                        </div>

                        <div class="card-body p-4">

                            <span class="badge bg-warning text-dark mb-2">
                                {{ $product->category->name ?? 'Dimsum' }}
                            </span>
                            <h5 class="product-name">
    <a href="{{ route('products.show', $product->id) }}"
       class="text-decoration-none"
       style="color:inherit;">
        {{ $product->name }}
    </a>
</h5>
<a href="{{ route('products.show', $product->id) }}"
   class="btn btn-outline-warning btn-sm mb-3">
    Lihat Detail
</a>

                            <p class="text-muted">
                                {{ $product->description }}
                            </p>

                            <div class="product-price mb-3">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                           
<form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf

    <input type="hidden" name="quantity" value="1">

    <button type="submit" class="btn btn-order w-100">
        🛒 Pesan Sekarang
    </button>
</form>


                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center">
                    <p>Belum ada menu dimsum tersedia.</p>
                </div>

            @endforelse

        </div>
    </section>

</div>

<footer class="text-center py-4 bg-white mt-4">
    <p class="text-muted mb-0">
        &copy; 2026 Dimsum Maknyus. Wildanun Maknun.
    </p>
</footer>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
