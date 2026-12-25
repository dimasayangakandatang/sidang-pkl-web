<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Ketua RT', 'slug' => 'ketua_rt'],
            ['name' => 'Sekretaris', 'slug' => 'sekretaris'],
            ['name' => 'Bendahara', 'slug' => 'bendahara'],
            ['name' => 'Warga', 'slug' => 'warga'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
