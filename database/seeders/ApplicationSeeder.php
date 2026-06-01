<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add a few application records so HR, manager, and owner dashboards
        // can show real workflow data after seeding.
        $applications = [
            [
                'employee_email' => 'employee1@gmail.com',
                'job_name' => 'Software Developer',
                'overall_status' => 'pending',
            ],
            [
                'employee_email' => 'employee2@gmail.com',
                'job_name' => 'Data Analyst',
                'overall_status' => 'hr_approved',
            ],
            [
                'employee_email' => 'employee3@gmail.com',
                'job_name' => 'Frontend Intern',
                'overall_status' => 'manager_approved',
            ],
            [
                'employee_email' => 'employee4@gmail.com',
                'job_name' => 'Graphic Designer',
                'overall_status' => 'hr_rejected',
                'reject_reason' => 'Portfolio does not match the current design requirement.',
            ],
        ];

        foreach ($applications as $application) {
            $employee = User::where('email', $application['employee_email'])->first();
            $job = JobApplication::where('name', $application['job_name'])->first();

            if (!$employee || !$job) {
                continue;
            }

            Application::updateOrCreate(
                [
                    'user_id' => $employee->id,
                    'job_id' => $job->id,
                ],
                [
                    'employee_name' => $employee->name,
                    'employee_email' => $employee->email,
                    'overall_status' => $application['overall_status'],
                    'resume_path' => 'resumes/demo-' . $employee->id . '.pdf',
                    'reject_reason' => $application['reject_reason'] ?? null,
                ]
            );
        }
    }
}
