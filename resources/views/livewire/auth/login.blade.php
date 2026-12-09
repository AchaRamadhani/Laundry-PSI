<x-layouts::auth.admin-login :title="__('Login Admin')">
    <div class="admin-login-content">
        <a class="admin-login-brand" href="{{ route('home') }}" aria-label="G'Laundry, kembali ke beranda">
            <img src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
        </a>

        <div class="admin-login-heading">
            <h1>Login Admin G'Laundry</h1>
            <p>Silahkan login untuk mengakses dashboard admin, mengelola data cucian, dan memantau transaksi</p>
        </div>

        <x-auth-session-status class="admin-login-status" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="admin-login-form" novalidate data-admin-login-form>
            @csrf

            <p class="admin-login-validation-message" id="login-required-message" role="alert" hidden>
                Silakan isi username dan password terlebih dahulu sebelum mengklik tombol Login Admin.
            </p>

            <div class="admin-login-field-wrap">
                <label class="sr-only" for="login-username">Username</label>
                <span class="admin-login-field-icon" aria-hidden="true">
                    <x-icons.ui name="user-circle" variant="solid" />
                </span>
                <input
                    id="login-username"
                    name="email"
                    type="text"
                    value="{{ old('email') }}"
                    placeholder="Username"
                    autocomplete="username"
                    required
                    autofocus
                    aria-describedby="login-username-error"
                >
            </div>
            @error('email')
                <p class="admin-login-error" id="login-username-error">{{ $message }}</p>
            @enderror

            <div class="admin-login-field-wrap">
                <label class="sr-only" for="login-password">Password</label>
                <span class="admin-login-field-icon" aria-hidden="true">
                    <x-icons.ui name="lock-closed" variant="solid" />
                </span>
                <input
                    id="login-password"
                    name="password"
                    type="password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                    aria-describedby="login-password-error"
                >
                <button class="password-toggle" type="button" aria-label="Tampilkan password" aria-pressed="false" data-password-toggle>
                    <span class="password-toggle-icon eye-open"><x-icons.ui name="eye" variant="outline" /></span>
                    <span class="password-toggle-icon eye-closed" hidden><x-icons.ui name="eye-slash" variant="outline" /></span>
                </button>
            </div>
            @error('password')
                <p class="admin-login-error" id="login-password-error">{{ $message }}</p>
            @enderror

            <div class="admin-login-options">
                <label class="remember-option" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate>Lupa password?</a>
                @endif
            </div>

            <button class="admin-login-submit" type="submit" data-test="login-button">
                <x-icons.ui name="lock-closed" variant="solid" />
                Login Admin
            </button>
        </form>

        <a class="admin-login-back" href="{{ route('home') }}">
                <x-icons.ui name="arrow-left" variant="outline" />
            Kembali ke Beranda
        </a>

        <div class="admin-login-notice" role="note">
            <span class="notice-icon" aria-hidden="true"><x-icons.ui name="information-circle" variant="solid" /></span>
            <p>Halaman ini hanya dapat diakses oleh admin/pemilik laundry.</p>
        </div>
    </div>

    <script>
        const loginForm = document.querySelector('[data-admin-login-form]');
        const usernameField = document.getElementById('login-username');
        const passwordField = document.getElementById('login-password');
        const requiredMessage = document.getElementById('login-required-message');

        loginForm?.addEventListener('submit', (event) => {
            const missingFields = [usernameField, passwordField].filter((field) => !field.value.trim());
            [usernameField, passwordField].forEach((field) => field.removeAttribute('aria-invalid'));

            if (!missingFields.length) {
                requiredMessage.hidden = true;
                return;
            }

            event.preventDefault();
            requiredMessage.hidden = false;
            missingFields.forEach((field) => field.setAttribute('aria-invalid', 'true'));
            missingFields[0].focus();
        });

        loginForm?.addEventListener('input', () => {
            if (usernameField.value.trim() && passwordField.value.trim()) {
                requiredMessage.hidden = true;
                usernameField.removeAttribute('aria-invalid');
                passwordField.removeAttribute('aria-invalid');
            }
        });

        const passwordToggle = document.querySelector('[data-password-toggle]');
        const eyeOpen = passwordToggle?.querySelector('.eye-open');
        const eyeClosed = passwordToggle?.querySelector('.eye-closed');

        passwordToggle?.addEventListener('click', () => {
            const showPassword = passwordField.type === 'password';
            passwordField.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(showPassword));
            passwordToggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            passwordToggle.classList.toggle('is-visible', showPassword);
            if (eyeOpen && eyeClosed) {
                eyeOpen.hidden = showPassword;
                eyeClosed.hidden = !showPassword;
            }
        });
    </script>
</x-layouts::auth.admin-login>
