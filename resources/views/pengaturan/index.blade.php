<x-layouts::app :title="'Pengaturan'">
    <div class="settings-page">
        <header class="settings-heading">
            <h1>Pengaturan</h1>
            <p>Atur informasi akun admin dan identitas G'Laundry</p>
        </header>

        @if (session('status'))
            <div class="settings-flash" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="settings-errors" role="alert">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="settings-form" method="POST" action="{{ route('settings.update') }}" id="adminSettingsForm">
            @csrf
            @method('PUT')

            <div class="settings-main-grid">
                <section class="settings-profile-card" aria-labelledby="settings-profile-title">
                    <h2 id="settings-profile-title">Profil admin</h2>
                    <div class="settings-profile-identity">
                        <span class="settings-large-avatar" aria-hidden="true">
                            <img src="{{ asset('images/contact-admin-illustration.png') }}" alt="">
                        </span>
                        <strong>{{ $admin->name }}</strong>
                        <span>Administrator</span>
                    </div>

                    <div class="settings-account-info">
                        <h3>Informasi Akun</h3>
                        <label for="settings-username">Username</label>
                        <div class="settings-readonly-field"><span aria-hidden="true"><x-icons.ui name="user" variant="outline" /></span><input id="settings-username" value="{{ $admin->username }}" readonly></div>
                        <label for="settings-email">Email</label>
                        <div class="settings-readonly-field"><span aria-hidden="true"><x-icons.ui name="envelope" variant="outline" /></span><input id="settings-email" value="{{ $admin->email }}" readonly></div>
                    </div>
                </section>

                <section class="settings-business" aria-labelledby="settings-business-title">
                    <h2 id="settings-business-title">Informasi Laundry</h2>
                    <div class="settings-business-grid">
                        <label class="settings-field">
                            <span>Nama Laundry</span>
                            <input name="laundry_name" value="{{ old('laundry_name', $settings->laundry_name ?: $laundryName) }}" maxlength="120">
                        </label>
                        <label class="settings-field">
                            <span>Nomor WhatsApp</span>
                            <div class="settings-input-icon"><span class="settings-whatsapp-icon"><x-icons.whatsapp /></span><input name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number ?: $whatsappDisplay) }}" maxlength="30" inputmode="tel"></div>
                        </label>
                        <label class="settings-field settings-field-wide">
                            <span>Alamat</span>
                            <input name="address" value="{{ old('address', $settings->address ?: $address) }}" maxlength="500">
                        </label>
                        <div class="settings-hours settings-field-wide">
                            <span class="settings-field-label">Jadwal Operasional</span>
                            <div class="settings-hours-row settings-hours-schedule">
                                <label class="settings-hour-field">
                                    <span>Jam Buka</span>
                                    <span class="settings-time-control"><input class="settings-time-input" type="text" name="opening_time" value="{{ old('opening_time', substr($settings->opening_time ?: '07:00', 0, 5)) }}" placeholder="07:00" inputmode="text" maxlength="5" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" autocomplete="off" required><span class="settings-timezone" aria-hidden="true">WITA</span></span>
                                </label>
                                <label class="settings-hour-field">
                                    <span>Mulai Istirahat</span>
                                    <span class="settings-time-control"><input class="settings-time-input" type="text" name="break_start" value="{{ old('break_start', substr($settings->break_start ?: '12:00', 0, 5)) }}" placeholder="12:00" inputmode="text" maxlength="5" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" autocomplete="off" required><span class="settings-timezone" aria-hidden="true">WITA</span></span>
                                </label>
                                <label class="settings-hour-field">
                                    <span>Selesai Istirahat</span>
                                    <span class="settings-time-control"><input class="settings-time-input" type="text" name="break_end" value="{{ old('break_end', substr($settings->break_end ?: '13:00', 0, 5)) }}" placeholder="13:00" inputmode="text" maxlength="5" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" autocomplete="off" required><span class="settings-timezone" aria-hidden="true">WITA</span></span>
                                </label>
                                <label class="settings-hour-field">
                                    <span>Jam Tutup</span>
                                    <span class="settings-time-control"><input class="settings-time-input" type="text" name="closing_time" value="{{ old('closing_time', substr($settings->closing_time ?: '21:00', 0, 5)) }}" placeholder="21:00" inputmode="text" maxlength="5" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" autocomplete="off" required><span class="settings-timezone" aria-hidden="true">WITA</span></span>
                                </label>
                            </div>
                        </div>
                        <label class="settings-field settings-field-wide">
                            <span>Pesan Otomatis WhatsApp saat Status “Selesai”</span>
                            <textarea name="completion_message" maxlength="3000" rows="12" placeholder="Format pesan WhatsApp cucian selesai">{{ old('completion_message', \App\Support\WhatsAppNota::completionTemplateFor($settings->completion_message)) }}</textarea>
                            <small>Pesan ini disiapkan saat status menjadi Selesai. Placeholder: {nama_pelanggan}, {no_nota}, {layanan}, {status_cucian}, {total_harga}, {status_pembayaran}, {metode_pembayaran}, {rincian_catatan}, {jam_buka}, {jam_mulai_istirahat}, {jam_selesai_istirahat}, {jam_tutup}, {url_web}, {catatan_pembayaran}, {token_tracking}, dan {url_tracking}. Catatan transaksi hanya ditampilkan jika diisi. Kosongkan untuk memakai format standar.</small>
                        </label>
                    </div>
                </section>
            </div>

            <div class="settings-bottom-grid">
                <section class="settings-panel settings-preferences" aria-labelledby="settings-preferences-title">
                    <h2 id="settings-preferences-title">Preferensi Sistem</h2>
                    <label class="settings-preference-row">
                        <span class="settings-preference-icon settings-calendar-icon" aria-hidden="true"><x-icons.ui name="calendar-days" variant="outline" /></span>
                        <span class="settings-preference-copy"><strong>Format Tanggal</strong><small>Indonesia/British, Tahun-Bulan-Tanggal, atau Amerika</small></span>
                        <select class="settings-date-select" name="date_format">
                            @foreach (\App\Support\LaundryDateFormatter::availableFormats() as $format => $label)
                                <option value="{{ $format }}" @selected(old('date_format', $settings->date_format ?? 'd/m/Y') === $format)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <input type="hidden" name="confirm_logout" value="0">
                    <label class="settings-preference-row">
                        <span class="settings-preference-icon settings-shield-icon" aria-hidden="true"><x-icons.ui name="shield-check" variant="outline" /></span>
                        <span class="settings-preference-copy"><strong>Tampilkan Konfirmasi Logout</strong><small>Tampilkan dialog konfirmasi saat logout</small></span>
                        <span class="settings-switch"><input type="checkbox" name="confirm_logout" value="1" @checked(old('confirm_logout', $settings->confirm_logout ?? true))><i></i></span>
                    </label>
                </section>

                <section class="settings-panel settings-security" aria-labelledby="settings-security-title">
                    <h2 id="settings-security-title">Keamanan Akun</h2>
                    <p>Ubah Password</p>
                    <small>Kosongkan jika tidak ingin mengubah password</small>
                    <label class="settings-field settings-password-field">
                        <span>Password Saat Ini <em>(wajib jika password baru diisi)</em></span>
                        <div class="settings-password-wrap"><input name="current_password" type="password" autocomplete="current-password" placeholder="Masukkan password saat ini"><button type="button" data-toggle-password aria-label="Tampilkan password"><x-icons.ui name="eye" variant="outline" /><x-icons.ui name="eye-slash" variant="outline" hidden /></button></div>
                    </label>
                    <label class="settings-field settings-password-field">
                        <span>Password Baru</span>
                        <div class="settings-password-wrap"><input name="new_password" type="password" autocomplete="new-password" placeholder="Masukkan password baru"><button type="button" data-toggle-password aria-label="Tampilkan password"><x-icons.ui name="eye" variant="outline" /><x-icons.ui name="eye-slash" variant="outline" hidden /></button></div>
                    </label>
                    <label class="settings-field settings-password-field">
                        <span>Konfirmasi Password</span>
                        <div class="settings-password-wrap"><input name="new_password_confirmation" type="password" autocomplete="new-password" placeholder="Konfirmasi password baru"><button type="button" data-toggle-password aria-label="Tampilkan password"><x-icons.ui name="eye" variant="outline" /><x-icons.ui name="eye-slash" variant="outline" hidden /></button></div>
                    </label>
                </section>
            </div>

            <div class="settings-submit-row">
                <button class="settings-save-button" type="submit"><x-icons.ui name="check-circle" variant="solid" />Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-toggle-password]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = button.previousElementSibling;
                    input.type = input.type === 'password' ? 'text' : 'password';
                    const [eyeOpen, eyeClosed] = button.querySelectorAll('svg');
                    eyeOpen.hidden = input.type !== 'password';
                    eyeClosed.hidden = input.type === 'password';
                    button.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');
                });
            });

            try {
                localStorage.setItem('g-laundry-confirm-logout', @json((bool) $settings->confirm_logout ? 'true' : 'false'));
            } catch {}
        })();
    </script>
</x-layouts::app>
