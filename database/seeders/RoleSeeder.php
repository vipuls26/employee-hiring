<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use upsert so running the seeder many times does not create duplicates.
        Role::upsert([
            ['role' => 'employee', 'created_at' => now(), 'updated_at' => now()],
            ['role' => 'HR', 'created_at' => now(), 'updated_at' => now()],
            ['role' => 'Manager', 'created_at' => now(), 'updated_at' => now()],
            ['role' => 'Owner', 'created_at' => now(), 'updated_at' => now()],
        ], ['role'], ['updated_at']);
    }
}
