<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@example.com';
        $admin = User::where('email', $email)->first();

        if ($admin !== null) {
            if ($admin->role !== 'admin') {
                throw new RuntimeException('The administrator email is already assigned to a regular account.');
            }

            return;
        }

        $password = $this->command?->secret('Choose a password for admin@example.com (8 to 72 bytes)');

        if (! is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
            throw new RuntimeException('Provide an administrator password of 8 to 72 bytes.');
        }

        $admin = new User([
            'name' => 'Admin',
            'email' => $email,
            'password' => $password,
        ]);
        $admin->role = 'admin';
        $admin->save();
    }
}
