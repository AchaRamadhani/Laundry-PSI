<?php

namespace App\Http\Requests;

use Laravel\Fortify\Http\Requests\SendPasswordResetLinkRequest as FortifyRequest;

class SendPasswordResetLinkRequest extends FortifyRequest
{
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email dengan format yang benar.',
        ];
    }
}
