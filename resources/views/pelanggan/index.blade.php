<x-layouts::app :title="'Pelanggan'">
    @php
        $donutGradient = $jumlahSegment
            ? 'conic-gradient(' . $statusRingkasan->map(fn ($item) => $item->warna . ' ' . number_format($item->mulai, 2, '.', '') . 'deg ' . number_format($item->akhir, 2, '.', '') . 'deg')->implode(', ') . ')'
            : 'conic-gradient(#e9edf3 0deg 360deg)';
    @endphp

    <div class="pelanggan-page">
        <section class="pelanggan-heading">
            <div><h1>Pelanggan</h1><p>Kelola data pelanggan dan lihat riwayat aktivitas laundry mereka</p></div>
        </section>

        @if (session('success'))<div class="cucian-alert success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="cucian-alert error" role="alert">{{ session('error') }}</div>@endif

        <section class="pelanggan-metrics" aria-label="Ringkasan pelanggan">
            <article class="pelanggan-metric"><span class="pelanggan-metric-icon blue"><x-icons.ui name="users" variant="solid" /></span><div><span>Total Pelanggan</span><strong>{{ number_format($totalPelanggan, 0, ',', '.') }}</strong><small>Orang</small></div></article>
            <article class="pelanggan-metric"><span class="pelanggan-metric-icon green"><x-icons.ui name="user" variant="solid" /></span><div><span>Pelanggan Aktif</span><strong>{{ number_format($pelangganBulanIni, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
            <article class="pelanggan-metric"><span class="pelanggan-metric-icon purple"><x-icons.ui name="user-plus" variant="solid" /></span><div><span>Pelanggan Baru</span><strong>{{ number_format($pelangganBaru, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
            <article class="pelanggan-metric"><span class="pelanggan-metric-icon orange"><x-icons.ui name="arrow-path-rounded-square" variant="solid" /></span><div><span>Cucian Berjalan</span><strong>{{ number_format($cucianBerjalan, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div></article>
        </section>

        <section class="pelanggan-content-grid">
            <article class="cucian-panel pelanggan-table-panel">
                <form class="pelanggan-filters" action="{{ route('pelanggan.index') }}" method="GET">
                    <label class="pelanggan-search"><x-icons.ui name="magnifying-glass" variant="outline" /><input type="search" name="search" value="{{ $search }}" placeholder="Cari nama pelanggan atau nomor telepon..." aria-label="Cari pelanggan"></label>
                    <label class="sr-only" for="pelanggan-layanan">Semua layanan</label>
                    <select id="pelanggan-layanan" name="layanan"><option value="">Semua Layanan</option>@foreach (\App\Support\LaundryOptions::SERVICES as $serviceKey => $service)<option value="{{ $serviceKey }}" @selected((string) $paketId === $serviceKey)>{{ $service['nama'] }}</option>@endforeach</select>
                    <label class="pelanggan-month"><x-icons.ui name="calendar-days" variant="outline" /><select name="bulan" aria-label="Pilih bulan">@foreach ($namaBulan as $nomor => $nama)<option value="{{ $nomor }}" @selected((int) $bulan === (int) $nomor)>{{ $nama }}</option>@endforeach</select></label>
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button type="submit" class="pelanggan-filter-button"><x-icons.ui name="funnel" variant="solid" />Filter</button>
                    <a href="{{ route('pelanggan.index') }}" class="pelanggan-reset-button"><x-icons.ui name="arrow-path" variant="outline" />Reset Filter</a>
                </form>

                <div class="cucian-table-scroll pelanggan-table-scroll">
                    <table class="pelanggan-table">
                        <thead><tr><th>No.</th><th>ID Pelanggan</th><th>Nama Pelanggan</th><th>No. Telp</th><th>Jumlah Transaksi</th><th>Cucian Berjalan</th><th>Transaksi Terakhir</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($pelanggan as $index => $item)
                                <tr>
                                    <td>{{ $pelanggan->firstItem() + $index }}</td>
                                    <td class="pelanggan-code">{{ $item->kode_pelanggan }}</td>
                                    <td class="pelanggan-name">{{ $item->nama_pelanggan }}</td>
                                    <td class="pelanggan-phone">{{ $item->no_telp }}</td>
                                    <td>{{ number_format($item->jumlah_transaksi, 0, ',', '.') }}</td>
                                    <td>{{ number_format($item->cucian_berjalan, 0, ',', '.') }}</td>
                                    <td>{{ \App\Support\LaundryDateFormatter::format($item->transaksi_terakhir) }}</td>
                                    <td>
                                        <div class="pelanggan-row-actions">
                                            <a href="{{ route('pelanggan.show', $item) }}" class="row-action view" aria-label="Lihat {{ $item->nama_pelanggan }}" title="Lihat detail"><x-icons.ui name="eye" variant="outline" /></a>
                                            <a href="{{ route('pelanggan.edit', $item) }}" class="row-action edit" aria-label="Ubah {{ $item->nama_pelanggan }}" title="Ubah"><x-icons.ui name="pencil" variant="outline" /></a>
                                            <form class="pelanggan-delete-form" action="{{ route('pelanggan.destroy', $item) }}" method="POST" data-customer-name="{{ $item->nama_pelanggan }}" data-customer-id="{{ $item->kode_pelanggan }}">@csrf @method('DELETE')<button class="row-action delete" type="submit" aria-label="Hapus {{ $item->nama_pelanggan }}" title="Hapus"><x-icons.ui name="trash" variant="outline" /></button></form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="cucian-empty">Belum ada data pelanggan yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin-pagination :paginator="$pelanggan" label="pelanggan" />
            </article>

            <aside class="pelanggan-side-panels">
                <article class="cucian-panel pelanggan-summary-panel">
                    <h2>Ringkasan Status</h2>
                    <div class="pelanggan-summary-layout">
                        <div class="pelanggan-donut" style="--donut-background: {{ $donutGradient }}"><div><strong>{{ number_format($totalPelanggan, 0, ',', '.') }}</strong><span>Total</span></div></div>
                        <div class="pelanggan-legend">
                            @foreach ($statusRingkasan as $segment)
                                <div><span><i style="--status-color: {{ $segment->warna }}"></i>{{ $segment->label }}</span><small>{{ number_format($segment->jumlah, 0, ',', '.') }} ({{ $jumlahSegment ? number_format(($segment->jumlah / $jumlahSegment) * 100, 0) : 0 }}%)</small></div>
                            @endforeach
                        </div>
                    </div>
                </article>

                <article class="cucian-panel pelanggan-activity-panel">
                    <div class="pelanggan-activity-heading"><h2>Aktivitas Pelanggan</h2><a href="{{ route('pelanggan.aktivitas') }}">Lihat semua aktivitas <x-icons.ui name="arrow-right" variant="outline" /></a></div>
                    <div class="pelanggan-activity-list">
                        @forelse ($aktivitas as $item)
                            <a class="pelanggan-activity-item" href="{{ route('pelanggan.show', $item->pelanggan) }}">
                                <span class="pelanggan-activity-avatar"><x-icons.ui name="user" variant="solid" /></span>
                                <span class="pelanggan-activity-copy"><strong>{{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan dihapus' }}</strong><small>{{ $item->aktivitas }}</small></span>
                                <time datetime="{{ $item->created_at?->toIso8601String() }}">{{ \App\Support\LaundryDateFormatter::format($item->created_at, true) }}</time>
                            </a>
                        @empty
                            <p class="pelanggan-activity-empty">Tidak ada aktivitas yang tercatat pada {{ $namaBulan[$bulan] }} {{ $tahun }}.</p>
                        @endforelse
                    </div>
                </article>
            </aside>
        </section>

        <div class="pelanggan-delete-modal-backdrop" id="pelangganDeleteConfirmModal" hidden>
            <section class="pelanggan-delete-modal" role="dialog" aria-modal="true" aria-labelledby="pelangganDeleteConfirmTitle" aria-describedby="pelangganDeleteConfirmDescription" tabindex="-1">
                <img class="pelanggan-delete-modal-logo" src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
                <h2 id="pelangganDeleteConfirmTitle">Hapus data pelanggan?</h2>
                <p class="pelanggan-delete-modal-description" id="pelangganDeleteConfirmDescription">Profil pelanggan akan dihapus. Nota dan riwayat cucian lama tetap tersimpan. Penghapusan ditolak jika masih ada cucian aktif.</p>
                <div class="pelanggan-delete-modal-identity">
                    <p>Nama pelanggan: <strong id="pelangganDeleteCustomerName"></strong></p>
                    <p>ID pelanggan: <strong id="pelangganDeleteCustomerId"></strong></p>
                </div>
                <hr>
                <div class="pelanggan-delete-modal-actions">
                    <button class="pelanggan-delete-cancel" id="pelangganDeleteCancelButton" type="button">Batal</button>
                    <button class="pelanggan-delete-accept" id="pelangganDeleteAcceptButton" type="button">Ya, Hapus</button>
                </div>
                <hr>
                <p class="pelanggan-delete-modal-note">
                    <x-icons.ui name="shield-check" variant="solid" />
                    <span>Data yang dihapus tidak dapat dikembalikan.</span>
                </p>
            </section>
        </div>

        <script>
            (() => {
                const modal = document.getElementById('pelangganDeleteConfirmModal');
                if (!modal) return;

                const description = document.getElementById('pelangganDeleteConfirmDescription');
                const customerNameLabel = document.getElementById('pelangganDeleteCustomerName');
                const customerIdLabel = document.getElementById('pelangganDeleteCustomerId');
                const cancelButton = document.getElementById('pelangganDeleteCancelButton');
                const acceptButton = document.getElementById('pelangganDeleteAcceptButton');
                let pendingForm = null;
                let pendingSubmitter = null;

                const closeModal = (restoreFocus = true) => {
                    modal.hidden = true;
                    document.body.classList.remove('logout-modal-open');
                    const trigger = pendingSubmitter;
                    pendingForm = null;
                    pendingSubmitter = null;
                    if (restoreFocus) trigger?.focus();
                };

                document.querySelectorAll('.pelanggan-delete-form').forEach((form) => {
                    form.addEventListener('submit', (event) => {
                        if (form.dataset.confirmed === 'true') {
                            delete form.dataset.confirmed;
                            return;
                        }

                        event.preventDefault();
                        pendingForm = form;
                        pendingSubmitter = event.submitter || form.querySelector('button[type="submit"]');
                        const customerName = form.dataset.customerName || 'pelanggan ini';
                        description.textContent = 'Profil pelanggan akan dihapus. Nota dan riwayat cucian lama tetap tersimpan. Penghapusan ditolak jika masih ada cucian aktif.';
                        customerNameLabel.textContent = customerName;
                        customerIdLabel.textContent = form.dataset.customerId || '—';
                        modal.hidden = false;
                        document.body.classList.add('logout-modal-open');
                        cancelButton.focus();
                    });
                });

                cancelButton.addEventListener('click', () => closeModal());
                acceptButton.addEventListener('click', () => {
                    if (!pendingForm) return;

                    const form = pendingForm;
                    const submitter = pendingSubmitter;
                    form.dataset.confirmed = 'true';
                    closeModal(false);
                    form.requestSubmit(submitter || undefined);
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) closeModal();
                });

                document.addEventListener('keydown', (event) => {
                    if (modal.hidden) return;

                    if (event.key === 'Escape') {
                        closeModal();
                        return;
                    }

                    if (event.key === 'Tab') {
                        const focusable = [cancelButton, acceptButton];
                        if (event.shiftKey && document.activeElement === focusable[0]) {
                            event.preventDefault();
                            focusable.at(-1).focus();
                        } else if (!event.shiftKey && document.activeElement === focusable.at(-1)) {
                            event.preventDefault();
                            focusable[0].focus();
                        }
                    }
                });
            })();
        </script>
    </div>
</x-layouts::app>
