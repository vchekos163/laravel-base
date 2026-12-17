<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = config('admin.password') ?: Str::password(16, symbols: false);

        User::create(['name' => 'Admin', 'email' => $email, 'password' => $password])
            ->assignRole('admin');

        if (! config('admin.password')) {
            $this->command?->warn("Admin created: $email / $password (shown only once)");
        }
    }
}
