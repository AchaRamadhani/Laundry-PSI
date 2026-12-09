<x-layouts::app :title="'Segmentasi Pelanggan'">
    <div class="segmentasi-page">
        <section class="segmentasi-heading">
            <h1>Segmentasi Pelanggan</h1>
            <p>Kenali nilai dan aktivitas pelanggan melalui analisis Recency, Frequency, dan Monetary (RFM).</p>
        </section>

        <section class="segmentasi-metrics" aria-label="Ringkasan segmen pelanggan">
            <article class="segmentasi-metric"><span class="segment-icon blue"><x-icons.ui name="users" variant="solid" /></span><div><span>Total Pelanggan</span><strong>{{ number_format($jumlahPelanggan, 0, ',', '.') }}</strong><small>Orang</small></div></article>
            <article class="segmentasi-metric"><span class="segment-icon green"><x-icons.ui name="star" variant="solid" /></span><div><span>Pelanggan Loyal</span><strong>{{ number_format($pelangganLoyal, 0, ',', '.') }}</strong><small>Orang</small></div></article>
            <article class="segmentasi-metric"><span class="segment-icon orange"><x-icons.ui name="chart-bar" variant="solid" /></span><div><span>Pelanggan Potensial</span><strong>{{ number_format($pelangganPotensial, 0, ',', '.') }}</strong><small>Orang</small></div></article>
            <article class="segmentasi-metric"><span class="segment-icon red"><x-icons.ui name="bell-alert" variant="solid" /></span><div><span>Perlu Diaktifkan</span><strong>{{ number_format($pelangganKurangAktif, 0, ',', '.') }}</strong><small>Orang</small></div></article>
        </section>

        <section class="segment-groups-panel">
            <h2>Kelompok Segmentasi</h2>
            <div class="segment-groups">
                <article class="segment-group-card loyal">
                    <span class="segment-group-icon"><x-icons.ui name="star" variant="solid" /></span>
                    <div><h3>Loyal</h3><p>Skor R, F, dan M masing-masing 4–5: transaksi relatif baru, sering, dan bernilai tinggi.</p><strong>{{ number_format($pelangganLoyal, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
                <article class="segment-group-card potential">
                    <span class="segment-group-icon"><x-icons.ui name="chart-bar" variant="solid" /></span>
                    <div><h3>Potensial</h3><p>Skor R minimal 3 dan total skor RFM minimal 9, tetapi belum memenuhi kriteria Loyal.</p><strong>{{ number_format($pelangganPotensial, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
                <article class="segment-group-card inactive">
                    <span class="segment-group-icon"><x-icons.ui name="bell-alert" variant="solid" /></span>
                    <div><h3>Kurang Aktif</h3><p>Skor RFM belum masuk kelompok Loyal atau Potensial; perlu ditinjau untuk aktivasi.</p><strong>{{ number_format($pelangganKurangAktif, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
            </div>
        </section>

        <section class="segment-customer-panel">
            <div class="segment-table-heading">
                <div><h2>Pelanggan {{ $segmen ? ucfirst(str_replace('-', ' ', $segmen)) : 'Semua Segmen' }}</h2><p>Skor 1–5 berbasis kuintil pelanggan. R = kebaruan transaksi, F = jumlah transaksi, M = nilai transaksi; F dan M dihitung untuk 90 hari terakhir.</p></div>
                <form action="{{ route('segmentasi.index') }}" method="GET" class="segment-table-filters">
                    <label class="segment-search"><x-icons.ui name="magnifying-glass" variant="outline" /><input type="search" name="search" value="{{ $search }}" placeholder="Cari pelanggan..." aria-label="Cari pelanggan"></label>
                    <label class="sr-only" for="filter-segmen">Semua segmen</label>
                    <select name="segmen" id="filter-segmen" onchange="this.form.submit()"><option value="">Semua Segmen</option><option value="loyal" @selected($segmen === 'loyal')>Loyal</option><option value="potensial" @selected($segmen === 'potensial')>Potensial</option><option value="kurang-aktif" @selected($segmen === 'kurang-aktif')>Kurang Aktif</option></select>
                    <button class="sr-only" type="submit">Cari</button>
                </form>
            </div>

            <div class="cucian-table-scroll segment-table-scroll">
                <table class="segment-customer-table">
                    <thead><tr><th>Nama Pelanggan</th><th>No. Telp</th><th>Transaksi Terakhir (R)</th><th>Frekuensi 90 Hari (F)</th><th>Nilai Transaksi 90 Hari (M)</th><th>Skor RFM</th><th>Segmen</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($pelanggan as $item)
                            <tr>
                                <td class="segment-customer-name"><a href="{{ route('pelanggan.show', $item) }}">{{ $item->nama_pelanggan }}</a></td>
                                <td class="segment-phone">{{ $item->no_telp }}</td>
                                <td>{{ \App\Support\LaundryDateFormatter::format($item->transaksi_terakhir) }}</td>
                                <td>{{ number_format((int) $item->frequency_90_days, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $item->monetary_90_days, 0, ',', '.') }}</td>
                                <td title="Recency {{ $item->rfm_recency_score }}, Frequency {{ $item->rfm_frequency_score }}, Monetary {{ $item->rfm_monetary_score }}">{{ $item->rfm_score_label }}</td>
                                <td><span class="segment-pill {{ $item->segment_key }}">{{ $item->segment_label }}</span></td>
                                <td class="segment-contact-cell">
                                    @if ($item->whatsapp_url)
                                        <a href="{{ $item->whatsapp_url }}" class="row-action whatsapp segment-whatsapp-action" data-whatsapp-choice target="_blank" rel="noopener noreferrer" aria-label="Kirim kode promo kepada {{ $item->nama_pelanggan }} lewat WhatsApp" title="Kirim kode promo lewat WhatsApp"><x-icons.whatsapp /></a>
                                    @else
                                        <span class="row-action whatsapp disabled segment-whatsapp-action" aria-disabled="true" title="Nomor telepon tidak valid"><x-icons.whatsapp /></span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="segment-table-empty">@if ($jumlahPelanggan === 0)Belum ada data pelanggan untuk disegmentasikan.@else Tidak ada pelanggan yang cocok dengan pencarian atau segmen ini.@endif</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin-pagination :paginator="$pelanggan" label="pelanggan" />
        </section>
    </div>
</x-layouts::app>
