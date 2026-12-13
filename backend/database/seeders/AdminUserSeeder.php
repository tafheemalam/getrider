<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('getrider.admin.email');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin {$email} already exists — skipped.");

            return;
        }

        $password = config('getrider.admin.password');
        $generated = blank($password);
        if ($generated) {
            $password = Str::password(16, symbols: false);
        }

        User::create([
            'name' => config('getrider.admin.name'),
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ])->forceFill(['email_verified_at' => now()])->save();

        $this->command?->warn("Admin account created: {$email}");
        if ($generated) {
            $this->command?->warn("Generated password: {$password}");
            $this->command?->warn('Copy it now and change it after your first login (Admin → My Account).');
        }
    }
}
