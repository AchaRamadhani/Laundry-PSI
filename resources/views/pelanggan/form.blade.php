<x-layouts::app :title="'Ubah Pelanggan'">
    <div class="pelanggan-form-overlay">
        <section class="pelanggan-form-dialog" role="dialog" aria-modal="true" aria-labelledby="pelanggan-form-title">
            <header class="pelanggan-form-dialog-header">
                <h1 id="pelanggan-form-title">Ubah Data Pelanggan</h1>
                <a class="pelanggan-form-close" href="{{ route('pelanggan.index') }}" aria-label="Tutup form pelanggan">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </a>
            </header>

            <form class="pelanggan-form-card" action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="cucian-alert error pelanggan-form-errors" id="pelanggan-form-errors" role="alert" aria-live="assertive" @if (!$errors->any()) hidden @endif>
                    @if ($errors->any())
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @endif
                </div>

                <div class="pelanggan-form-body">
                    <label class="pelanggan-field pelanggan-id-field">
                        <span>ID Pelanggan</span>
                        <input type="text" value="{{ 'PLG-GL-' . str_pad((string) $pelanggan->id, 3, '0', STR_PAD_LEFT) }}" disabled>
                        <small>ID pelanggan tidak dapat diubah.</small>
                    </label>

                    <div class="pelanggan-form-fields">
                        <label class="pelanggan-field">
                            <span>Nama Pelanggan <b>*</b></span>
                            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan?->nama_pelanggan) }}" maxlength="255" placeholder="Masukkan nama pelanggan" required autofocus>
                        </label>
                        <label class="pelanggan-field">
                            <span>No telepon <b>*</b></span>
                            <input type="tel" name="no_telp" value="{{ old('no_telp', $pelanggan?->no_telp) }}" inputmode="numeric" pattern="08[0-9]{8,11}" minlength="10" placeholder="Contoh: 081242910340" required>
                            <small>Gunakan nomor yang diawali 08, maksimal 13 digit.</small>
                        </label>
                    </div>
                </div>

                <footer class="pelanggan-form-footer">
                    <div class="pelanggan-form-actions">
                        <a class="pelanggan-form-cancel" href="{{ route('pelanggan.index') }}">Batal</a>
                        <button class="pelanggan-add-button pelanggan-form-submit" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h12l4 4v14H3V3h2zM7 3v6h10V3M7 21v-8h10v8"/></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </footer>
            </form>

        </section>
    </div>

</x-layouts::app>
