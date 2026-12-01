<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'glaundry038@gmail.com'],
            [
                'name' => "Admin G'Laundry",
                'username' => 'Andinurulrahmadani',
                'password' => 'admin.aryghava',
            ]
        );
    }
}
