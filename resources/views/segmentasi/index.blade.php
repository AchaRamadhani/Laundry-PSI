<x-layouts::app :title="'Segmentasi Pelanggan'">
    <div class="segmentasi-page">
        <section class="segmentasi-heading">
            <h1>Segmentasi Pelanggan</h1>
            <p>Kenali pola pelanggan dan jaga hubungan tetap dekat.</p>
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
                    <div><h3>Loyal</h3><p>Pelanggan dengan 6 atau lebih transaksi dalam 90 hari terakhir dan transaksi dalam 30 hari terakhir.</p><strong>{{ number_format($pelangganLoyal, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
                <article class="segment-group-card potential">
                    <span class="segment-group-icon"><x-icons.ui name="chart-bar" variant="solid" /></span>
                    <div><h3>Potensial</h3><p>Pelanggan yang masih bertransaksi dalam 60 hari terakhir, tetapi belum masuk kelompok loyal.</p><strong>{{ number_format($pelangganPotensial, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
                <article class="segment-group-card inactive">
                    <span class="segment-group-icon"><x-icons.ui name="bell-alert" variant="solid" /></span>
                    <div><h3>Kurang Aktif</h3><p>Pelanggan yang pernah bertransaksi, tetapi tidak bertransaksi dalam 60 hari terakhir.</p><strong>{{ number_format($pelangganKurangAktif, 0, ',', '.') }} <small>Pelanggan</small></strong></div>
                </article>
            </div>
        </section>

        <section class="segment-customer-panel">
            <div class="segment-table-heading">
                <div><h2>Pelanggan {{ $segmen ? ucfirst(str_replace('-', ' ', $segmen)) : 'Semua Segmen' }}</h2><p>Segmentasi dihitung dari frekuensi transaksi dan aktivitas terbaru.</p></div>
                <form action="{{ route('segmentasi.index') }}" method="GET" class="segment-table-filters">
                    <label class="segment-search"><x-icons.ui name="magnifying-glass" variant="outline" /><input type="search" name="search" value="{{ $search }}" placeholder="Cari pelanggan..." aria-label="Cari pelanggan"></label>
                    <label class="sr-only" for="filter-segmen">Semua segmen</label>
                    <select name="segmen" id="filter-segmen" onchange="this.form.submit()"><option value="">Semua Segmen</option><option value="loyal" @selected($segmen === 'loyal')>Loyal</option><option value="potensial" @selected($segmen === 'potensial')>Potensial</option><option value="kurang-aktif" @selected($segmen === 'kurang-aktif')>Kurang Aktif</option></select>
                    <button class="sr-only" type="submit">Cari</button>
                </form>
            </div>

            <div class="cucian-table-scroll segment-table-scroll">
                <table class="segment-customer-table">
                    <thead><tr><th>Nama Pelanggan</th><th>No. Telp</th><th>Lama Menjadi Pelanggan</th><th>Jumlah Transaksi</th><th>Transaksi Terakhir</th><th>Segmen</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($pelanggan as $item)
                            <tr>
                                <td class="segment-customer-name"><a href="{{ route('pelanggan.show', $item) }}">{{ $item->nama_pelanggan }}</a></td>
                                <td class="segment-phone">{{ $item->no_telp }}</td>
                                <td>{{ $item->lama_menjadi_pelanggan }}</td>
                                <td>{{ number_format($item->jumlah_transaksi, 0, ',', '.') }}</td>
                                <td>{{ \App\Support\LaundryDateFormatter::format($item->transaksi_terakhir) }}</td>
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
                            <tr><td colspan="7" class="segment-table-empty">@if ($jumlahPelanggan === 0)Belum ada data pelanggan untuk disegmentasikan.@else Tidak ada pelanggan yang cocok dengan pencarian atau segmen ini.@endif</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin-pagination :paginator="$pelanggan" label="pelanggan" />
        </section>
    </div>
</x-layouts::app>
