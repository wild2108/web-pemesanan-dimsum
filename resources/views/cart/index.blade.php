
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
            <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>

        <a href="{{ route('home') }}" class="btn btn-outline-warning">
            Kembali ke Menu
        </a>
    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('cart.index') }}" class="btn btn-outline-warning">
    🛒 Keranjang
</a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($items->isEmpty())

        <div class="text-center bg-white rounded-4 p-5 shadow-sm">
            <div style="font-size: 80px;">🛒</div>

            <h4>Keranjang kamu masih kosong</h4>

            <p class="text-muted">
                Yuk, pilih dimsum favorit kamu!
            </p>

            <a href="{{ route('products.index') }}" class="btn btn-order">
                Lihat Menu Dimsum
            </a>
        </div>

    @else

        <div class="row g-4">

            <div class="col-lg-8">

                @foreach ($items as $item)

                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body">

                            <div class="row align-items-center g-3">

                                <div class="col-3">
                                    @if ($item['product']->image)
                                        <img
                                            src="{{ asset('storage/' . $item['product']->image) }}"
                                            class="cart-image"
                                            alt="{{ $item['product']->name }}"
                                        >
                                    @else
                                        <div class="cart-placeholder">
                                            🥟
                                        </div>
                                    @endif
                                </div>

                                <div class="col-9 col-md-5">

                                    <h5 class="fw-bold">
                                        {{ $item['product']->name }}
                                    </h5>

                                    <p class="text-muted mb-1">
                                        Rp {{ number_format($item['product']->price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-warning fw-bold mb-0">
                                        Subtotal:
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </p>

                                </div>

                                <div class="col-md-4">

                                    <form
                                        action="{{ route('cart.update', $item['product']->id) }}"
                                        method="POST"
                                        class="d-flex gap-2 mb-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="{{ $item['product']->stock }}"
                                            value="{{ $item['quantity'] }}"
                                            class="form-control"
                                            required
                                        >

                                        <button class="btn btn-outline-warning">
                                            Update
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('cart.remove', $item['product']->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <form
    action="{{ route('cart.remove', $item['product']->id) }}"
    method="POST"
    class="form-delete"
>
                                        <button class="btn btn-outline-danger btn-sm w-100">
                                            Hapus Produk
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Ringkasan Pesanan
                        </h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Harga</span>

                            <strong class="text-warning">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <hr>

                        
<a href="{{ route('checkout.index') }}"
   class="btn btn-order w-100">
    Lanjut Checkout
</a>


                    </div>
                </div>

            </div>

        </div>

    @endif

</div>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
