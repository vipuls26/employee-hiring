<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\JobApplication;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Keep more jobs in the database so every dashboard has enough data to show.
        $jobs = [
            ['company' => 'Google', 'name' => 'Software Developer', 'salary' => 15000, 'status' => 'active', 'type' => 'full-time'],
            ['company' => 'Google', 'name' => 'Graphic Designer', 'salary' => 10000, 'status' => 'active', 'type' => 'part-time'],
            ['company' => 'Google', 'name' => 'QA Tester', 'salary' => 9000, 'status' => 'active', 'type' => 'hybrid'],
            ['company' => 'Amazon', 'name' => 'Data Analyst', 'salary' => 12000, 'status' => 'active', 'type' => 'hybrid'],
            ['company' => 'Amazon', 'name' => 'Business Development Executive', 'salary' => 17000, 'status' => 'active', 'type' => 'full-time'],
            ['company' => 'Amazon', 'name' => 'Warehouse Coordinator', 'salary' => 8500, 'status' => 'inActive', 'type' => 'full-time'],
            ['company' => 'Infosys', 'name' => 'Frontend Intern', 'salary' => 7000, 'status' => 'active', 'type' => 'internship'],
            ['company' => 'Infosys', 'name' => 'Support Engineer', 'salary' => 11000, 'status' => 'active', 'type' => 'full-time'],
            ['company' => 'Infosys', 'name' => 'Backend Developer', 'salary' => 14000, 'status' => 'active', 'type' => 'hybrid'],
        ];

        foreach ($jobs as $job) {
            $companyId = Company::where('name', $job['company'])->value('id');

            JobApplication::updateOrCreate(
                [
                    'company_id' => $companyId,
                    'name' => $job['name'],
                ],
                [
                    'salary' => $job['salary'],
                    'status' => $job['status'],
                    'type' => $job['type'],
                ]
            );
        }
    }
}
