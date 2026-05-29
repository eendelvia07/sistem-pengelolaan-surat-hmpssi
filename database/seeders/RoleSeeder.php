<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Ketua']);
        Role::firstOrCreate(['name' => 'Sekretaris']);
        Role::firstOrCreate(['name' => 'Anggota']);
    }
}