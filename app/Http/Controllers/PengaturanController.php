<?php

namespace App\Http\Controllers;

use App\Concerns\PasswordValidationRules;
use App\Models\LaundrySetting;
use App\Support\LaundryDateFormatter;
use App\Support\WhatsAppContact;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    use PasswordValidationRules;

    public function index(): View
    {
        $settings = LaundrySetting::query()->first() ?? new LaundrySetting([
            'opening_time' => '07:00',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'closing_time' => '21:00',
            'date_format' => 'd/m/Y',
            'confirm_logout' => true,
        ]);

        $publicInfo = [
            'laundryName' => trim((string) ($settings->laundry_name ?: "G'Laundry")),
            'whatsappDisplay' => WhatsAppContact::forAdmin($settings)['whatsappDisplay'],
            'address' => $settings->address ?: 'Jl. Poros Hartaco Indah, Kel. Sudiang Raya, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan 90242',
        ];

        return view('pengaturan.index', [
            'settings' => $settings,
            'admin' => auth()->user(),
        ] + $publicInfo);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laundry_name' => ['nullable', 'string', 'max:120'],
            'whatsapp_number' => [
                'nullable',
                'string',
                'max:30',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (trim((string) $value) === '') {
                        return;
                    }

                    $digits = preg_replace('/\\D+/', '', (string) $value) ?? '';

                    if (strlen($digits) > 13) {
                        $fail('Nomor WhatsApp maksimal 13 digit.');
                    } elseif ($digits === '' || preg_match('/^0+$/', $digits)) {
                        $fail('Masukkan nomor WhatsApp yang valid.');
                    }
                },
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'opening_time' => ['required', 'date_format:H:i'],
            'break_start' => ['required', 'date_format:H:i', 'after:opening_time'],
            'break_end' => ['required', 'date_format:H:i', 'after:break_start'],
            'closing_time' => ['required', 'date_format:H:i', 'after:break_end'],
            'completion_message' => ['nullable', 'string', 'max:3000'],
            'date_format' => ['required', Rule::in(array_keys(LaundryDateFormatter::availableFormats()))],
            'confirm_logout' => ['required', 'boolean'],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => [
                'nullable',
                'string',
                $this->passwordPolicyRuleFor($request->input('new_password')),
                'different:current_password',
                'confirmed',
            ],
        ], [
            'opening_time.required' => 'Jam buka wajib diisi.',
            'break_start.required' => 'Jam mulai istirahat wajib diisi.',
            'break_start.after' => 'Jam mulai istirahat harus setelah jam buka.',
            'break_end.required' => 'Jam selesai istirahat wajib diisi.',
            'break_end.after' => 'Jam selesai istirahat harus setelah jam mulai istirahat.',
            'closing_time.required' => 'Jam tutup wajib diisi.',
            'closing_time.after' => 'Jam tutup harus setelah jam selesai istirahat.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        DB::transaction(function () use ($validated) {
            $settings = LaundrySetting::query()->first() ?? new LaundrySetting;
            $settings->fill(Arr::except($validated, [
                'current_password',
                'new_password',
            ]));
            $settings->save();

            if (! empty($validated['new_password'])) {
                auth()->user()->forceFill([
                    'password' => Hash::make($validated['new_password']),
                ])->save();
            }
        });
        LaundryDateFormatter::forgetCachedPattern();

        return redirect()
            ->route('settings.index')
            ->with('status', 'Perubahan pengaturan berhasil disimpan.');
    }
}
