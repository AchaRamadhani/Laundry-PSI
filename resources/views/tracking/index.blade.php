<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Lacak status cucian G'Laundry menggunakan token tracking.">
    <title>Tracking Cucian | G'Laundry</title>
    <link rel="icon" href="{{ asset('images/logo-g-laundry.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/typography.css') }}?v={{ filemtime(public_path('css/typography.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/tracking.css') }}?v={{ filemtime(public_path('css/tracking.css')) }}">
    <script src="{{ asset('js/localized-validation.js') }}?v={{ filemtime(public_path('js/localized-validation.js')) }}" defer></script>
    <script src="{{ asset('js/whatsapp-device-links.js') }}?v={{ filemtime(public_path('js/whatsapp-device-links.js')) }}" defer></script>
</head>
<body class="tracking-body">
    <div class="site-frame tracking-frame" id="tracking-page">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}" aria-label="G'Laundry, beranda">
                <img src="{{ asset('images/logo-g-laundry.png') }}" alt="G'Laundry">
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka navigasi">
                <x-icons.ui name="bars-3" variant="outline" />
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#beranda">Beranda</a>
                <a class="active" href="{{ route('tracking') }}" aria-current="page">Tracking Cucian</a>
                <a href="{{ route('layanan.index') }}">Layanan</a>
                <a href="{{ route('kontak.index') }}">Kontak</a>
            </nav>

            <a class="admin-button" href="{{ route('login') }}">
                <x-icons.ui name="lock-closed" variant="solid" />
                Login Admin
            </a>
        </header>

        <main class="tracking-page-main">
            <div class="tracking-page-grid">
                <section class="tracking-left-column" aria-labelledby="tracking-page-title">
                    <div class="tracking-page-intro">
                        <h1 id="tracking-page-title">Tracking <span>Cucian</span></h1>
                        <p>Lacak status cucian Anda secara real-time hanya dengan token tracking.</p>
                        <img class="tracking-page-hero-image" src="{{ asset('images/laundry-hero.png') }}" alt="Handuk bersih, keranjang laundry, dan deterjen">
                    </div>

                    <section class="tracking-detail-card" aria-live="polite" aria-label="Hasil tracking cucian">
                        <h2>Hasil Tracking</h2>
                        @if ($transaksi)
                            @php
                                $detailTransaksi = $transaksi->detailTransaksi;
                                $namaLayanan = $detailTransaksi
                                    ->map(fn ($detail) => $detail->paketLaundry?->nama_paket)
                                    ->filter()
                                    ->unique()
                                    ->implode(', ');
                                $beratQty = $detailTransaksi
                                    ->groupBy(fn ($detail) => \App\Support\LaundryOptions::unitForPackage($detail->paketLaundry?->nama_paket, $detail->paketLaundry?->kategori))
                                    ->map(fn ($details, $unit) => number_format((float) $details->sum('berat_qty'), $unit === 'pcs' ? 0 : 2, ',', '.').' '.$unit)
                                    ->implode(', ');
                                $statusLabel = $stages[$currentKey] ?? ucfirst($transaksi->status_cucian);
                            @endphp
                            <div class="tracking-result-layout">
                                <dl class="tracking-receipt-details">
                                    <div><dt>No. Nota</dt><dd>{{ $transaksi->no_nota }}</dd></div>
                                    <div><dt>Nama Pelanggan</dt><dd class="tracking-customer-name">{{ $transaksi->pelanggan?->nama_pelanggan ?? '—' }}</dd></div>
                                    <div><dt>Layanan</dt><dd>{{ $namaLayanan !== '' ? $namaLayanan : '—' }}</dd></div>
                                    <div><dt>Berat / Qty</dt><dd>{{ $beratQty !== '' ? $beratQty : '—' }}</dd></div>
                                    <div><dt>Tanggal Masuk</dt><dd>{{ \App\Support\LaundryDateFormatter::format($transaksi->tanggal_masuk) }}</dd></div>
                                    <div><dt>Estimasi Selesai</dt><dd>{{ \App\Support\LaundryDateFormatter::format($transaksi->estimasi_selesai) }}</dd></div>
                                    <div><dt>Status saat ini</dt><dd class="tracking-current-status">{{ $statusLabel }}</dd></div>
                                </dl>

                                <div class="tracking-progress" aria-label="Tahapan cucian">
                                    @foreach ($stages as $key => $label)
                                        @php
                                            $stageIndex = $loop->index;
                                            $stageRequired = in_array($key, $applicableStages, true);
                                            $stageSkipped = ! $stageRequired;
                                            $stageDone = $stageRequired && $currentIndex >= $stageIndex;
                                        @endphp
                                        <div class="tracking-progress-step {{ $stageDone ? 'is-done' : '' }} {{ $currentIndex === $stageIndex ? 'is-current' : '' }} {{ $stageSkipped ? 'is-skipped' : '' }}">
                                            <span class="tracking-stage-icon">@include('tracking.partials.status-icon', ['key' => $key])</span>
                                            <small>{{ $label }}</small>
                                            @if ($stageSkipped)<span class="tracking-stage-note">Layanan ini tidak memerlukan tahapan ini</span>@endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @elseif ($tokenTracking !== '')
                            <div class="tracking-empty-result tracking-not-found">
                                <span class="tracking-empty-icon tracking-empty-icon--error" aria-hidden="true"><x-icons.ui name="information-circle" variant="outline" /></span>
                                <div><strong>Token tracking tidak ditemukan</strong><p>Pastikan token tracking yang dimasukkan sudah benar.</p></div>
                            </div>
                        @else
                            <div class="tracking-empty-result">
                                <span class="tracking-empty-icon" aria-hidden="true"><x-icons.ui name="information-circle" variant="outline" /></span>
                                <div><strong>Detail cucian akan tampil di sini</strong><p>Masukkan token tracking untuk melihat ringkasan transaksi dan progres cucian.</p></div>
                            </div>
                        @endif
                    </section>
                </section>

                <section class="tracking-right-column" aria-label="Cari cucian dan riwayat status">
                    <section class="tracking-search-card" aria-labelledby="tracking-search-title">
                        <h2 id="tracking-search-title">Masukkan Token Tracking</h2>
                        <p>Gunakan token tracking yang diberikan bersama informasi transaksi Anda.</p>
                        <form class="tracking-search-form" action="{{ route('tracking') }}" method="GET">
                            <label class="sr-only" for="tracking-token">Token tracking</label>
                            <div class="input-wrap">
                                <x-icons.ui name="document-text" variant="outline" />
                                <input id="tracking-token" name="token_tracking" type="text" value="{{ $tokenTracking }}" placeholder="Masukkan token tracking" autocomplete="off" maxlength="20" aria-describedby="tracking-token-error" @if ($tokenValidationError) aria-invalid="true" @endif>
                                @if ($tokenTracking !== '')
                                    <a class="tracking-token-clear" href="{{ route('tracking') }}" aria-label="Hapus token dan mulai pencarian baru" title="Hapus token">
                                        <x-icons.ui name="x-mark" variant="outline" />
                                    </a>
                                @endif
                            </div>
                            <p class="form-error tracking-token-error" id="tracking-token-error" role="alert" @if (! $tokenValidationError) hidden @endif>{{ $tokenValidationError }}</p>
                            <button class="check-button" type="submit">
                                <x-icons.ui name="magnifying-glass" variant="outline" />
                                Cek Status
                            </button>
                        </form>
                        <a class="tracking-whatsapp-button" href="{{ $customerWhatsappUrl }}" target="_blank" rel="noopener noreferrer" data-whatsapp-choice>
                            <x-icons.whatsapp />
                            Hubungi Admin WhatsApp
                        </a>
                    </section>

                    <section class="tracking-history-card" aria-labelledby="tracking-history-title" aria-live="polite">
                        <div class="tracking-history-heading">
                            <h2 id="tracking-history-title">Riwayat Status</h2>
                            @if ($transaksi)
                                <span>{{ $transaksi->no_nota }}</span>
                            @endif
                        </div>
                        @if ($tokenTracking !== '' && ! $transaksi)
                            <p class="tracking-history-message">Riwayat belum tersedia karena token tracking tidak ditemukan.</p>
                        @elseif ($tokenTracking === '')
                            <p class="tracking-history-message">Riwayat status aktual akan tampil setelah token tracking ditemukan.</p>
                        @endif
                        <ol class="tracking-history-list">
                            @foreach ($stages as $key => $label)
                                @php
                                    $stageIndex = $loop->index;
                                    $stageRequired = $transaksi && in_array($key, $applicableStages, true);
                                    $stageSkipped = $transaksi && ! $stageRequired;
                                    $stageDone = $stageRequired && $currentIndex >= $stageIndex;
                                @endphp
                                <li class="tracking-history-item {{ $stageDone ? 'is-done' : '' }} {{ $currentIndex === $stageIndex && $transaksi ? 'is-current' : '' }} {{ $stageSkipped ? 'is-skipped' : '' }}">
                                    <span class="tracking-history-icon">@include('tracking.partials.status-icon', ['key' => $key])</span>
                                    <span class="tracking-history-label">{{ $label }}</span>
                                    @if ($stageSkipped)
                                        <span class="tracking-stage-skipped">Layanan ini tidak memerlukan tahapan ini</span>
                                    @else
                                        <time>{{ $historyByStage[$key] ?? '—' }}</time>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </section>
                </section>
            </div>

        </main>

        @include('partials.public-footer')
    </div>

    <script>
        const trackingMenuToggle = document.querySelector('.menu-toggle');
        const trackingPrimaryNav = document.querySelector('.primary-nav');
        const trackingSearchForm = document.querySelector('.tracking-search-form');
        const trackingTokenInput = document.querySelector('#tracking-token');
        const trackingTokenError = document.querySelector('#tracking-token-error');

        trackingMenuToggle?.addEventListener('click', () => {
            const isOpen = trackingPrimaryNav.classList.toggle('is-open');
            trackingMenuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        const showTrackingTokenError = (message) => {
            if (trackingTokenError) {
                trackingTokenError.textContent = message;
                trackingTokenError.hidden = false;
            }
            trackingTokenInput?.setAttribute('aria-invalid', 'true');
        };

        const clearTrackingTokenError = () => {
            if (trackingTokenError) {
                trackingTokenError.textContent = '';
                trackingTokenError.hidden = true;
            }
            trackingTokenInput?.removeAttribute('aria-invalid');
        };

        trackingSearchForm?.addEventListener('submit', (event) => {
            const token = trackingTokenInput?.value.trim() || '';
            if (!token) {
                event.preventDefault();
                showTrackingTokenError('Token tracking wajib diisi.');
                trackingTokenInput?.focus();
                return;
            }

            if (!/^[a-z0-9]{20}$/i.test(token)) {
                event.preventDefault();
                showTrackingTokenError('Token tracking harus terdiri dari 20 karakter berupa huruf dan angka.');
                trackingTokenInput?.focus();
                return;
            }

            clearTrackingTokenError();
        });

        trackingTokenInput?.addEventListener('input', clearTrackingTokenError);
    </script>
</body>
</html>
