<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('store.admin');

        if (blank($config['email']) || blank($config['password'])) {
            $this->command->error(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be set in your .env file. Admin was NOT created.'
            );

            return;
        }

        if (strlen($config['password']) < 8) {
            $this->command->error(
                'ADMIN_PASSWORD must be at least 8 characters. Admin was NOT created.'
            );

            return;
        }

        $admin = User::firstOrNew([
            'email' => $config['email']
        ]);

        $admin->name = $config['name'];
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at =
            $admin->email_verified_at ?? now();

        // Password sirf first creation par set hoga.
        if (! $admin->exists) {
            $admin->password = $config['password'];
        }

        $admin->save();

        $this->command->info(
            'Admin user ready: ' . $admin->email
        );
    }
}