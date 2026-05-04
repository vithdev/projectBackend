<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::firstOrCreate(['code' => 1], ['title' => 'Admin']);
        Role::firstOrCreate(['code' => 2], ['title' => 'Manager']);
        Role::firstOrCreate(['code' => 3], ['title' => 'Customer']);
    }
}