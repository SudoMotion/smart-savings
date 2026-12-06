<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->create([
            'name' => env('ADMIN_NAME', 'Super Admin'),
            'email' => env('ADMIN_EMAIL', 'superadmin@smartsavings.tech'),
            'password' => env('ADMIN_PASSWORD', '123456789'),
            'email_verified_at' => now(),
            'user_type' => UserType::GoldMember,
        ]);

        $this->call(RolePermissionSeeder::class);
    }
}
