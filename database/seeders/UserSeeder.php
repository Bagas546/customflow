<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $users = [
            ['name' => 'Admin Demo', 'email' => 'admin@customflow.test', 'role' => 'admin'],
            ['name' => 'Packer Demo', 'email' => 'packer@customflow.test', 'role' => 'packer'],
            ['name' => 'Customer Demo', 'email' => 'customer@customflow.test', 'role' => 'customer'],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('1234'),
                    'role' => $u['role'],
                ]
            );
        }
    }
}
