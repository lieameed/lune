<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('user:make-admin {email : The email address of the existing account}')]
#[Description('Grant the admin role to an existing account')]
class MakeUserAdmin extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No account found with that email address.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info("{$user->email} already has the admin role.");

            return self::SUCCESS;
        }

        $user->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->info("Admin role granted to {$user->email}.");

        return self::SUCCESS;
    }
}
