<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Selamat datang di {{ $laundryName }}, layanan laundry yang praktis dan terpercaya untuk pakaian Anda.">
    <title>{{ $laundryName }} | Selamat Datang</title>
    <link rel="icon" href="{{ asset('images/logo-g-laundry.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/typography.css') }}?v={{ filemtime(public_path('css/typography.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    <script src="{{ asset('js/localized-validation.js') }}?v={{ filemtime(public_path('js/localized-validation.js')) }}" defer></script>
    <script src="{{ asset('js/whatsapp-device-links.js') }}?v={{ filemtime(public_path('js/whatsapp-device-links.js')) }}" defer></script>
</head>
<body>
    <div class="site-frame">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $laundryName }}, beranda">
                <img src="{{ asset('images/logo-g-laundry.png') }}" alt="{{ $laundryName }}">
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka navigasi">
                <x-icons.ui name="bars-3" variant="outline" />
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a class="active" href="{{ route('home') }}" aria-current="page">Beranda</a>
                <a href="{{ route('tracking') }}">Tracking Cucian</a>
                <a href="{{ route('layanan.index') }}">Layanan</a>
                <a href="{{ route('kontak.index') }}">Kontak</a>
            </nav>

            <a class="admin-button" href="{{ route('login') }}">
                <x-icons.ui name="lock-closed" variant="solid" />
                Login Admin
            </a>
        </header>

        <main class="welcome-main">
            <section class="hero welcome-hero" id="beranda" aria-labelledby="hero-title">
                <div class="hero-copy welcome-hero-copy">
                    <div class="hero-text">
                        <p class="eyebrow">Laundry bersih, rapi, dan wangi</p>
                        <h1 id="hero-title">Selamat Datang di <span>{{ $laundryName }}</span></h1>
                        <p class="hero-description">Kami merawat pakaian harian Anda dengan teliti agar bersih, nyaman, dan siap dipakai kembali.</p>
                        <div class="welcome-actions">
                            <a class="welcome-primary" href="{{ route('layanan.index') }}">Lihat Layanan</a>
                            <a class="welcome-secondary" href="{{ route('tracking') }}">Lacak Cucian</a>
                            <a class="welcome-contact" href="{{ route('kontak.index') }}"><x-icons.whatsapp /> Hubungi Admin</a>
                        </div>
                    </div>
                </div>
                <img class="hero-image" src="{{ asset('images/laundry-hero.png') }}" alt="Handuk bersih, keranjang laundry, dan deterjen">
            </section>

            <section class="home-guide-section" id="alur-pelayanan" aria-labelledby="home-guide-title">
                <header class="home-guide-heading">
                    <span class="section-eyebrow">Alur Pelayanan</span>
                    <h2 id="home-guide-title">Tahapan layanan G'Laundry</h2>
                    <p>Alur singkat dari menyerahkan cucian sampai siap diambil.</p>
                </header>
                <div class="home-guide-grid">
                    <article class="home-guide-step">
                        <span class="home-guide-number">1</span>
                        <span class="home-guide-icon" aria-hidden="true"><x-icons.ui name="clipboard-document-list" variant="solid" /></span>
                        <h3>Serahkan Cucian</h3>
                        <p>Pilih layanan dan serahkan cucian kepada admin untuk diinput datanya.</p>
                    </article>
                    <article class="home-guide-step">
                        <span class="home-guide-number">2</span>
                        <span class="home-guide-icon" aria-hidden="true"><x-icons.ui name="document-text" variant="solid" /></span>
                        <h3>Simpan Nota Digital</h3>
                        <p>Nota diberikan admin melalui WhatsApp Anda yang juga berisi token tracking yang dapat digunakan untuk melihat perkembangan cucian Anda.</p>
                    </article>
                    <article class="home-guide-step">
                        <span class="home-guide-number">3</span>
                        <span class="home-guide-icon" aria-hidden="true">@include('layanan.partials.icon', ['icon' => 'washer'])</span>
                        <h3>Pantau Proses</h3>
                        <p>Masukkan token pada halaman Tracking Cucian untuk melihat status terbaru.</p>
                    </article>
                    <article class="home-guide-step">
                        <span class="home-guide-number">4</span>
                        <span class="home-guide-icon" aria-hidden="true"><x-icons.ui name="shopping-bag" variant="solid" /></span>
                        <h3>Ambil Cucian</h3>
                        <p>Datang ke laundry saat WhatsApp Anda menerima notifikasi status cucian sudah selesai.</p>
                    </article>
                </div>
            </section>
        </main>

        @include('partials.public-footer')
    </div>

    <script>
        const menuButton = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.primary-nav');
        menuButton?.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuButton?.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('is-open');
            });
        });

    </script>
</body>
</html>
