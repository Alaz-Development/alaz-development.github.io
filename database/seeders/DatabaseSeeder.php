<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AlazContentSeeder::class);

        if (! User::query()->exists()) {
            User::query()->create([
                'name' => 'Alaz Admin',
                'email' => 'admin@alazdevelopment.com',
                'password' => Hash::make('AlazAdmin2026!'),
                'email_verified_at' => now(),
            ]);
        }
    }
}
