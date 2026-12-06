<x-layouts::app :title="'Detail Pelanggan'">
    <div class="pelanggan-page pelanggan-detail-page">
        <section class="pelanggan-heading pelanggan-form-heading">
            <div><h1>Detail Pelanggan</h1><p>Informasi kontak dan riwayat transaksi pelanggan.</p></div>
            <div class="pelanggan-detail-actions"><a class="pelanggan-secondary-button" href="{{ route('pelanggan.index') }}"><x-icons.ui name="arrow-left" variant="outline" />Kembali</a><a class="pelanggan-add-button" href="{{ route('pelanggan.edit', $pelanggan) }}"><x-icons.ui name="pencil" variant="outline" />Ubah Data</a></div>
        </section>

        <div class="pelanggan-detail-grid">
            <article class="cucian-panel pelanggan-profile-card">
                <div class="pelanggan-profile-top"><span class="pelanggan-profile-avatar"><x-icons.ui name="user" variant="solid" /></span><div><small>ID Pelanggan</small><strong>{{ $pelanggan->kode_pelanggan }}</strong><h2>{{ $pelanggan->nama_pelanggan }}</h2></div></div>
                <div class="pelanggan-profile-data"><div><small>Nomor Telepon</small><strong>{{ $pelanggan->no_telp }}</strong></div><div><small>Terdaftar Sejak</small><strong>{{ \App\Support\LaundryDateFormatter::format($pelanggan->created_at) }}</strong></div><div><small>Total Transaksi</small><strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong></div></div>
            </article>

            <article class="cucian-panel pelanggan-history-card">
                <div class="pelanggan-history-heading"><div><h2>Riwayat Transaksi</h2><p>10 transaksi terbaru pelanggan ini.</p></div></div>
                <div class="cucian-table-scroll">
                    <table class="pelanggan-history-table"><thead><tr><th>No. Nota</th><th>Tanggal Masuk</th><th>Layanan</th><th>Total</th><th>Status</th><th>Detail</th></tr></thead>
                        <tbody>
                            @forelse ($pelanggan->transaksi as $item)
                                @php
                                    $statusKey = strtolower($item->status_cucian);
                                    $label = match ($statusKey) { 'antrian' => 'Antrean', 'proses' => 'Diproses', 'pengeringan' => 'Dikeringkan', default => ucfirst($statusKey) };
                                    $color = match ($statusKey) { 'antrean', 'antrian' => '#62b5f7', 'proses', 'diproses' => '#ff9f1c', 'dicuci' => '#3588ef', 'dikeringkan', 'pengeringan' => '#20b7bd', 'disetrika' => '#f5a11b', 'selesai' => '#7552e8', 'diambil' => '#55b85f', default => '#9aa4b4' };
                                    $services = $item->detailTransaksi->map(fn ($detail) => $detail->paketLaundry?->nama_paket)->filter()->unique()->implode(', ');
                                @endphp
                                <tr><td class="pelanggan-code">{{ $item->no_nota }}</td><td>{{ \App\Support\LaundryDateFormatter::formatDateTime($item->tanggal_masuk, $item->created_at) }}</td><td>{{ $services ?: '—' }}</td><td>Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}</td><td><span class="cucian-status" style="--status-color: {{ $color }}">{{ $label }}</span></td><td><a class="history-view-link" href="{{ route('cucian.show', $item->no_nota) }}">Lihat nota</a></td></tr>
                            @empty
                                <tr><td colspan="6" class="cucian-empty">Pelanggan ini belum memiliki transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
    </div>
</x-layouts::app>
