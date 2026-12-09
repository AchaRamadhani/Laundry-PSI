<x-layouts::app :title="'Paket Laundry'">
    <div class="paket-page">
        <section class="paket-heading">
            <div><h1>Paket Laundry</h1><p>Kelola daftar layanan dan paket laundry yang tersedia di G'Laundry.</p></div>
        </section>

        @if (session('success'))<div class="cucian-alert success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="cucian-alert error" role="alert">{{ session('error') }}</div>@endif

        <section class="paket-metrics" aria-label="Ringkasan paket laundry">
            <article class="paket-metric"><span class="paket-metric-icon blue"><x-icons.ui name="cube" variant="solid" /></span><div><span>Total Paket</span><strong>{{ number_format($totalPaket, 0, ',', '.') }} Paket</strong><small>Semua paket tersedia</small></div></article>
            <article class="paket-metric"><span class="paket-metric-icon green"><x-icons.ui name="shield-check" variant="solid" /></span><div><span>Paket Aktif</span><strong>{{ number_format($paketAktif, 0, ',', '.') }} Paket</strong><small>{{ $totalPaket ? number_format(($paketAktif / $totalPaket) * 100, 0) : 0 }}% dari total paket</small></div></article>
            <article class="paket-metric"><span class="paket-metric-icon purple"><x-icons.ui name="scale" variant="solid" /></span><div><span>Layanan Kiloan</span><strong>{{ number_format($layananKiloan, 0, ',', '.') }} Paket</strong><small>Berdasarkan kategori</small></div></article>
            <article class="paket-metric"><span class="paket-metric-icon orange"><x-icons.ui name="sparkles" variant="solid" /></span><div><span>Layanan Khusus</span><strong>{{ number_format($layananKhusus, 0, ',', '.') }} Paket</strong><small>Non-kiloan</small></div></article>
        </section>

        <div class="paket-toolbar">
            <a class="paket-add-button" href="{{ route('paket-laundry.create') }}"><x-icons.ui name="plus" variant="solid" />Tambah Paket</a>
            <form class="paket-filters" action="{{ route('paket-laundry.index') }}" method="GET">
                <label class="paket-search"><x-icons.ui name="magnifying-glass" variant="outline" /><input type="search" name="search" value="{{ $search }}" placeholder="Cari nama, kategori, atau deskripsi..." aria-label="Cari paket laundry"></label>
                <label class="sr-only" for="paket-kategori-filter">Semua kategori</label>
                <select id="paket-kategori-filter" name="kategori"><option value="">Semua Kategori</option>@foreach ($kategoriOptions as $option)<option value="{{ $option }}" @selected($kategori === $option)>{{ $option }}</option>@endforeach</select>
                <label class="sr-only" for="paket-status-filter">Semua status</label>
                <select id="paket-status-filter" name="status"><option value="">Semua Status</option><option value="aktif" @selected($status === 'aktif')>Aktif</option><option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option></select>
                <button class="paket-filter-button" type="submit"><x-icons.ui name="funnel" variant="solid" />Filter</button>
                <a class="paket-reset-button" href="{{ route('paket-laundry.index') }}" aria-label="Reset semua filter"><x-icons.ui name="arrow-path" variant="outline" />Reset</a>
            </form>
        </div>

        <section class="paket-content-grid">
            <div class="paket-list-column">
                <div class="paket-card-grid">
                    @forelse ($paketLaundry as $paket)
                        @php
                            $kategoriKey = strtolower($paket->kategori);
                            $unitHarga = \App\Support\LaundryOptions::priceBasisForPackage($paket->nama_paket, $paket->kategori);
                            $iconTone = str_contains(strtolower($paket->nama_paket), 'setrika') ? 'orange' : (str_contains(strtolower($paket->nama_paket), 'bayi') ? 'pink' : (str_contains(strtolower($paket->nama_paket), 'express') ? 'blue' : (str_contains($kategoriKey, 'khusus') ? 'purple' : 'blue')));
                            $iconName = str_contains(strtolower($paket->nama_paket), 'setrika') ? 'iron' : (str_contains(strtolower($paket->nama_paket), 'bayi') ? 'sparkles' : (str_contains(strtolower($paket->nama_paket), 'express') ? 'clock' : (str_contains($kategoriKey, 'kilo') ? 'arrow-path-rounded-square' : 'beaker')));
                            $isActive = strtolower($paket->status) === 'aktif';
                        @endphp
                        <article class="paket-card">
                            <div class="paket-card-top">
                                <span class="paket-card-icon {{ $iconTone }}"><x-icons.ui :name="$iconName" :variant="$iconName === 'iron' ? 'outline' : 'solid'" /></span>
                                <div class="paket-card-title"><h2>{{ $paket->nama_paket }}</h2><p>{{ $paket->deskripsi ?: $paket->kategori }}</p></div>
                                <span class="paket-state {{ $isActive ? 'active' : 'inactive' }}">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <div class="paket-card-meta">
                                <div><x-icons.ui name="wallet" variant="solid" /><span><small>Harga Mulai</small><strong>Rp {{ number_format((float) $paket->harga_mulai, 0, ',', '.') }} / {{ $unitHarga }}</strong></span></div>
                                <div><x-icons.ui name="clock" variant="solid" /><span><small>Durasi</small><strong>{{ number_format($paket->durasi, 0, ',', '.') }} hari</strong></span></div>
                            </div>
                            <div class="paket-card-actions">
                                <a href="{{ route('paket-laundry.show', $paket) }}"><x-icons.ui name="eye" variant="outline" />Lihat</a>
                                <a href="{{ route('paket-laundry.edit', $paket) }}"><x-icons.ui name="pencil" variant="outline" />Edit</a>
                                <form class="js-delete-confirm-form" action="{{ route('paket-laundry.destroy', $paket) }}" method="POST" data-delete-item="{{ $paket->nama_paket }}">@csrf @method('DELETE')<button type="submit"><x-icons.ui name="trash" variant="outline" />Hapus</button></form>
                            </div>
                        </article>
                    @empty
                        <div class="paket-empty-state">
                            <span><x-icons.ui name="cube" variant="solid" /></span>
                            @if ($totalPaket === 0)
                                <h2>Belum ada paket laundry</h2><p>Database belum memiliki paket. Tambahkan paket asli milik laundry Anda untuk mulai mengelolanya.</p>
                                <a class="paket-add-button" href="{{ route('paket-laundry.create') }}">Tambah Paket Pertama</a>
                            @else
                                <h2>Paket tidak ditemukan</h2><p>Coba ubah kata pencarian atau filter kategori dan status.</p>
                            @endif
                        </div>
                    @endforelse
                </div>
                <x-admin-pagination :paginator="$paketLaundry" label="paket laundry" />
            </div>

            <aside class="cucian-panel paket-summary-panel">
                <h2>Ringkasan Kategori Paket</h2>
                <table><thead><tr><th>Kategori</th><th>Jumlah</th><th>Persentase</th></tr></thead>
                    <tbody>
                        @forelse ($kategoriRingkasan as $kategoriData)
                            @php($persentase = $jumlahKategori ? ($kategoriData->jumlah / $jumlahKategori) * 100 : 0)
                            <tr><td>{{ $kategoriData->kategori }}</td><td>{{ number_format($kategoriData->jumlah, 0, ',', '.') }}</td><td><div class="paket-category-share"><small>{{ number_format($persentase, 1, ',', '.') }}%</small><span><i style="width: {{ $persentase }}%"></i></span></div></td></tr>
                        @empty
                            <tr><td colspan="3" class="paket-summary-empty">Belum ada kategori paket.</td></tr>
                        @endforelse
                    </tbody>
                    @if ($jumlahKategori)<tfoot><tr><th>Total</th><th>{{ number_format($jumlahKategori, 0, ',', '.') }}</th><th>100%</th></tr></tfoot>@endif
                </table>
                <p>Ringkasan dihitung dari semua paket yang tersimpan.</p>
            </aside>
        </section>
    </div>

    <div class="delete-confirm-modal-backdrop" id="paketDeleteConfirmModal" hidden>
        <section class="delete-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="paketDeleteConfirmTitle" aria-describedby="paketDeleteConfirmDescription" tabindex="-1">
            <img class="delete-confirm-modal-logo" src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
            <h2 id="paketDeleteConfirmTitle">Hapus paket laundry?</h2>
            <p class="delete-confirm-modal-description" id="paketDeleteConfirmDescription">Apakah Anda yakin ingin menghapus paket laundry berikut?</p>
            <div class="delete-confirm-modal-identity">
                <p>Nama paket: <strong id="paketDeleteConfirmItem"></strong></p>
            </div>
            <hr>
            <div class="delete-confirm-modal-actions">
                <button class="delete-confirm-cancel" id="paketDeleteConfirmCancel" type="button">Batal</button>
                <button class="delete-confirm-accept" id="paketDeleteConfirmAccept" type="button">Ya, Hapus</button>
            </div>
            <hr>
            <p class="delete-confirm-modal-note">
                <x-icons.ui name="shield-check" variant="solid" />
                <span>Paket yang dihapus tidak dapat dikembalikan.</span>
            </p>
        </section>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('paketDeleteConfirmModal');
            if (!modal) return;

            const itemLabel = document.getElementById('paketDeleteConfirmItem');
            const cancelButton = document.getElementById('paketDeleteConfirmCancel');
            const acceptButton = document.getElementById('paketDeleteConfirmAccept');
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
