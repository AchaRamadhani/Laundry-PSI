<x-layouts::app :title="'Transaksi'">
    @php
        $filterStatus = \App\Support\LaundryOptions::STATUSES;
        $donutGradient = $totalStatus
            ? 'conic-gradient(' . $statusRingkasan->map(fn ($item) => $item->warna . ' ' . number_format($item->mulai, 2, '.', '') . 'deg ' . number_format($item->akhir, 2, '.', '') . 'deg')->implode(', ') . ')'
            : 'conic-gradient(#e9edf3 0deg 360deg)';
    @endphp

    <div class="transaksi-page">
        <section class="transaksi-heading">
            <div>
                <h1>Transaksi</h1>
                <p>Lihat riwayat transaksi dan nota pelanggan dengan rapi</p>
                <div class="transaksi-note">
                    <x-icons.ui name="information-circle" variant="solid" />
                    Nota digital dibuat otomatis saat data cucian disimpan. Kirim ulang nota akan membuka WhatsApp dengan pesan nota yang sudah terisi otomatis.
                </div>
            </div>
            <a class="transaksi-export-button" href="{{ route('transaksi.cetak', request()->query()) }}">
                <x-icons.ui name="document-text" variant="solid" />
                Ekspor Rekap
            </a>
        </section>

        @if (session('success'))<div class="cucian-alert success" role="status">{{ session('success') }}</div>@endif

        <section class="transaksi-metrics" aria-label="Ringkasan transaksi {{ $namaBulan[$bulan] }} {{ $tahun }}">
            <article class="transaksi-metric"><span class="transaksi-metric-icon green"><x-icons.ui name="shopping-bag" variant="solid" /></span><div><span>Total Transaksi</span><strong>{{ number_format($totalTransaksi, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
            <article class="transaksi-metric"><span class="transaksi-metric-icon blue"><x-icons.ui name="calendar-days" variant="solid" /></span><div><span>Transaksi Hari Ini</span><strong>{{ number_format($transaksiHariIni, 0, ',', '.') }}</strong><small>
                @if ($bulan === now()->month && $tahun === now()->year)
                    {{ $transaksiHariIni > 0 ? 'Transaksi masuk' : 'Belum ada hari ini' }}
                @else
                    Hari ini di luar periode
                @endif
            </small></div></article>
            <article class="transaksi-metric"><span class="transaksi-metric-icon orange"><x-icons.ui name="clock" variant="solid" /></span><div><span>Belum Selesai</span><strong>{{ number_format($belumSelesai, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
            <article class="transaksi-metric"><span class="transaksi-metric-icon green"><x-icons.ui name="check-circle" variant="solid" /></span><div><span>Selesai / Diambil</span><strong>{{ number_format($selesai, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
        </section>

        <section class="transaksi-content-grid">
            <article class="cucian-panel transaksi-table-panel" id="transaksi-list">
                <form class="transaksi-filters" action="{{ route('transaksi.index') }}" method="GET">
                    <label class="transaksi-search-field"><x-icons.ui name="magnifying-glass" variant="outline" /><input type="search" name="search" value="{{ $search }}" placeholder="Cari No Nota atau nama pelanggan..." aria-label="Cari transaksi"></label>
                    <label class="sr-only" for="transaksi-status-filter">Semua status</label>
                    <select id="transaksi-status-filter" name="status"><option value="">Semua Status</option>@foreach ($filterStatus as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach</select>
                    <label class="sr-only" for="transaksi-layanan-filter">Semua layanan</label>
                    <select id="transaksi-layanan-filter" name="layanan"><option value="">Semua Layanan</option>@foreach (\App\Support\LaundryOptions::SERVICES as $serviceKey => $service)<option value="{{ $serviceKey }}" @selected((string) $paketId === $serviceKey)>{{ $service['nama'] }}</option>@endforeach</select>
                    <label class="transaksi-month-field"><x-icons.ui name="calendar-days" variant="outline" /><select name="bulan" aria-label="Pilih bulan">@foreach ($namaBulan as $nomor => $nama)<option value="{{ $nomor }}" @selected((int) $bulan === (int) $nomor)>{{ $nama }}</option>@endforeach</select></label>
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button class="transaksi-filter-button" type="submit"><x-icons.ui name="funnel" variant="solid" />Filter</button>
                </form>
                <a class="transaksi-reset" href="{{ route('transaksi.index') }}"><x-icons.ui name="arrow-path" variant="outline" />Reset Filter</a>

                <div class="cucian-table-scroll transaksi-table-scroll">
                    <table class="transaksi-table">
                        <thead><tr><th>No.</th><th>No. Nota</th><th>Pelanggan</th><th>Layanan</th><th>Berat/Qty</th><th>Tgl Masuk</th><th>Estimasi Selesai</th><th>Total Harga</th><th>Status Cucian</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($transaksi as $index => $item)
                                @php
                                    $statusKey = strtolower($item->status_cucian);
                                    $statusColor = match ($statusKey) {
                                        'antrean', 'antrian' => '#62b5f7',
                                        'proses', 'diproses' => '#ff9f1c',
                                        'dicuci' => '#3588ef',
                                        'dikeringkan', 'pengeringan' => '#20b7bd',
                                        'disetrika' => '#f5a11b',
                                        'selesai' => '#7552e8',
                                        'diambil' => '#55b85f',
                                        default => '#9aa4b4',
                                    };
                                    $statusText = match ($statusKey) {
                                        'antrean', 'antrian' => 'Antrean',
                                        'proses', 'diproses' => 'Diproses',
                                        'dikeringkan', 'pengeringan' => 'Dikeringkan',
                                        default => $filterStatus[$statusKey] ?? ucfirst($statusKey),
                                    };
                                    $layananText = $item->detailTransaksi->map(fn ($detail) => $detail->paketLaundry?->nama_paket)->filter()->unique()->implode(', ');
                                    $jumlah = $item->detailTransaksi
                                        ->groupBy(fn ($detail) => \App\Support\LaundryOptions::unitForPackage($detail->paketLaundry?->nama_paket, $detail->paketLaundry?->kategori))
                                        ->map(fn ($details, $unit) => number_format((float) $details->sum('berat_qty'), $unit === 'pcs' ? 0 : 2, ',', '.').' '.$unit)
                                        ->implode(', ');
                                    $notaWhatsapp = \App\Support\WhatsAppNota::forTransaction($item);
                                @endphp
                                <tr>
                                    <td>{{ $transaksi->firstItem() + $index }}</td>
                                    <td class="transaksi-nota">{{ $item->no_nota }}</td>
                                    <td>{{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan dihapus' }}</td>
                                    <td class="transaksi-service" title="{{ $layananText }}">{{ $layananText ?: '—' }}</td>
                                    <td>{{ $jumlah ?: '—' }}</td>
                                    <td>{{ \App\Support\LaundryDateFormatter::formatDateTime($item->tanggal_masuk, $item->created_at) }}</td>
                                    <td>{{ \App\Support\LaundryDateFormatter::format($item->estimasi_selesai) }}</td>
                                    <td class="transaksi-price">Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}</td>
                                    <td><span class="cucian-status" style="--status-color: {{ $statusColor }}">{{ $statusText }}</span></td>
                                    <td>
                                        <div class="transaksi-row-actions">
                                            <a href="{{ route('cucian.show', $item->no_nota) }}" class="row-action view" aria-label="Lihat nota {{ $item->no_nota }}" title="Lihat nota"><x-icons.ui name="eye" variant="outline" /></a>
                                            @if ($notaWhatsapp)<a href="{{ $notaWhatsapp['url'] }}" target="_blank" rel="noopener noreferrer" class="row-action whatsapp" data-whatsapp-choice aria-label="Pilih cara mengirim ringkasan transaksi {{ $item->no_nota }}" title="Kirim ringkasan transaksi via WhatsApp"><x-icons.whatsapp /></a>@else<span class="row-action whatsapp disabled" title="Nomor telepon belum tersedia"><x-icons.whatsapp /></span>@endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="cucian-empty">Belum ada transaksi untuk filter yang dipilih.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin-pagination :paginator="$transaksi" label="transaksi" />
            </article>

            <aside class="transaksi-side-panels">
                <article class="cucian-panel transaksi-summary-panel">
                    <h2>Ringkasan Transaksi</h2>
                    <div class="transaksi-summary-stats">
                        <div class="transaksi-summary-stat"><span class="summary-stat-icon blue"><x-icons.ui name="calendar-days" variant="solid" /></span><div><small>Total Transaksi</small><strong>{{ number_format($totalTransaksi, 0, ',', '.') }} Transaksi</strong></div></div>
                        <div class="transaksi-summary-stat"><span class="summary-stat-icon green"><x-icons.ui name="wallet" variant="solid" /></span><div><small>Total Pendapatan</small><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></div></div>
                        <div class="transaksi-summary-stat"><span class="summary-stat-icon orange"><x-icons.ui name="chart-bar" variant="solid" /></span><div><small>Rata-rata per Transaksi</small><strong>Rp {{ number_format($rataRata, 0, ',', '.') }}</strong></div></div>
                    </div>
                    <div class="transaksi-status-mini">
                        <h3>Rekap Status</h3>
                        @forelse ($statusRingkasan as $item)
                            <div><span><i style="--status-color: {{ $item->warna }}"></i>{{ $item->label }}</span><small>{{ number_format($item->jumlah, 0, ',', '.') }} ({{ $totalStatus ? number_format(($item->jumlah / $totalStatus) * 100, 1, ',', '.') : '0,0' }}%)</small></div>
                        @empty
                            <p>Belum ada transaksi pada bulan ini.</p>
                        @endforelse
                    </div>
                </article>

                <article class="cucian-panel transaksi-activity-panel">
                    <div class="transaksi-activity-heading"><h2>Aktivitas Nota</h2><a href="{{ route('transaksi.aktivitas') }}">Lihat semua</a></div>
                    <div class="transaksi-activity-list">
                        @forelse ($aktivitas as $item)
                            <div class="transaksi-activity-item">
                                <span class="activity-icon note-icon"><x-icons.ui name="document-text" variant="solid" /></span>
                                <div><strong>Nota dibuat</strong><small>{{ $item->no_nota }} · {{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan dihapus' }}</small></div>
                                <time datetime="{{ $item->created_at?->toIso8601String() }}">{{ \App\Support\LaundryDateFormatter::format($item->created_at, true) }}</time>
                            </div>
                        @empty
                            <p class="cucian-activity-empty">Tidak ada aktivitas yang tercatat pada {{ $namaBulan[$bulan] }} {{ $tahun }}.</p>
                        @endforelse
                    </div>
                </article>
            </aside>
        </section>
    </div>
</x-layouts::app>
