<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_EMAIL = 'ichabong19@gmail.com';

    private const NEW_EMAIL = 'glaundry038@gmail.com';

    public function up(): void
    {
        if (DB::table('users')->where('email', self::OLD_EMAIL)->exists()
            && DB::table('users')->where('email', self::NEW_EMAIL)->exists()) {
            throw new RuntimeException('The replacement admin email is already assigned to another account.');
        }

        DB::transaction(function (): void {
            DB::table('password_reset_tokens')
                ->where('email', self::OLD_EMAIL)
                ->delete();

            DB::table('users')
                ->where('email', self::OLD_EMAIL)
                ->update([
                    'email' => self::NEW_EMAIL,
                    'updated_at' => now(),
                ]);
        });
    }

    public function down(): void
    {
        if (DB::table('users')->where('email', self::NEW_EMAIL)->exists()
            && DB::table('users')->where('email', self::OLD_EMAIL)->exists()) {
            throw new RuntimeException('The previous admin email is already assigned to another account.');
        }

        DB::transaction(function (): void {
            DB::table('password_reset_tokens')
                ->where('email', self::NEW_EMAIL)
                ->delete();

            DB::table('users')
                ->where('email', self::NEW_EMAIL)
                ->update([
                    'email' => self::OLD_EMAIL,
                    'updated_at' => now(),
                ]);
        });
    }
};
