<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skill::insert([
            ['name' => 'laravel', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'vue.js', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'javascript', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'html', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'css', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'tailwind css', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ajax', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'jquery', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
