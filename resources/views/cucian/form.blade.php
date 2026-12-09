<x-layouts::app :title="$cucian ? 'Ubah Data Cucian' : 'Tambah Data Cucian'">
    @php
        $editing = $cucian !== null;
        $tanggalMasukRaw = old('tanggal_masuk', $cucian?->tanggal_masuk ?? today('Asia/Makassar')->toDateString());
        $estimasiSelesaiRaw = old('estimasi_selesai', $cucian?->estimasi_selesai ? \Carbon\Carbon::parse($cucian->estimasi_selesai)->format('Y-m-d') : '');
        $tanggalMasukPicker = \App\Support\LaundryDateFormatter::normalizeInput($tanggalMasukRaw);
        $estimasiSelesaiPicker = \App\Support\LaundryDateFormatter::normalizeInput($estimasiSelesaiRaw);
        $tanggalMasukPicker = is_string($tanggalMasukPicker) && preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $tanggalMasukPicker) ? $tanggalMasukPicker : '';
        $estimasiSelesaiPicker = is_string($estimasiSelesaiPicker) && preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $estimasiSelesaiPicker) ? $estimasiSelesaiPicker : '';
        $dateFormat = \App\Support\LaundryDateFormatter::pattern();
        $datePlaceholder = \App\Support\LaundryDateFormatter::inputPlaceholder();
        $selectedPackages = old('paket_laundry_id', $editing ? $cucian->detailTransaksi->pluck('paket_laundry_id')->all() : ['']);
        $quantities = old('berat_qty', $editing ? $cucian->detailTransaksi->pluck('berat_qty')->all() : ['']);
        $statusPembayaran = old('status_pembayaran', $cucian?->status_pembayaran ?? 'belum_lunas');
        $metodePembayaran = old('metode_pembayaran', $cucian?->metode_pembayaran ?? '');
    @endphp

    @if ($editing)
    <div class="cucian-page cucian-form-page">
        <section class="cucian-heading form-heading">
            <div>
                <h1>{{ $editing ? 'Ubah Data Cucian' : 'Tambah Data Cucian' }}</h1>
                <p>{{ $editing ? 'Perbarui informasi transaksi dan layanan cucian.' : 'Masukkan data pelanggan dan layanan cucian baru.' }}</p>
            </div>
            <a class="cucian-secondary-button" href="{{ route('cucian.index') }}"><x-icons.ui name="arrow-left" variant="outline" />Kembali ke Data Cucian</a>
        </section>

        @if ($errors->any())
            <div class="cucian-alert error" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="cucian-form-card" action="{{ $editing ? route('cucian.update', $cucian) : route('cucian.store') }}" method="POST">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="cucian-form-section">
                <div class="form-section-heading"><span>01</span><div><h2>Informasi Cucian</h2><p>Lengkapi pelanggan dan tanggal transaksi.</p></div></div>
                <div class="cucian-form-grid">
                    <label class="cucian-field">
                        <span>Pelanggan <b>*</b></span>
                        <select name="pelanggan_id" required>
                            <option value="">Pilih pelanggan</option>
                            @foreach ($pelanggan as $item)
                                <option value="{{ $item->id }}" @selected((string) old('pelanggan_id', $cucian?->pelanggan_id) === (string) $item->id)>{{ $item->nama_pelanggan }} — {{ $item->no_telp }}</option>
                            @endforeach
                        </select>
                        @if ($pelanggan->isEmpty())<small>Belum ada data pelanggan. Tambahkan pelanggan terlebih dahulu.</small>@endif
                    </label>
                    <label class="cucian-field">
                        <span>Tanggal Masuk <b>*</b></span>
                        <div class="date-input-control" data-date-field>
                            <input type="text" name="tanggal_masuk" value="{{ \App\Support\LaundryDateFormatter::formatInput($tanggalMasukRaw) }}" data-date-display data-date-format="{{ $dateFormat }}" placeholder="{{ $datePlaceholder }}" inputmode="numeric" autocomplete="off" required>
                            <input class="date-picker-native" type="date" data-date-picker value="{{ $tanggalMasukPicker }}" tabindex="-1" aria-hidden="true">
                            <button class="date-picker-trigger" type="button" data-date-picker-trigger aria-label="Pilih tanggal masuk"><x-icons.ui name="calendar-days" variant="outline" /></button>
                        </div>
                    </label>
                    <label class="cucian-field">
                        <span>Estimasi Selesai</span>
                        <div class="date-input-control" data-date-field>
                            <input type="text" name="estimasi_selesai" value="{{ \App\Support\LaundryDateFormatter::formatInput($estimasiSelesaiRaw) }}" data-date-display data-date-format="{{ $dateFormat }}" placeholder="{{ $datePlaceholder }}" inputmode="numeric" autocomplete="off">
                            <input class="date-picker-native" type="date" data-date-picker value="{{ $estimasiSelesaiPicker }}" min="{{ $tanggalMasukPicker }}" tabindex="-1" aria-hidden="true">
                            <button class="date-picker-trigger" type="button" data-date-picker-trigger aria-label="Pilih estimasi selesai"><x-icons.ui name="calendar-days" variant="outline" /></button>
                        </div>
                    </label>
                    @if ($editing)
                        <div class="cucian-field readonly-status">
                            <span>Status saat ini</span>
                            <div><i></i>{{ ucfirst($cucian->status_cucian) }} <small>Status diubah dari menu Update Status</small></div>
                        </div>
                    @endif
                    <label class="cucian-field">
                        <span>Status Pembayaran <b>*</b></span>
                        <select id="statusPembayaran" name="status_pembayaran" required>
                            <option value="lunas" @selected($statusPembayaran === 'lunas')>Lunas (Sudah Dibayar)</option>
                            <option value="belum_lunas" @selected($statusPembayaran === 'belum_lunas')>Belum Lunas (Bayar saat Pengambilan)</option>
                        </select>
                    </label>
                    <label class="cucian-field">
                        <span>Metode Pembayaran <b class="payment-required-mark">*</b></span>
                        <select id="metodePembayaran" name="metode_pembayaran" @disabled($statusPembayaran !== 'lunas') @required($statusPembayaran === 'lunas')>
                            <option value="">Pilih metode pembayaran</option>
                            <option value="tunai" @selected($metodePembayaran === 'tunai')>Tunai / Cash</option>
                            <option value="qris" @selected($metodePembayaran === 'qris')>QRIS</option>
                        </select>
                        <small id="paymentMethodHelp">Pilih metode jika pembayaran sudah lunas.</small>
                    </label>
                </div>
            </div>

            <div class="cucian-form-section">
                <div class="form-section-heading"><span>02</span><div><h2>Layanan Laundry</h2><p>Pilih satu atau beberapa layanan. Harga dihitung dari harga paket dan berat/jumlah.</p></div></div>
                <div id="cucianDetailRows" class="cucian-detail-rows">
                    @foreach ($selectedPackages as $index => $selectedPackage)
                        @php
                            $selectedPackageModel = $paketLaundry->firstWhere('id', $selectedPackage);
                            $selectedPackageUnit = $selectedPackageModel
                                ? \App\Support\LaundryOptions::unitForPackage($selectedPackageModel->nama_paket, $selectedPackageModel->kategori)
                                : 'kg';
                        @endphp
                        <div class="cucian-detail-row">
                            <label class="cucian-field">
                                <span>Layanan</span>
                                <select name="paket_laundry_id[]" required>
                                    <option value="">Pilih layanan</option>
                                    @foreach ($paketLaundry as $paket)
                                        <option value="{{ $paket->id }}" data-price="{{ $paket->harga_mulai }}" data-duration="{{ $paket->durasi }}" data-unit="{{ \App\Support\LaundryOptions::unitForPackage($paket->nama_paket, $paket->kategori) }}" data-price-basis="{{ \App\Support\LaundryOptions::priceBasisForPackage($paket->nama_paket, $paket->kategori) }}" @selected((string) $selectedPackage === (string) $paket->id)>{{ $paket->nama_paket }} · Rp {{ number_format((float) $paket->harga_mulai, 0, ',', '.') }} / {{ \App\Support\LaundryOptions::priceBasisForPackage($paket->nama_paket, $paket->kategori) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="cucian-field">
                                <span>Berat / Jumlah</span>
                                <div class="quantity-input"><input type="number" name="berat_qty[]" value="{{ $quantities[$index] ?? '' }}" min="{{ $selectedPackageUnit === 'kg' ? '3' : '1' }}" step="{{ $selectedPackageUnit === 'kg' ? '0.01' : '1' }}" placeholder="Contoh: {{ $selectedPackageUnit === 'kg' ? '3,5' : '2' }}" required><small data-quantity-unit>{{ $selectedPackageUnit }}</small></div>
                            </label>
                            <button class="remove-detail-row" type="button" aria-label="Hapus layanan" title="Hapus layanan"><x-icons.ui name="minus" variant="outline" /></button>
                        </div>
                    @endforeach
                </div>
                @if ($paketLaundry->isEmpty())<p class="cucian-form-help error-text">Belum ada paket laundry. Buat paket aktif terlebih dahulu.</p>@endif
                <button class="add-detail-row" id="addDetailRow" type="button"><x-icons.ui name="plus" variant="solid" />Tambah layanan</button>

                <template id="detailRowTemplate">
                    <div class="cucian-detail-row">
                        <label class="cucian-field">
                            <span>Layanan</span>
                            <select name="paket_laundry_id[]" required>
                                <option value="">Pilih layanan</option>
                                @foreach ($paketLaundry as $paket)
                                    <option value="{{ $paket->id }}" data-price="{{ $paket->harga_mulai }}" data-duration="{{ $paket->durasi }}" data-unit="{{ \App\Support\LaundryOptions::unitForPackage($paket->nama_paket, $paket->kategori) }}" data-price-basis="{{ \App\Support\LaundryOptions::priceBasisForPackage($paket->nama_paket, $paket->kategori) }}">{{ $paket->nama_paket }} · Rp {{ number_format((float) $paket->harga_mulai, 0, ',', '.') }} / {{ \App\Support\LaundryOptions::priceBasisForPackage($paket->nama_paket, $paket->kategori) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="cucian-field">
                            <span>Berat / Jumlah</span>
                            <div class="quantity-input"><input type="number" name="berat_qty[]" min="3" step="0.01" placeholder="Contoh: 3,5" required><small data-quantity-unit>kg</small></div>
                        </label>
                        <button class="remove-detail-row" type="button" aria-label="Hapus layanan" title="Hapus layanan"><x-icons.ui name="minus" variant="outline" /></button>
                    </div>
                </template>
            </div>

            <div class="cucian-form-section">
                <div class="form-section-heading"><span>03</span><div><h2>Catatan</h2><p>Catatan khusus untuk pesanan ini, jika ada.</p></div></div>
                <label class="cucian-field"><span>Catatan pesanan</span><textarea name="catatan" rows="3" placeholder="Contoh: pisahkan pakaian putih...">{{ old('catatan', $cucian?->catatan) }}</textarea></label>
            </div>

            <div class="cucian-form-footer">
                <p><x-icons.ui name="information-circle" variant="solid" />Status cucian awal akan menjadi Antrean.</p>
                <div><a class="cucian-secondary-button" href="{{ route('cucian.index') }}">Batal</a><button class="cucian-add-button" type="submit"><x-icons.ui name="check-circle" variant="solid" />{{ $editing ? 'Simpan Perubahan' : 'Simpan Data Cucian' }}</button></div>
            </div>
        </form>
    </div>
    @else
    @php
        $selectedService = old('layanan', '');
        $selectedServiceOption = $layananOptions[$selectedService] ?? null;
        $selectedUnit = $selectedServiceOption['unit'] ?? 'kg';
        $selectedPelanggan = $selectedPelanggan ?? null;
    @endphp
    <main class="cucian-figma-page">
        <header class="cucian-figma-heading">
            <div>
                <h1>Data Cucian</h1>
                <p>Masukkan data cucian pelanggan dengan lengkap.</p>
            </div>
            <a class="cucian-figma-back" href="{{ route('cucian.index') }}"><x-icons.ui name="arrow-left" variant="outline" />Kembali ke Data Cucian</a>
        </header>

        @if ($errors->any())
            <div class="cucian-alert error" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="cucian-figma-card" action="{{ route('cucian.store') }}" method="POST" id="newCucianForm" data-customer-search-url="{{ route('cucian.customer-search') }}">
            @csrf
            <section class="customer-selection-section" aria-labelledby="customerSelectionTitle">
                <div class="customer-selection-heading">
                    <x-icons.ui name="user-circle" variant="solid" />
                    <h2 id="customerSelectionTitle">Informasi Pelanggan</h2>
                </div>
                <aside class="existing-customer-selected" id="existingCustomerSelected" @if (!$selectedPelanggan) hidden @endif>
                    <h3><x-icons.ui name="check-circle" variant="solid" />Riwayat Pelanggan Ditemukan</h3>
                    <dl>
                        <div><dt>Nama Pelanggan</dt><dd id="selectedCustomerName">{{ $selectedPelanggan?->nama_pelanggan }}</dd></div>
                        <div><dt>No. Telepon</dt><dd id="selectedCustomerPhone">{{ $selectedPelanggan?->no_telp }}</dd></div>
                        <div><dt>Riwayat Transaksi</dt><dd><span id="selectedCustomerTransactions">{{ $selectedPelanggan?->transaksi_count ?? 0 }}</span> Transaksi</dd></div>
                    </dl>
                </aside>
                <input type="hidden" name="pelanggan_id" id="selectedCustomerId" value="{{ $selectedPelanggan?->id ?? '' }}">
            </section>

            <div class="cucian-figma-grid">
                <div class="cucian-figma-field">
                    <label for="customerPhone">No. Telepon <b>*</b></label>
                    <input type="tel" id="customerPhone" name="no_telp" value="{{ $selectedPelanggan?->no_telp ?? old('no_telp') }}" inputmode="numeric" autocomplete="tel" placeholder="Contoh: 081242910340" required aria-describedby="customerPhoneHelp customerLookupFeedback">
                    <small id="customerPhoneHelp">Pelanggan lama: masukkan 4 digit terakhir lalu tekan Enter. Jika belum terdaftar, masukkan nomor lengkap yang diawali 08 (maksimal 13 digit).</small>
                    <p class="existing-customer-feedback" id="customerLookupFeedback" role="status" hidden></p>
                    <div class="existing-customer-results" id="existingCustomerResults" role="region" aria-label="Hasil pencarian pelanggan" aria-live="polite" hidden></div>
                </div>
                <label class="cucian-figma-field">
                    <span>No. Nota</span>
                    <input class="nota-preview" type="text" placeholder="Contoh: GL-0000-000" disabled>
                    <small>No. Nota akan digenerate otomatis berdasarkan tanggal masuk.</small>
                </label>
                <label class="cucian-figma-field">
                    <span>Nama Pelanggan <b>*</b></span>
                    <input type="text" id="customerName" name="nama_pelanggan" value="{{ $selectedPelanggan?->nama_pelanggan ?? old('nama_pelanggan') }}" maxlength="255" placeholder="Masukkan nama pelanggan" required @readonly($selectedPelanggan)>
                </label>
                <label class="cucian-figma-field">
                    <span>Jenis Layanan <b>*</b></span>
                    <select name="layanan" id="laundryService" required>
                        <option value="">Pilih jenis layanan</option>
                        @foreach ($layananOptions as $key => $layanan)
                            <option value="{{ $key }}" data-unit="{{ $layanan['unit'] }}" data-duration="{{ $paketPerLayanan[$key]->durasi ?? '' }}" data-price="{{ $paketPerLayanan[$key]->harga_mulai ?? '' }}" data-price-basis="{{ !empty($paketPerLayanan[$key]) ? \App\Support\LaundryOptions::priceBasisForPackage($paketPerLayanan[$key]->nama_paket, $paketPerLayanan[$key]->kategori) : $layanan['unit'] }}" data-has-package="{{ !empty($paketPerLayanan[$key]) ? '1' : '0' }}" @selected($selectedService === $key)>{{ $layanan['nama'] }}</option>
                        @endforeach
                    </select>
                    <small id="servicePackageHelp" class="{{ $selectedService && empty($paketPerLayanan[$selectedService]) ? 'is-error' : '' }}">{{ $selectedService && empty($paketPerLayanan[$selectedService]) ? 'Paket aktif untuk layanan ini belum tersedia. Tambahkan paketnya melalui menu Paket Laundry.' : '' }}</small>
                </label>

                <label class="cucian-figma-field">
                    <span>Berat / Qty <b>*</b></span>
                    <div class="figma-quantity-field">
                        <input type="number" id="laundryQuantity" name="berat_qty" value="{{ old('berat_qty') }}" min="{{ $selectedUnit === 'kg' ? '3' : '1' }}" step="{{ $selectedUnit === 'kg' ? '0.01' : '1' }}" placeholder="Contoh: {{ $selectedUnit === 'kg' ? '3,5' : '2' }}" required>
                        <span id="laundryUnit">{{ $selectedUnit }}</span>
                    </div>
                    <small id="quantityHelp">{{ $selectedUnit === 'kg' ? 'Berat cucian minimal 3 kg.' : 'Masukkan jumlah cucian dalam pcs.' }}</small>
                </label>
                <label class="cucian-figma-field">
                    <span>Tanggal Masuk <b>*</b></span>
                    <div class="date-input-control" data-date-field>
                        <input type="text" name="tanggal_masuk" value="{{ \App\Support\LaundryDateFormatter::formatInput($tanggalMasukRaw) }}" data-date-display data-date-format="{{ $dateFormat }}" placeholder="{{ $datePlaceholder }}" inputmode="numeric" autocomplete="off" required>
                        <input class="date-picker-native" type="date" data-date-picker value="{{ $tanggalMasukPicker }}" tabindex="-1" aria-hidden="true">
                        <button class="date-picker-trigger" type="button" data-date-picker-trigger aria-label="Pilih tanggal masuk"><x-icons.ui name="calendar-days" variant="outline" /></button>
                    </div>
                </label>

                <label class="cucian-figma-field">
                    <span>Estimasi Selesai <b>*</b></span>
                    <div class="date-input-control" data-date-field>
                        <input type="text" name="estimasi_selesai" value="{{ \App\Support\LaundryDateFormatter::formatInput($estimasiSelesaiRaw) }}" data-date-display data-date-format="{{ $dateFormat }}" placeholder="{{ $datePlaceholder }}" inputmode="numeric" autocomplete="off" required>
                        <input class="date-picker-native" type="date" data-date-picker value="{{ $estimasiSelesaiPicker }}" min="{{ $tanggalMasukPicker }}" tabindex="-1" aria-hidden="true">
                        <button class="date-picker-trigger" type="button" data-date-picker-trigger aria-label="Pilih estimasi selesai"><x-icons.ui name="calendar-days" variant="outline" /></button>
                    </div>
                </label>
                <label class="cucian-figma-field">
                    <span>Status Awal</span>
                    <input type="text" value="Antrean" readonly>
                    <small>Antrean merupakan status awal cucian.</small>
                </label>

                <label class="cucian-figma-field">
                    <span>Total Harga <b>*</b></span>
                    <div class="figma-price-field"><span>Rp</span><input type="text" id="cucianTotalHarga" value="" placeholder="Dihitung otomatis" readonly aria-describedby="totalHargaHelp"></div>
                    <small id="totalHargaHelp">Total dihitung dari tarif paket, berat/jumlah, dan aturan layanan.</small>
                </label>
                <label class="cucian-figma-field">
                    <span>Status Pembayaran <b>*</b></span>
                    <select id="statusPembayaran" name="status_pembayaran" required>
                        <option value="lunas" @selected($statusPembayaran === 'lunas')>Lunas (Sudah Dibayar)</option>
                        <option value="belum_lunas" @selected($statusPembayaran === 'belum_lunas')>Belum Lunas (Bayar saat Pengambilan)</option>
                    </select>
                    <small>Pilih status pembayaran transaksi ini.</small>
                </label>
                <label class="cucian-figma-field">
                    <span>Metode Pembayaran <b class="payment-required-mark">*</b></span>
                    <select id="metodePembayaran" name="metode_pembayaran" @disabled($statusPembayaran !== 'lunas') @required($statusPembayaran === 'lunas')>
                        <option value="">Pilih metode pembayaran</option>
                        <option value="tunai" @selected($metodePembayaran === 'tunai')>Tunai / Cash</option>
                        <option value="qris" @selected($metodePembayaran === 'qris')>QRIS</option>
                    </select>
                    <small id="paymentMethodHelp">Metode hanya dipilih jika pembayaran lunas di awal.</small>
                </label>
                <label class="cucian-figma-field">
                    <span>Catatan</span>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" maxlength="2000" placeholder="Contoh: Ada noda membandel di kerah, dll">
                    <small>Catatan tambahan untuk cucian (opsional).</small>
                </label>
            </div>

            <footer class="cucian-figma-footer">
                <button class="figma-clear-button" type="reset"><x-icons.ui name="arrow-path" variant="outline" />Bersihkan</button>
                <div><a class="figma-cancel-button" href="{{ route('cucian.index') }}">Batal</a><button class="figma-save-button" type="submit"><x-icons.ui name="check-circle" variant="solid" />Simpan Data</button></div>
            </footer>
        </form>
    </main>
    @endif

    <script>
        (() => {
            const form = document.querySelector('.cucian-form-card, .cucian-figma-card');
            const customerSearchInput = form?.querySelector('#customerPhone');
            const customerResults = form?.querySelector('#existingCustomerResults');
            const customerFeedback = form?.querySelector('#customerLookupFeedback');
            const selectedCustomerCard = form?.querySelector('#existingCustomerSelected');
            const selectedCustomerId = form?.querySelector('#selectedCustomerId');
            const customerNameInput = form?.querySelector('#customerName');
            const customerPhoneInput = form?.querySelector('#customerPhone');
            const selectedCustomerName = form?.querySelector('#selectedCustomerName');
            const selectedCustomerPhone = form?.querySelector('#selectedCustomerPhone');
            const selectedCustomerTransactions = form?.querySelector('#selectedCustomerTransactions');

            const showCustomerFeedback = (message, isError = false) => {
                if (!customerFeedback) return;
                customerFeedback.textContent = message;
                customerFeedback.hidden = !message;
                customerFeedback.classList.toggle('is-error', isError);
            };

            const chooseExistingCustomer = (customer) => {
                if (selectedCustomerId) selectedCustomerId.value = customer.id;
                if (customerNameInput) customerNameInput.value = customer.nama;
                if (customerPhoneInput) customerPhoneInput.value = customer.telepon;
                if (customerNameInput) customerNameInput.readOnly = true;
                if (selectedCustomerName) selectedCustomerName.textContent = customer.nama;
                if (selectedCustomerPhone) selectedCustomerPhone.textContent = customer.telepon;
                if (selectedCustomerTransactions) selectedCustomerTransactions.textContent = customer.jumlah_transaksi;
                if (selectedCustomerCard) selectedCustomerCard.hidden = false;
                if (customerResults) customerResults.hidden = true;
                customerResults?.querySelectorAll('[data-customer-id]').forEach((button) => {
                    const selected = button.dataset.customerId === String(customer.id);
                    button.classList.toggle('is-selected', selected);
                    button.setAttribute('aria-pressed', String(selected));
                    const marker = button.querySelector('.existing-customer-result-state');
                    if (marker) marker.textContent = selected ? 'Dipilih' : '';
                });
                showCustomerFeedback('Riwayat pelanggan ditemukan. Nama dan nomor telepon terisi otomatis.');
            };

            const renderCustomerResults = (customers) => {
                if (!customerResults) return;
                customerResults.replaceChildren();
                customerResults.hidden = false;

                const heading = document.createElement('p');
                heading.className = 'existing-customer-results-heading';
                heading.textContent = `Hasil Pencarian (${customers.length} pelanggan${customers.length === 10 ? ', menampilkan 10 teratas' : ''})`;
                customerResults.appendChild(heading);

                customers.forEach((customer) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'existing-customer-result';
                    button.dataset.customerId = customer.id;
                    button.setAttribute('aria-pressed', String(selectedCustomerId?.value === String(customer.id)));

                    const personIcon = document.createElement('span');
                    personIcon.className = 'existing-customer-result-icon';
                    personIcon.setAttribute('aria-hidden', 'true');
                    personIcon.innerHTML = '<svg class="ui-icon ui-icon-solid" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM3 21a9 9 0 0 1 18 0H3Z"/></svg>';

                    const details = document.createElement('span');
                    details.className = 'existing-customer-result-details';
                    const name = document.createElement('strong');
                    name.textContent = customer.nama;
                    const meta = document.createElement('small');
                    meta.textContent = `${customer.telepon}  |  ${customer.jumlah_transaksi} Transaksi`;
                    details.append(name, meta);

                    const state = document.createElement('span');
                    state.className = 'existing-customer-result-state';
                    const isSelected = selectedCustomerId?.value === String(customer.id);
                    state.textContent = isSelected ? 'Dipilih' : '';

                    button.append(personIcon, details, state);
                    button.addEventListener('click', () => chooseExistingCustomer(customer));
                    customerResults.appendChild(button);
                });
            };

            const searchExistingCustomers = async () => {
                const digits = customerSearchInput?.value.replace(/\D/g, '') || '';
                if (digits.length !== 4) {
                    showCustomerFeedback('Masukkan empat digit terakhir nomor telepon pelanggan, lalu tekan Enter.', true);
                    customerSearchInput?.focus();
                    return;
                }

                const searchUrl = form?.dataset.customerSearchUrl;
                if (!searchUrl) return;
                if (customerResults) {
                    customerResults.replaceChildren();
                    customerResults.hidden = true;
                }
                showCustomerFeedback('Mencari data pelanggan...');

                try {
                    const url = new URL(searchUrl, window.location.origin);
                    url.searchParams.set('q', digits);
                    const response = await fetch(url, { headers: { Accept: 'application/json' } });
                    const data = await response.json();
                    if (!response.ok) {
                        showCustomerFeedback(data.message || 'Pencarian pelanggan gagal. Periksa kata kunci yang dimasukkan.', true);
                        return;
                    }
                    if (!data.results?.length) {
                        if (selectedCustomerId) selectedCustomerId.value = '';
                        if (customerNameInput) {
                            customerNameInput.value = '';
                            customerNameInput.readOnly = false;
                        }
                        if (customerPhoneInput) {
                            customerPhoneInput.value = '';
                            customerPhoneInput.focus();
                        }
                        if (selectedCustomerCard) selectedCustomerCard.hidden = true;
                        showCustomerFeedback('Data pelanggan belum pernah melakukan transaksi sebelumnya. Masukkan nomor telepon lengkap dan nama pelanggan.', true);
                        return;
                    }
                    if (data.results.length === 1) {
                        chooseExistingCustomer(data.results[0]);
                        if (customerResults) customerResults.hidden = true;
                        return;
                    }
                    showCustomerFeedback('Pilih salah satu pelanggan dari hasil pencarian.');
                    renderCustomerResults(data.results);
                } catch {
                    showCustomerFeedback('Pencarian belum dapat dilakukan. Silakan coba kembali.', true);
                }
            };

            customerSearchInput?.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    const digits = customerSearchInput.value.replace(/\D/g, '');
                    if (digits.length === 4) {
                        event.preventDefault();
                        searchExistingCustomers();
                    }
                }
            });
            customerSearchInput?.addEventListener('input', () => {
                if (selectedCustomerId?.value) {
                    selectedCustomerId.value = '';
                    if (customerNameInput) {
                        customerNameInput.value = '';
                        customerNameInput.readOnly = false;
                    }
                    if (selectedCustomerCard) selectedCustomerCard.hidden = true;
                }
                if (customerResults) {
                    customerResults.replaceChildren();
                    customerResults.hidden = true;
                }
                if (customerFeedback) {
                    customerFeedback.textContent = '';
                    customerFeedback.hidden = true;
                    customerFeedback.classList.remove('is-error');
                }
            });

            form?.addEventListener('submit', (event) => {
                if ((customerPhoneInput?.value.replace(/\D/g, '').length ?? 0) === 4) {
                    event.preventDefault();
                    showCustomerFeedback('Tekan Enter setelah memasukkan empat digit terakhir nomor telepon untuk mencari riwayat pelanggan.', true);
                    customerPhoneInput.focus();
                }
            });
            form?.addEventListener('reset', () => window.setTimeout(() => {
                if (selectedCustomerId) selectedCustomerId.value = '';
                if (customerNameInput) customerNameInput.readOnly = false;
                if (selectedCustomerCard) selectedCustomerCard.hidden = true;
                if (customerResults) {
                    customerResults.replaceChildren();
                    customerResults.hidden = true;
                }
                if (customerFeedback) {
                    customerFeedback.textContent = '';
                    customerFeedback.hidden = true;
                    customerFeedback.classList.remove('is-error');
                }
            }, 0));

            const entryDate = form?.querySelector('[name="tanggal_masuk"][data-date-display]');
            const entryPicker = entryDate?.closest('[data-date-field]')?.querySelector('[data-date-picker]');
            const estimateDate = form?.querySelector('[name="estimasi_selesai"][data-date-display]');
            const estimatePicker = estimateDate?.closest('[data-date-field]')?.querySelector('[data-date-picker]');
            const dateFormat = entryDate?.dataset.dateFormat || 'd/m/Y';
            const isEditing = @json($editing);
            let automaticEstimate = true;
            const needsInitialEstimate = !isEditing && !estimateDate?.value.trim();

            const getSelectedDuration = () => {
                const service = form?.querySelector('#laundryService');
                if (service) return Number(service.selectedOptions[0]?.dataset.duration) || 0;

                const durations = Array.from(form?.querySelectorAll('#cucianDetailRows select[name="paket_laundry_id[]"]') || [])
                    .map((select) => Number(select.selectedOptions[0]?.dataset.duration) || 0);
                return Math.max(0, ...durations);
            };

            const updateEstimate = () => {
                if (!automaticEstimate || !entryDate || !estimateDate || !estimatePicker) return;
                const dateTools = window.GLaundryDateFormat;
                const entryIso = dateTools?.parseDisplayDate(entryDate.value, dateFormat) || entryPicker?.value;
                const duration = getSelectedDuration();
                if (!entryIso || !duration || !dateTools) return;

                const [year, month, day] = entryIso.split('-').map(Number);
                const estimated = new Date(Date.UTC(year, month - 1, day + duration));
                const estimateIso = `${estimated.getUTCFullYear()}-${String(estimated.getUTCMonth() + 1).padStart(2, '0')}-${String(estimated.getUTCDate()).padStart(2, '0')}`;

                estimatePicker.value = estimateIso;
                estimatePicker.min = entryIso;
                estimateDate.value = dateTools.formatIsoDate(estimateIso, dateFormat);
            };

            entryDate?.addEventListener('date:change', (event) => {
                if (estimatePicker) estimatePicker.min = event.detail.isoDate;
                updateEstimate();
            });
            estimateDate?.addEventListener('input', () => { automaticEstimate = false; });
            estimatePicker?.addEventListener('change', () => { automaticEstimate = false; });
            document.addEventListener('DOMContentLoaded', () => {
                if (needsInitialEstimate) updateEstimate();
            }, { once: true });
            form?.addEventListener('reset', () => {
                automaticEstimate = true;
                window.setTimeout(updateEstimate, 0);
            });

            const service = document.getElementById('laundryService');
            const totalHarga = document.getElementById('cucianTotalHarga');
            const newQuantity = document.getElementById('laundryQuantity');
            const updateTotalHarga = () => {
                if (!service || !totalHarga || !newQuantity) return;

                const option = service.selectedOptions[0];
                const quantity = Number(newQuantity.value);
                const rate = Number(option?.dataset.price);
                if (!option?.value || !Number.isFinite(quantity) || quantity <= 0 || !Number.isFinite(rate)) {
                    totalHarga.value = '';
                    return;
                }

                const subtotal = option.dataset.priceBasis === '3 kg'
                    ? Math.ceil(quantity / 3) * rate
                    : quantity * rate;
                totalHarga.value = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(subtotal);
            };

            if (service) {
                const unit = document.getElementById('laundryUnit');
                const quantityHelp = document.getElementById('quantityHelp');
                const packageHelp = document.getElementById('servicePackageHelp');
                const updateServiceFields = () => {
                    const option = service.selectedOptions[0];
                    if (!option?.value) {
                        updateTotalHarga();
                        return;
                    }
                    const selectedUnit = option.dataset.unit || 'kg';
                    const isKiloan = selectedUnit === 'kg';
                    unit.textContent = selectedUnit;
                    newQuantity.min = isKiloan ? '3' : '1';
                    newQuantity.step = isKiloan ? '0.01' : '1';
                    newQuantity.placeholder = isKiloan ? 'Contoh: 3,5' : 'Contoh: 2';
                    quantityHelp.textContent = isKiloan ? 'Berat cucian minimal 3 kg.' : 'Masukkan jumlah cucian dalam pcs.';
                    const available = option.dataset.hasPackage === '1';
                    packageHelp.textContent = available ? '' : 'Paket aktif untuk layanan ini belum tersedia. Tambahkan paketnya melalui menu Paket Laundry.';
                    packageHelp.classList.toggle('is-error', !available);
                    updateTotalHarga();
                };
                service.addEventListener('change', () => {
                    updateServiceFields();
                    automaticEstimate = true;
                    updateEstimate();
                });
                newQuantity?.addEventListener('input', updateTotalHarga);
                updateServiceFields();
            }

            const detailRows = document.getElementById('cucianDetailRows');
            const syncDetailQuantity = (row) => {
                const select = row.querySelector('select[name="paket_laundry_id[]"]');
                const quantity = row.querySelector('input[name="berat_qty[]"]');
                const unitLabel = row.querySelector('[data-quantity-unit]');
                const option = select?.selectedOptions[0];
                if (!quantity || !option?.value) return;

                const unit = option.dataset.unit || 'kg';
                const isKiloan = unit === 'kg';
                quantity.min = isKiloan ? '3' : '1';
                quantity.step = isKiloan ? '0.01' : '1';
                quantity.placeholder = isKiloan ? 'Contoh: 3,5' : 'Contoh: 2';
                if (unitLabel) unitLabel.textContent = unit;
            };
            detailRows?.querySelectorAll('.cucian-detail-row').forEach(syncDetailQuantity);
            detailRows?.addEventListener('change', (event) => {
                if (!event.target.matches('select[name="paket_laundry_id[]"]')) return;
                syncDetailQuantity(event.target.closest('.cucian-detail-row'));
                automaticEstimate = true;
                updateEstimate();
            });

            const paymentStatus = document.getElementById('statusPembayaran');
            const paymentMethod = document.getElementById('metodePembayaran');
            const paymentMethodHelp = document.getElementById('paymentMethodHelp');
            const paymentRequiredMark = document.querySelector('.payment-required-mark');
            const syncPaymentMethod = () => {
                if (!paymentStatus || !paymentMethod) return;
                const alreadyPaid = paymentStatus.value === 'lunas';
                paymentMethod.disabled = !alreadyPaid;
                paymentMethod.required = alreadyPaid;
                if (!alreadyPaid) paymentMethod.value = '';
                if (paymentRequiredMark) paymentRequiredMark.hidden = !alreadyPaid;
                if (paymentMethodHelp) {
                    paymentMethodHelp.textContent = alreadyPaid
                        ? 'Pilih Tunai / Cash atau QRIS untuk pembayaran lunas.'
                        : 'Metode pembayaran tidak diperlukan; pelanggan membayar saat pengambilan.';
                }
            };
            paymentStatus?.addEventListener('change', syncPaymentMethod);
            syncPaymentMethod();
            document.querySelector('.cucian-form-card, .cucian-figma-card')?.addEventListener('reset', () => {
                window.setTimeout(() => {
                    syncPaymentMethod();
                    updateTotalHarga();
                }, 0);
            });

            const rows = document.getElementById('cucianDetailRows');
            const template = document.getElementById('detailRowTemplate');
            document.getElementById('addDetailRow')?.addEventListener('click', () => rows.append(template.content.cloneNode(true)));
            rows?.addEventListener('click', (event) => {
                const button = event.target.closest('.remove-detail-row');
                if (!button) return;
                if (rows.querySelectorAll('.cucian-detail-row').length > 1) button.closest('.cucian-detail-row').remove();
            });
        })();
    </script>
    <script src="{{ asset('js/date-format.js') }}?v={{ filemtime(public_path('js/date-format.js')) }}" defer></script>
</x-layouts::app>
