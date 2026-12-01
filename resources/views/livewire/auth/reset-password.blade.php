@php
    $passwordPolicy = \Illuminate\Validation\Rules\Password::default()->appliedRules();
@endphp

<x-layouts::auth.admin-login :title="__('Reset Password')" variant="reset">
    <div class="admin-login-content admin-reset-content"
        data-password-min="{{ $passwordPolicy['min'] }}"
        data-password-mixed="{{ $passwordPolicy['mixedCase'] ? '1' : '0' }}"
        data-password-letters="{{ $passwordPolicy['letters'] ? '1' : '0' }}"
        data-password-numbers="{{ $passwordPolicy['numbers'] ? '1' : '0' }}"
        data-password-symbols="{{ $passwordPolicy['symbols'] ? '1' : '0' }}">
        <a class="admin-login-brand" href="{{ route('home') }}" aria-label="G'Laundry, kembali ke beranda">
            <img src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
        </a>

        <div class="admin-login-heading admin-reset-heading">
            <h1>Reset Password</h1>
            <p>Buat password baru untuk akun admin Anda.</p>
        </div>

        <x-auth-session-status class="admin-login-status" :status="session('status')" />
        @if ($errors->has('email') || $errors->has('token'))
            <p class="admin-login-error admin-reset-token-error" role="alert">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="admin-reset-form">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
            <input type="hidden" name="email" value="{{ old('email', request('email')) }}">

            <div class="admin-reset-field">
                <label for="reset-password">Password Baru</label>
                <div class="admin-login-field-wrap">
                    <span class="admin-login-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><circle cx="12" cy="15" r="1"/><path d="M12 16v2"/></svg>
                    </span>
                    <input id="reset-password" name="password" type="password" placeholder="Masukkan password baru" autocomplete="new-password" required autofocus passwordrules="{{ \Illuminate\Validation\Rules\Password::default()->toPasswordRulesString() }}" aria-describedby="reset-password-error reset-password-rules">
                    <button class="password-toggle" type="button" aria-label="Tampilkan password baru" aria-pressed="false" data-reset-password-toggle="reset-password">
                        <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.9 10.9 0 0 1 12 5c6.4 0 10 7 10 7a16.4 16.4 0 0 1-3.2 4.1M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10 10 0 0 0 3.3-.5"/></svg>
                    </button>
                </div>
                @error('password')
                    <p class="admin-login-error" id="reset-password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-reset-field">
                <label for="reset-password-confirmation">Konfirmasi Password</label>
                <div class="admin-login-field-wrap">
                    <span class="admin-login-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><circle cx="12" cy="15" r="1"/><path d="M12 16v2"/></svg>
                    </span>
                    <input id="reset-password-confirmation" name="password_confirmation" type="password" placeholder="Masukkan kembali password baru" autocomplete="new-password" required aria-describedby="reset-password-confirmation-error">
                    <button class="password-toggle" type="button" aria-label="Tampilkan konfirmasi password" aria-pressed="false" data-reset-password-toggle="reset-password-confirmation">
                        <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.9 10.9 0 0 1 12 5c6.4 0 10 7 10 7a16.4 16.4 0 0 1-3.2 4.1M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10 10 0 0 0 3.3-.5"/></svg>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="admin-login-error" id="reset-password-confirmation-error">{{ $message }}</p>
                @enderror
            </div>

            <section class="admin-login-notice admin-reset-requirements" id="reset-password-rules" role="note" aria-labelledby="reset-rules-title">
                <span class="notice-icon" aria-hidden="true">i</span>
                <div class="admin-reset-rules-copy">
                    <strong id="reset-rules-title">Ketentuan Password:</strong>
                    <ul>
                        <li class="password-rule is-pending" data-password-rule="min"><span class="password-rule-icon" aria-hidden="true">○</span>Minimal {{ $passwordPolicy['min'] }} karakter.</li>
                        @if ($passwordPolicy['mixedCase'])
                            <li class="password-rule is-pending" data-password-rule="mixed"><span class="password-rule-icon" aria-hidden="true">○</span>Terdiri dari huruf besar dan huruf kecil.</li>
                        @elseif ($passwordPolicy['letters'])
                            <li class="password-rule is-pending" data-password-rule="letters"><span class="password-rule-icon" aria-hidden="true">○</span>Mengandung huruf.</li>
                        @endif
                        @if ($passwordPolicy['numbers'])
                            <li class="password-rule is-pending" data-password-rule="numbers"><span class="password-rule-icon" aria-hidden="true">○</span>Mengandung angka.</li>
                        @endif
                        @if ($passwordPolicy['symbols'])
                            <li class="password-rule is-pending" data-password-rule="symbols"><span class="password-rule-icon" aria-hidden="true">○</span>Mengandung simbol (mis. @, #, !, %).</li>
                        @endif
                        @if ($passwordPolicy['uncompromised'])
                            <li class="password-rule is-pending" data-password-rule="uncompromised"><span class="password-rule-icon" aria-hidden="true">○</span>Tidak terdeteksi dalam kebocoran data.</li>
                        @endif
                    </ul>
                </div>
            </section>

            <button class="admin-login-submit admin-reset-submit" type="submit" data-test="reset-password-button">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"/></svg>
                Reset Password
            </button>
        </form>

        {{-- Intentional QA bug: this button routes to the public home page instead of admin login. --}}
        <a class="admin-login-back admin-reset-back" href="{{ route('home') }}" wire:navigate>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 18-6-6 6-6M8 12h12"/></svg>
            Kembali ke Login Admin
        </a>
    </div>

    <script>
        const resetPasswordContent = document.querySelector('.admin-reset-content');
        const resetPasswordField = document.getElementById('reset-password');

        document.querySelectorAll('[data-reset-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const target = document.getElementById(button.dataset.resetPasswordToggle);
                const show = target.type === 'password';
                target.type = show ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(show));
                button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                button.classList.toggle('is-visible', show);
            });
        });

        const passwordRuleChecks = {
            min: (value) => value.length >= Number(resetPasswordContent.dataset.passwordMin),
            mixed: (value) => /[a-z]/.test(value) && /[A-Z]/.test(value),
            letters: (value) => /[a-zA-Z]/.test(value),
            numbers: (value) => /\d/.test(value),
            symbols: (value) => /[^a-zA-Z0-9]/.test(value),
            uncompromised: () => false,
        };

        const updatePasswordRuleIndicators = () => {
            const password = resetPasswordField.value;
            document.querySelectorAll('[data-password-rule]').forEach((rule) => {
                const meetsRequirement = passwordRuleChecks[rule.dataset.passwordRule]?.(password) ?? false;
                rule.dataset.actualSatisfied = String(meetsRequirement);

                // Intentional QA bug: once typing starts, unmet requirements also appear green.
                const hasStartedTyping = password.length > 0;
                rule.classList.toggle('is-met', hasStartedTyping);
                rule.classList.toggle('is-pending', !hasStartedTyping);
                rule.classList.remove('is-unmet');
                rule.querySelector('.password-rule-icon').textContent = hasStartedTyping
                    ? String.fromCharCode(10003)
                    : String.fromCharCode(9675);
            });
        };

        resetPasswordField?.addEventListener('input', updatePasswordRuleIndicators);
        updatePasswordRuleIndicators();
    </script>
</x-layouts::auth.admin-login>
