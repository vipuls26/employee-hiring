<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {
        $this->call([
            RoleSeeder::class
        ]);

        $roles = Role::pluck('id', 'role');

        $users = [
            ['name' => 'employee1', 'email' => 'employee1@gmail.com', 'role' => 'employee'],
            ['name' => 'employee2', 'email' => 'employee2@gmail.com', 'role' => 'employee'],
            ['name' => 'employee3', 'email' => 'employee3@gmail.com', 'role' => 'employee'],
            ['name' => 'employee4', 'email' => 'employee4@gmail.com', 'role' => 'employee'],
            ['name' => 'hr1', 'email' => 'hr1@gmail.com', 'role' => 'HR'],
            ['name' => 'hr2', 'email' => 'hr2@gmail.com', 'role' => 'HR'],
            ['name' => 'hr3', 'email' => 'hr3@gmail.com', 'role' => 'HR'],
            ['name' => 'manager1', 'email' => 'manager1@gmail.com', 'role' => 'Manager'],
            ['name' => 'manager2', 'email' => 'manager2@gmail.com', 'role' => 'Manager'],
            ['name' => 'manager3', 'email' => 'manager3@gmail.com', 'role' => 'Manager'],
            ['name' => 'owner1', 'email' => 'owner1@gmail.com', 'role' => 'Owner'],
            ['name' => 'owner2', 'email' => 'owner2@gmail.com', 'role' => 'Owner'],
            ['name' => 'owner3', 'email' => 'owner3@gmail.com', 'role' => 'Owner'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => 'password',
                    'role_id' => $roles[$user['role']],
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->call([
            CompanySeeder::class,
        ]);

        $this->call([
            JobApplicationSeeder::class,
        ]);

        $this->call([
            SkillSeeder::class,
        ]);
    }
}
