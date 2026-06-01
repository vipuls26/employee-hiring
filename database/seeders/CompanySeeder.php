<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Build company records from stable user emails instead of hard-coded ids.
        $companies = [
            [
                'name' => 'Google',
                'email' => 'contact@google-demo.com',
                'location' => 'New York',
                'description' => 'Google demo company for software, cloud, and product hiring workflows.',
                'phone' => '7896541230',
                'website' => 'https://www.google.com',
                'owner_email' => 'owner1@gmail.com',
                'hr_email' => 'hr1@gmail.com',
                'manager_email' => 'manager1@gmail.com',
            ],
            [
                'name' => 'Amazon',
                'email' => 'contact@amazon-demo.com',
                'location' => 'Cape Town',
                'description' => 'Amazon demo company for operations, design, and analytics hiring workflows.',
                'phone' => '7896541231',
                'website' => 'https://www.amazon.com',
                'owner_email' => 'owner2@gmail.com',
                'hr_email' => 'hr2@gmail.com',
                'manager_email' => 'manager2@gmail.com',
            ],
            [
                'name' => 'Infosys',
                'email' => 'contact@infosys-demo.com',
                'location' => 'Bengaluru',
                'description' => 'Infosys demo company for internships, support, and engineering roles.',
                'phone' => '7896541232',
                'website' => 'https://www.infosys.com',
                'owner_email' => 'owner3@gmail.com',
                'hr_email' => 'hr3@gmail.com',
                'manager_email' => 'manager3@gmail.com',
            ],
        ];

        foreach ($companies as $company) {
            $ownerId = User::where('email', $company['owner_email'])->value('id');
            $hrId = User::where('email', $company['hr_email'])->value('id');
            $managerId = User::where('email', $company['manager_email'])->value('id');

            Company::updateOrCreate(
                ['email' => $company['email']],
                [
                    'name' => $company['name'],
                    'location' => $company['location'],
                    'description' => $company['description'],
                    'owner_id' => $ownerId,
                    'phone' => $company['phone'],
                    'website' => $company['website'],
                    'hr_id' => $hrId,
                    'manager_id' => $managerId,
                ]
            );
        }
    }
}
