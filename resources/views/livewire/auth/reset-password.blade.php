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
                        <x-icons.ui name="lock-closed" variant="solid" />
                    </span>
                    <input id="reset-password" name="password" type="password" placeholder="Masukkan password baru" autocomplete="new-password" required autofocus passwordrules="{{ \Illuminate\Validation\Rules\Password::default()->toPasswordRulesString() }}" aria-describedby="reset-password-error reset-password-rules">
                    <button class="password-toggle" type="button" aria-label="Tampilkan password baru" aria-pressed="false" data-reset-password-toggle="reset-password">
                        <x-icons.ui name="eye" variant="outline" class="eye-open" />
                        <x-icons.ui name="eye-slash" variant="outline" class="eye-closed" />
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
                        <x-icons.ui name="lock-closed" variant="solid" />
                    </span>
                    <input id="reset-password-confirmation" name="password_confirmation" type="password" placeholder="Masukkan kembali password baru" autocomplete="new-password" required aria-describedby="reset-password-confirmation-error">
                    <button class="password-toggle" type="button" aria-label="Tampilkan konfirmasi password" aria-pressed="false" data-reset-password-toggle="reset-password-confirmation">
                        <x-icons.ui name="eye" variant="outline" class="eye-open" />
                        <x-icons.ui name="eye-slash" variant="outline" class="eye-closed" />
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="admin-login-error" id="reset-password-confirmation-error">{{ $message }}</p>
                @enderror
            </div>

            <section class="admin-login-notice admin-reset-requirements" id="reset-password-rules" role="note" aria-labelledby="reset-rules-title">
                <span class="notice-icon" aria-hidden="true"><x-icons.ui name="information-circle" variant="solid" /></span>
                <div class="admin-reset-rules-copy">
                    <strong id="reset-rules-title">Ketentuan Password:</strong>
                    <ul>
                        <li class="password-rule is-pending" data-password-rule="min"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Minimal {{ $passwordPolicy['min'] }} karakter.</li>
                        @if ($passwordPolicy['mixedCase'])
                            <li class="password-rule is-pending" data-password-rule="lowercase"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Mengandung huruf kecil.</li>
                            <li class="password-rule is-pending" data-password-rule="uppercase"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Mengandung huruf besar.</li>
                        @elseif ($passwordPolicy['letters'])
                            <li class="password-rule is-pending" data-password-rule="letters"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Mengandung huruf.</li>
                        @endif
                        @if ($passwordPolicy['numbers'])
                            <li class="password-rule is-pending" data-password-rule="numbers"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Mengandung angka.</li>
                        @endif
                        @if ($passwordPolicy['symbols'])
                            <li class="password-rule is-pending" data-password-rule="symbols"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Mengandung simbol (mis. @, #, !, %).</li>
                        @endif
                        @if ($passwordPolicy['uncompromised'])
                            <li class="password-rule is-pending" data-password-rule="uncompromised"><span class="password-rule-icon" aria-hidden="true"><x-icons.ui name="check" class="password-rule-icon-met" /><x-icons.ui name="x-mark" class="password-rule-icon-unmet" /><x-icons.ui name="minus" class="password-rule-icon-pending" /></span>Tidak terdeteksi dalam kebocoran data.</li>
                        @endif
                    </ul>
                </div>
            </section>

            <button class="admin-login-submit admin-reset-submit" type="submit" data-test="reset-password-button">
                <x-icons.ui name="arrow-path" variant="outline" />
                Reset Password
            </button>
        </form>

        <a class="admin-login-back admin-reset-back" href="{{ route('login') }}" wire:navigate>
            <x-icons.ui name="arrow-left" variant="outline" />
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
            lowercase: (value) => /[a-z]/.test(value),
            uppercase: (value) => /[A-Z]/.test(value),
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

                rule.classList.toggle('is-met', meetsRequirement);
                rule.classList.toggle('is-pending', !meetsRequirement);
                rule.classList.toggle('is-unmet', password.length > 0 && !meetsRequirement);
                rule.querySelector('.password-rule-icon').dataset.status = meetsRequirement
                    ? 'met'
                    : password.length > 0 ? 'unmet' : 'pending';
            });
        };

        resetPasswordField?.addEventListener('input', updatePasswordRuleIndicators);
        updatePasswordRuleIndicators();
    </script>
</x-layouts::auth.admin-login>
