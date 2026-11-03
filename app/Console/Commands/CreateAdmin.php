<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email : Email address of the admin} {--name= : Full name (only for a new account)}';

    protected $description = 'Create a new admin account, or promote an existing customer to admin';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:255']])->fails()) {
            $this->error('Please give a valid email address.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        // Existing account: promote it
        if ($user) {
            if ($user->isAdmin()) {
                $this->info("{$email} is already an admin.");

                return self::SUCCESS;
            }

            if (! $this->confirm("An account for {$email} ({$user->name}) already exists. Make it an admin?")) {
                $this->warn('Nothing was changed.');

                return self::SUCCESS;
            }

            $user->role = User::ROLE_ADMIN;
            $user->save();

            $this->info("{$email} is now an admin.");

            return self::SUCCESS;
        }

        // New account
        $name = trim((string) ($this->option('name') ?: $this->ask('Full name')));
        $password = (string) $this->secret('Password (at least 8 characters, letters and numbers)');
        $confirmation = (string) $this->secret('Confirm password');

        if ($password !== $confirmation) {
            $this->error('The passwords do not match.');

            return self::FAILURE;
        }

        $validator = Validator::make(
            ['name' => $name, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', Password::min(8)->letters()->numbers()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $admin->role = User::ROLE_ADMIN;               // "role" is not mass-assignable
        $admin->email_verified_at = now();
        $admin->save();

        $this->info("Admin created: {$email}");

        return self::SUCCESS;
    }
}