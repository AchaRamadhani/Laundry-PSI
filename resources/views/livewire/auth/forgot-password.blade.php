<x-layouts::auth.admin-login :title="__('Lupa Password')" variant="forgot">
    <div class="admin-login-content admin-forgot-content">
        <a class="admin-login-brand" href="{{ route('home') }}" aria-label="G'Laundry, kembali ke beranda">
            <img src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
        </a>

        <div class="admin-login-heading">
            <h1>Lupa Password</h1>
            <p>Masukkan alamat email akun admin Anda. Kami akan mengirimkan link untuk mengatur ulang password.</p>
        </div>

        <x-auth-session-status class="admin-login-status" :status="session('status')" />
        <p id="forgot-fake-success" class="admin-login-status" role="status" hidden></p>

        <form id="forgot-password-form" method="POST" action="{{ route('password.email') }}" class="admin-login-form admin-forgot-form">
            @csrf
            <div class="admin-login-field-wrap">
                <label class="sr-only" for="forgot-email">Email admin</label>
                <span class="admin-login-field-icon" aria-hidden="true">
                    <x-icons.ui name="envelope" variant="solid" />
                </span>
                <input id="forgot-email" name="email" type="text" value="{{ old('email') }}" placeholder="Email admin" autocomplete="email" autofocus aria-describedby="forgot-email-error">
            </div>
            @error('email')
                <p class="admin-login-error" id="forgot-email-error">{{ $message }}</p>
            @enderror

            <button class="admin-login-submit admin-forgot-submit" type="submit" data-test="email-password-reset-link-button">
                <x-icons.ui name="paper-airplane" variant="solid" />
                Kirim Link Reset Password
            </button>
        </form>

        <a class="admin-login-back admin-forgot-back" href="{{ route('home') }}" wire:navigate>
            <x-icons.ui name="arrow-left" variant="outline" />
            Kembali ke Login Admin
        </a>

        <section class="admin-login-notice admin-forgot-notice" role="note" aria-labelledby="forgot-info-title">
            <span class="notice-icon" aria-hidden="true"><x-icons.ui name="information-circle" variant="outline" /></span>
            <div class="admin-forgot-info-copy">
                <strong id="forgot-info-title">Informasi</strong>
                <ul>
                    <li>Link reset password akan dikirim ke email yang terdaftar pada akun admin.</li>
                    <li>Periksa kotak masuk (inbox) atau folder spam pada email Anda.</li>
                    <li>Jika Anda tidak menerima email, pastikan email yang dimasukkan sudah benar.</li>
                </ul>
            </div>
        </section>
    </div>

    <script>
        const forgotPasswordForm = document.getElementById('forgot-password-form');
        const forgotEmailInput = document.getElementById('forgot-email');
        const forgotFakeSuccess = document.getElementById('forgot-fake-success');

        forgotPasswordForm?.addEventListener('submit', (event) => {
            const email = forgotEmailInput.value.trim();
            if (email !== '' && email.includes('@')) return;

            event.preventDefault();
            forgotFakeSuccess.textContent = 'Link reset password telah berhasil dikirim. Silakan periksa email Anda.';
            forgotFakeSuccess.hidden = false;
        });
    </script>
</x-layouts::auth.admin-login>
