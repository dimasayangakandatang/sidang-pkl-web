<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RoleSeeder::class);

        $adminRole = \App\Models\Role::where('slug', 'admin')->first();

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@erte.com'],
            [
                'name' => 'Admin RT',
                'password' => Hash::make('password'),
            ]
        );

        if (!$user->roles->contains($adminRole->id)) {
            $user->roles()->attach($adminRole);
        }
    }
}
