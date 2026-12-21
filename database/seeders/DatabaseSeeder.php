<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Standart/sabit admin hesabı oluşturulmaz; yönetici hesabı /install sihirbazında kullanıcı tarafından belirlenir.
        $this->call(AlazContentSeeder::class);
    }
}
