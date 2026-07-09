<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            $this->command->error('ADMIN_PASSWORD is not set in .env. Run: php artisan db:seed --class=AdminUserSeeder');
            return;
        }

        User::updateOrCreate(
            ['email' => 'admin@instaakilll.in'],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
            ]
        );
    }
}
