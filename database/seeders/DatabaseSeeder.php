<?php

namespace Database\Seeders;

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
        foreach ([
            ['name' => 'Lieameed', 'email' => 'lieameed@lune.test'],
            ['name' => 'Maru', 'email' => 'maru@lune.test'],
            ['name' => 'Mikel', 'email' => 'mikel@lune.test'],
        ] as $admin) {
            $user = User::query()->updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => 'password',
                ],
            );

            $user->forceFill(['role' => User::ROLE_ADMIN])->save();
        }
    }
}
