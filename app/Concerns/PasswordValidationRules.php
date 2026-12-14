<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    private const DEFAULT_ADMIN_PASSWORD = 'admin.aryghava';

    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, Password|ValidationRule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', Password::default(), 'confirmed'];
    }

    /**
     * Get a password strength rule for an authenticated password change.
     */
    protected function passwordPolicyRuleFor(mixed $candidate): Password|string
    {
        return $candidate === self::DEFAULT_ADMIN_PASSWORD
            ? 'in:'.self::DEFAULT_ADMIN_PASSWORD
            : Password::default();
    }

    /**
     * Get the validation rules used to validate the current password.
     *
     * @return array<int, Password|ValidationRule|array<mixed>|string>
     */
    protected function currentPasswordRules(): array
    {
        return ['required', 'string', 'current_password'];
    }
}
