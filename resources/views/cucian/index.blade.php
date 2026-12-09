<x-layouts::app :title="'Data Cucian'">
    @php
        $filterStatus = \App\Support\LaundryOptions::STATUSES;
        $donutGradient = $totalStatus
            ? 'conic-gradient(' . $statusRingkasan->map(fn ($item) => $item->warna . ' ' . number_format($item->mulai, 2, '.', '') . 'deg ' . number_format($item->akhir, 2, '.', '') . 'deg')->implode(', ') . ')'
            : 'conic-gradient(#e9edf3 0deg 360deg)';
    @endphp

    <div class="cucian-page">
        <section class="cucian-heading">
            <div>
                <h1>Data Cucian</h1>
                <p>Kelola seluruh data cucian pelanggan: tambah, lihat, ubah, dan hapus data cucian.</p>
                <div class="cucian-note">
                    <x-icons.ui name="information-circle" variant="solid" />
                    <span>Catatan: halaman ini untuk pengelolaan data cucian (CRUD). Update status cucian dilakukan melalui menu <strong>Update Status</strong>.</span>
                </div>
            </div>
            <a class="cucian-add-button" href="{{ route('cucian.create') }}">
                <x-icons.ui name="plus" variant="solid" />
                Tambah Data Cucian
            </a>
        </section>

        @if (session('success') && !session('nota'))
            <div class="cucian-alert success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="cucian-alert error" role="alert">{{ session('error') }}</div>
        @endif

        @if (session('nota'))
            <div class="nota-success-overlay" id="notaSuccessDialog" role="dialog" aria-modal="true" aria-labelledby="notaSuccessTitle">
                <section class="nota-success-modal">
                    <button class="nota-success-close" type="button" aria-label="Tutup popup"><x-icons.ui name="x-mark" variant="outline" /></button>
                    <div class="nota-success-icon"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="m18 33 9 9 20-22"/></svg></div>
                    <h2 id="notaSuccessTitle">Data Berhasil Disimpan</h2>
                    <p>No. Nota: <strong>{{ session('nota') }}</strong></p>
                </section>
            </div>
            <script>
                (() => {
                    const dialog = document.getElementById('notaSuccessDialog');
                    const closeButton = dialog?.querySelector('.nota-success-close');
                    const closeDialog = () => dialog?.remove();
                    closeButton?.focus();
                    closeButton?.addEventListener('click', closeDialog);
                    dialog?.addEventListener('click', (event) => {
                        if (event.target === dialog) closeDialog();
                    });
                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape') closeDialog();
                    }, { once: true });
                })();
            </script>
        @endif

        <section class="cucian-metrics" aria-label="Ringkasan data cucian bulan {{ $namaBulan[$bulan] }} {{ $tahun }}">
            <article class="cucian-metric">
                <span class="cucian-metric-icon blue"><x-icons.ui name="archive-box" variant="solid" /></span>
                <div><span>Total Data Cucian</span><strong>{{ number_format($totalCucian, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>
            <article class="cucian-metric">
                <span class="cucian-metric-icon orange"><x-icons.ui name="clock" variant="solid" /></span>
                <div><span>Sedang Diproses</span><strong>{{ number_format($sedangDiproses, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>
            <article class="cucian-metric">
                <span class="cucian-metric-icon green"><x-icons.ui name="check-circle" variant="solid" /></span>
                <div><span>Selesai</span><strong>{{ number_format($totalSelesai, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>
            <article class="cucian-metric">
                <span class="cucian-metric-icon purple"><x-icons.ui name="shopping-bag" variant="solid" /></span>
                <div><span>Diambil</span><strong>{{ number_format($totalDiambil, 0, ',', '.') }}</strong><small>{{ $namaBulan[$bulan] }} {{ $tahun }}</small></div>
            </article>
        </section>

        <section class="cucian-content-grid">
            <article class="cucian-panel cucian-list-panel">
                <form class="cucian-filters" action="{{ route('cucian.index') }}" method="GET">
                    <label class="cucian-search-field">
                        <x-icons.ui name="magnifying-glass" variant="outline" />
                        <input type="search" name="search" value="{{ $search }}" placeholder="Cari no nota atau nama pelanggan..." aria-label="Cari cucian">
                    </label>
                    <label class="sr-only" for="filter-status">Semua status</label>
                    <select id="filter-status" name="status">
                        <option value="">Semua Status</option>
                        @foreach ($filterStatus as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label class="sr-only" for="filter-layanan">Semua layanan</label>
                    <select id="filter-layanan" name="layanan">
                        <option value="">Semua Layanan</option>
                        @foreach (\App\Support\LaundryOptions::SERVICES as $serviceKey => $service)
                            <option value="{{ $serviceKey }}" @selected((string) $paketId === $serviceKey)>{{ $service['nama'] }}</option>
                        @endforeach
                    </select>
                    <label class="cucian-month-field">
                        <x-icons.ui name="calendar-days" variant="outline" />
                        <select name="bulan" aria-label="Pilih bulan">
                            @foreach ($namaBulan as $nomor => $nama)
                                <option value="{{ $nomor }}" @selected((int) $bulan === (int) $nomor)>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </label>
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button class="cucian-filter-button" type="submit"><x-icons.ui name="funnel" variant="solid" />Filter</button>
                </form>
                <a class="cucian-reset" href="{{ route('cucian.index') }}"><x-icons.ui name="arrow-path" variant="outline" />Reset Filter</a>

                <div class="cucian-table-scroll">
                    <table class="cucian-table">
                        <thead>
                            <tr><th>No.</th><th>No. Nota</th><th>Pelanggan</th><th>No. Telp</th><th>Layanan</th><th>Berat/Qty</th><th>Tgl Masuk</th><th>Estimasi Selesai</th><th>Status Cucian</th><th>Total Harga</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($cucian as $index => $item)
                                @php
                                    $statusKey = strtolower($item->status_cucian);
                                    $statusColor = match ($statusKey) {
                                        'antrean', 'antrian' => '#67b5f6',
                                        'diproses', 'proses' => '#ff9d22',
                                        'dicuci' => '#3185ef',
                                        'dikeringkan', 'pengeringan' => '#20b8bf',
                                        'disetrika' => '#f2a21c',
                                        'selesai' => '#7552e8',
                                        'diambil' => '#55b96d',
                                        default => '#9aa4b4',
                                    };
                                    $statusText = match ($statusKey) {
                                        'antrean', 'antrian' => 'Antrean',
                                        'diproses', 'proses' => 'Diproses',
                                        'dikeringkan', 'pengeringan' => 'Dikeringkan',
                                        default => $filterStatus[$statusKey] ?? ucfirst($statusKey),
                                    };
                                    $jumlah = $item->detailTransaksi
                                        ->groupBy(fn ($detail) => \App\Support\LaundryOptions::unitForPackage($detail->paketLaundry?->nama_paket, $detail->paketLaundry?->kategori))
                                        ->map(fn ($details, $unit) => number_format((float) $details->sum('berat_qty'), $unit === 'pcs' ? 0 : 2, ',', '.').' '.$unit)
                                        ->implode(', ');
                                    $layananText = $item->detailTransaksi->map(fn ($detail) => $detail->paketLaundry?->nama_paket)->filter()->unique()->implode(', ');
                                    $notaWhatsapp = \App\Support\WhatsAppNota::forTransaction($item);
                                @endphp
                                <tr>
                                    <td>{{ $cucian->firstItem() + $index }}</td>
                                    <td class="cucian-nota">{{ $item->no_nota }}</td>
                                    <td>{{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan dihapus' }}</td>
                                    <td class="cucian-phone">{{ $item->pelanggan?->no_telp ?? '—' }}</td>
                                    <td class="cucian-service" title="{{ $layananText }}">{{ $layananText ?: '—' }}</td>
                                    <td>{{ $jumlah ?: '—' }}</td>
                                    <td>{{ \App\Support\LaundryDateFormatter::formatDateTime($item->tanggal_masuk, $item->created_at) }}</td>
                                    <td>{{ \App\Support\LaundryDateFormatter::format($item->estimasi_selesai) }}</td>
                                    <td><span class="cucian-status" style="--status-color: {{ $statusColor }}">{{ $statusText }}</span></td>
                                    <td class="cucian-price">Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="cucian-row-actions">
                                            <a href="{{ route('cucian.show', $item) }}" class="row-action view" aria-label="Lihat {{ $item->no_nota }}" title="Lihat detail"><x-icons.ui name="eye" variant="outline" /></a>
                                            <a href="{{ route('cucian.edit', $item) }}" class="row-action edit" aria-label="Ubah {{ $item->no_nota }}" title="Ubah data"><x-icons.ui name="pencil" variant="outline" /></a>
                                            <form class="js-delete-confirm-form" action="{{ route('cucian.destroy', $item) }}" method="POST" data-delete-item="{{ $item->no_nota }}">
                                                @csrf @method('DELETE')
                                                <button class="row-action delete" type="submit" aria-label="Hapus {{ $item->no_nota }}" title="Hapus data"><x-icons.ui name="trash" variant="outline" /></button>
                                            </form>
                                            @if ($notaWhatsapp)
                                                <a href="{{ $notaWhatsapp['url'] }}" target="_blank" rel="noopener noreferrer" class="row-action whatsapp" data-whatsapp-choice aria-label="Pilih cara mengirim ringkasan transaksi {{ $item->no_nota }} kepada {{ $item->pelanggan?->nama_pelanggan }}" title="Kirim ringkasan transaksi via WhatsApp"><x-icons.whatsapp /></a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="11" class="cucian-empty">Tidak ada data cucian untuk filter yang dipilih.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin-pagination :paginator="$cucian" label="data cucian" />
            </article>

            <aside class="cucian-side-panels">
                <article class="cucian-panel status-summary-panel">
                    <h2>Ringkasan Status</h2>
                    <div class="cucian-status-summary">
                        <div class="cucian-donut" style="--donut-background: {{ $donutGradient }}">
                            <div><strong>{{ number_format($totalStatus, 0, ',', '.') }}</strong><span>Total</span></div>
                        </div>
                        <div class="cucian-status-legend">
                            @forelse ($statusRingkasan as $item)
                                <div><span><i style="--status-color: {{ $item->warna }}"></i>{{ $item->label }}</span><small>{{ number_format($item->jumlah, 0, ',', '.') }} ({{ $totalStatus ? number_format(($item->jumlah / $totalStatus) * 100, 1, ',', '.') : '0,0' }}%)</small></div>
                            @empty
                                <p>Belum ada status cucian pada bulan ini.</p>
                            @endforelse
                        </div>
                    </div>
                </article>

                <article class="cucian-panel activity-panel">
                    <h2>Aktivitas Terbaru</h2>
                    <div class="activity-list">
                        @forelse ($aktivitas as $item)
                            @php($activityStatus = strtolower($item->status))
                            <div class="activity-item">
                                <span class="activity-icon" style="--activity-color: {{ $item->warna }}">
                                    @if (in_array($activityStatus, ['antrean', 'antrian', 'diproses', 'proses', 'dicuci', 'dikeringkan', 'pengeringan', 'disetrika', 'selesai', 'diambil'], true))
                                        <x-icons.laundry-status :status="$activityStatus" />
                                    @elseif ($item->label === 'Data cucian baru ditambahkan')
                                        <x-icons.ui name="plus" variant="solid" />
                                    @else
                                        <x-icons.ui name="arrow-path" variant="solid" />
                                    @endif
                                </span>
                                <div><strong>{{ $item->label }}</strong><small>{{ $item->no_nota }} · {{ $item->nama_pelanggan }}{{ $item->label === 'Status cucian diperbarui' ? ' · ' . $item->status_label : '' }}</small></div>
                                <time datetime="{{ \Carbon\Carbon::parse($item->waktu_status)->toIso8601String() }}">{{ \App\Support\LaundryDateFormatter::format($item->waktu_status, true) }}</time>
                            </div>
                        @empty
                            <p class="cucian-activity-empty">Tidak ada aktivitas yang tercatat pada {{ $namaBulan[$bulan] }} {{ $tahun }}.</p>
                        @endforelse
                    </div>
                </article>
            </aside>
        </section>
    </div>

    <div class="delete-confirm-modal-backdrop" id="cucianDeleteConfirmModal" hidden>
        <section class="delete-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="cucianDeleteConfirmTitle" aria-describedby="cucianDeleteConfirmDescription" tabindex="-1">
            <img class="delete-confirm-modal-logo" src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
            <h2 id="cucianDeleteConfirmTitle">Hapus data cucian?</h2>
            <p class="delete-confirm-modal-description" id="cucianDeleteConfirmDescription">Apakah Anda yakin ingin menghapus data cucian dengan nomor nota berikut?</p>
            <div class="delete-confirm-modal-identity">
                <p>Nomor nota: <strong id="cucianDeleteConfirmItem"></strong></p>
            </div>
            <hr>
            <div class="delete-confirm-modal-actions">
                <button class="delete-confirm-cancel" id="cucianDeleteConfirmCancel" type="button">Batal</button>
                <button class="delete-confirm-accept" id="cucianDeleteConfirmAccept" type="button">Ya, Hapus</button>
            </div>
            <hr>
            <p class="delete-confirm-modal-note">
                <x-icons.ui name="shield-check" variant="solid" />
                <span>Data cucian yang dihapus tidak dapat dikembalikan.</span>
            </p>
        </section>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('cucianDeleteConfirmModal');
            if (!modal) return;

            const itemLabel = document.getElementById('cucianDeleteConfirmItem');
            const cancelButton = document.getElementById('cucianDeleteConfirmCancel');
            const acceptButton = document.getElementById('cucianDeleteConfirmAccept');
            let pendingForm = null;
            let pendingSubmitter = null;

            const closeModal = (restoreFocus = true) => {
                modal.hidden = true;
                document.body.classList.remove('delete-confirm-modal-open');
                const trigger = pendingSubmitter;
                pendingForm = null;
                pendingSubmitter = null;
                if (restoreFocus) trigger?.focus();
            };

            document.querySelectorAll('.js-delete-confirm-form').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.confirmed === 'true') {
                        delete form.dataset.confirmed;
                        return;
                    }

                    event.preventDefault();
                    pendingForm = form;
                    pendingSubmitter = event.submitter || form.querySelector('button[type="submit"]');
                    itemLabel.textContent = form.dataset.deleteItem || '—';
                    modal.hidden = false;
                    document.body.classList.add('delete-confirm-modal-open');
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
                } else if (event.key === 'Tab') {
                    const focusable = [cancelButton, acceptButton];
                    if (event.shiftKey && document.activeElement === focusable[0]) {
                        event.preventDefault();
                        focusable[1].focus();
                    } else if (!event.shiftKey && document.activeElement === focusable[1]) {
                        event.preventDefault();
                        focusable[0].focus();
                    }
                }
            });
        })();
    </script>
</x-layouts::app>
