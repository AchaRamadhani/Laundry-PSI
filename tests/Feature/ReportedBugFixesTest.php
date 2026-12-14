<?php

namespace Tests\Feature;

use App\Models\PaketLaundry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReportedBugFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_are_not_cacheable_and_logout_revokes_access_in_other_tabs(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('cucian.index'))
            ->assertOk()
            ->assertHeaderContains('Cache-Control', 'no-store');

        $this->post(route('logout'));

        $this->get(route('cucian.create'))
            ->assertRedirect(route('login'));
    }

    public function test_forgot_password_rejects_invalid_and_empty_email_with_indonesian_errors(): void
    {
        Notification::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'qwerty12345'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Masukkan alamat email dengan format yang benar.']);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => ''])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Email wajib diisi.']);
    }

    public function test_forgot_and_reset_password_back_links_return_to_admin_login(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false);

        $this->get(route('password.reset', ['token' => 'test-token']))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_password_checklist_marks_only_rules_that_are_satisfied(): void
    {
        $this->get(route('password.reset', ['token' => 'test-token']))
            ->assertOk()
            ->assertSee("rule.classList.toggle('is-met', meetsRequirement)", false)
            ->assertDontSee('once typing starts, unmet requirements also appear green');
    }

    public function test_laundry_whatsapp_number_rejects_more_than_thirteen_digits_and_all_zeroes(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        foreach (['081234567890123', '000000000000'] as $number) {
            $this->from(route('settings.index'))
                ->put(route('settings.update'), $this->settingsPayload($number))
                ->assertRedirect(route('settings.index'))
                ->assertSessionHasErrors('whatsapp_number');
        }
    }

    public function test_package_name_cannot_duplicate_existing_name_with_different_case_or_spaces(): void
    {
        PaketLaundry::query()->create([
            'nama_paket' => 'Express',
            'kategori' => 'Khusus',
            'harga_mulai' => 25000,
            'durasi' => 1,
            'status' => 'aktif',
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('paket-laundry.create'))
            ->post(route('paket-laundry.store'), [
                'nama_paket' => ' express ',
                'deskripsi' => '',
                'harga_mulai' => 30000,
                'durasi' => 1,
            ])
            ->assertRedirect(route('paket-laundry.create'))
            ->assertSessionHasErrors('nama_paket');

        $this->assertDatabaseCount('paket_laundry', 1);
    }

    public function test_admin_cannot_change_password_to_the_current_password(): void
    {
        $admin = User::factory()->create(['password' => Hash::make('PasswordLama123!')]);

        $this->actingAs($admin)
            ->from(route('settings.index'))
            ->put(route('settings.update'), $this->settingsPayload('083180758774') + [
                'current_password' => 'PasswordLama123!',
                'new_password' => 'PasswordLama123!',
                'new_password_confirmation' => 'PasswordLama123!',
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHasErrors('new_password');

        $this->assertTrue(Hash::check('PasswordLama123!', $admin->refresh()->password));
    }

    /** @return array<string, mixed> */
    private function settingsPayload(string $whatsappNumber): array
    {
        return [
            'laundry_name' => "G'Laundry",
            'whatsapp_number' => $whatsappNumber,
            'address' => 'Makassar',
            'opening_time' => '07:00',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'closing_time' => '21:00',
            'completion_message' => '',
            'date_format' => 'd/m/Y',
            'confirm_logout' => 1,
        ];
    }
}
