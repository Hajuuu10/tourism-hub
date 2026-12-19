<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Dispar',
            'email' => 'admin@tourismhub.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        foreach (['Wisata Alam', 'Wisata Sejarah', 'Tari Tradisional', 'Festival'] as $name) {
            Category::create(['name' => $name]);
        }
        $this->call(DemoDataSeeder::class);
        $this->call(RentalDemoSeeder::class);
    }
}