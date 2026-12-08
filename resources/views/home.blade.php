<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dimsum Klawing | Dimsum Lezat Setiap Hari</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fffaf5;
            color: #2b2118;
        }

        .navbar {
            background: #fffaf5;
            padding: 18px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: #a83220;
        }

        .navbar-brand span {
            color: #f0a202;
        }

        .nav-link {
            font-weight: 500;
            color: #44352b;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: #a83220;
        }

        .btn-dimsum {
            background: #a83220;
            color: white;
            border-radius: 30px;
            padding: 12px 28px;
            font-weight: 600;
            border: none;
            transition: .3s;
        }

        .btn-dimsum:hover {
            background: #852718;
            color: white;
            transform: translateY(-2px);
        }

        .hero {
            padding: 80px 0;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-block;
            background: #fff0d5;
            color: #a83220;
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 65px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #a83220;
        }

        .hero p {
            color: #77685d;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .hero-image {
            width: 100%;
            max-width: 520px;
            height: 440px;
            object-fit: cover;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(168, 50, 32, .15);
        }

        .section-title {
            font-size: 36px;
            font-weight: 800;
        }

        .section-subtitle {
            color: #77685d;
        }

        .feature-section {
            background: white;
            padding: 65px 0;
        }

        .feature-card {
            padding: 30px 20px;
            border-radius: 20px;
            background: #fffaf5;
            height: 100%;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .06);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #77685d;
            font-size: 14px;
            line-height: 1.8;
        }

        .favorite-section {
            padding: 75px 0;
        }

        .favorite-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .05);
            height: 100%;
        }

        .favorite-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .favorite-card .card-body {
            padding: 22px;
        }

        .favorite-card h5 {
            font-weight: 700;
        }

        .favorite-card p {
            color: #77685d;
            font-size: 14px;
        }

        .cta-section {
            padding: 70px 0;
        }

        .cta-box {
            background: #a83220;
            border-radius: 30px;
            padding: 60px 30px;
            color: white;
        }

        .cta-box h2 {
            font-size: 38px;
            font-weight: 800;
        }

        .btn-light-dimsum {
            background: white;
            color: #a83220;
            padding: 13px 30px;
            border-radius: 30px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        footer {
            background: #2b2118;
            color: white;
            padding: 35px 0;
        }

        footer p {
            color: #c9bdb3;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 45px 0;
            }

            .hero-image {
                height: 300px;
                margin-top: 35px;
            }

            .section-title {
                font-size: 28px;
            }

            .cta-box h2 {
                font-size: 28px;
            }
        }

        .favorite-card img {
    width: 100%;
    height: 250px;
    object-fit: contain;
    padding: 15px;
    background: #fffaf5;
}
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">


    <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">Menu Dimsum</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tracking.index') }}">Lacak Pesanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart.index') }}">Keranjang</a>
                </li>

            </ul>

        </div>
    </div>
</nav>

{{-- HERO SECTION --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="hero-badge">
                    🥢 Dimsum Lezat, Dibuat dengan Cinta
                </span>

                <h1>
                    Nikmati Kelezatan
                    <span>Dimsum</span>
                    Setiap Hari!
                </h1>

                <p>
                    Rasakan dimsum dengan cita rasa istimewa, tekstur lembut,
                    dan pilihan menu yang menggugah selera.
                    Pesan favoritmu dengan mudah melalui Dimsum Maknyus.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ route('products.index') }}"
                       class="btn btn-dimsum">
                        🍽️ Pesan Sekarang
                    </a>

                    <a href="{{ route('tracking.index') }}"
                       class="btn btn-outline-danger rounded-pill px-4 py-3 fw-semibold">
                        Lacak Pesanan
                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <img
    src="{{ asset('images/banner-dimsum.jpg') }}"
    alt="Dimsum Maknyus"
    class="hero-image"
>

            </div>

        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="feature-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Kenapa Dimsum Maknyus?</h2>
            <p class="section-subtitle">
                Kualitas dan rasa adalah prioritas kami.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">🥟</div>
                    <h5>Rasa Istimewa</h5>
                    <p>
                        Dimsum dengan cita rasa lezat dan bahan pilihan
                        untuk pengalaman makan yang menyenangkan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">🛒</div>
                    <h5>Pemesanan Mudah</h5>
                    <p>
                        Pilih menu, masukkan keranjang, dan lakukan
                        pemesanan dengan praktis melalui website.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">📦</div>
                    <h5>Lacak Pesanan</h5>
                    <p>
                        Pantau status pesananmu dengan fitur
                        pelacakan pesanan yang tersedia.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- GALLERY DIMSUM --}}
<section class="favorite-section" id="gallery">
    <div class="container">

        <div class="text-center mb-5">
            <span class="hero-badge">📸 Gallery</span>

            <h2 class="section-title mt-3">
                Gallery Dimsum Maknyus
            </h2>

            <p class="section-subtitle">
                Lihat kelezatan dimsum pilihan kami.
            </p>
        </div>

        <div class="row g-4">

            {{-- FOTO 1 --}}
            <div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/ayam.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>

            {{-- FOTO 2 --}}
            <div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/udang.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>

            {{-- FOTO 3 --}}
            <div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/keju.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>

            <div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/cumi.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>
<div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/crabstick.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>
<div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/beef.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>
<div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/jamur.png') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>
<div class="col-md-4">
                <div class="favorite-card">
                    <img
    src="{{ asset('images/mix.webp') }}"
    alt="Dimsum Siomay"
    loading="lazy"
>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}"
               class="btn btn-dimsum">
                🍽️ Lihat Menu Dimsum
            </a>
        </div>

    </div>
</section>


{{-- CTA --}}
<section class="cta-section">
    <div class="container">

        <div class="cta-box text-center">

            <h2>Sudah Siap Menikmati Dimsum?</h2>

            <p class="my-4">
                Pesan sekarang dan temukan menu favoritmu!
            </p>

            <a href="{{ route('products.index') }}"
               class="btn-light-dimsum">
                Mulai Pesan Sekarang
            </a>

        </div>

    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container text-center">

        <h5 class="fw-bold mb-3">
            Dimsum Maknyus.
        </h5>

        <p>
            © {{ date('Y') }} Dimsum Maknyus. Semua Hak Dilindungi.
        </p>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>