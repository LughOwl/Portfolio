<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Le compte vient de ADMIN_EMAIL et ADMIN_PASSWORD, dans .env. Jamais de mot de passe ici : ce dépôt est public.
     */
    public function run(): void
    {
        $email = config('app.admin.email');
        $password = config('app.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('Admin non créé : remplis ADMIN_EMAIL et ADMIN_PASSWORD dans .env.');

            return;
        }

        DB::table('users')->updateOrInsert(
            ['email' => $email],
            [
                'name'              => 'Nicolas BISAGA',
                'password'          => Hash::make($password),
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        $this->command?->info('Admin créé.');
    }
}
