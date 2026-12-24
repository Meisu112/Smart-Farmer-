<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CropTypeSeeder::class,
            CropActivityTemplateSeeder::class,
            AdminUserSeeder::class,
            CropActivityStepTemplateSeeder::class
        ]);

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'role' => 'farmer',
            ]
        );
    }
}
