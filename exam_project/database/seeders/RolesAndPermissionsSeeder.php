<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'teacher']);
        Role::firstOrCreate(['name' => 'exam_supervisor']);
        Role::firstOrCreate(['name' => 'department_head']);
    }
}
