<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'PHP', 'category' => 'backend'],
            ['name' => 'Laravel', 'category' => 'backend'],
            ['name' => 'Ruby on Rails', 'category' => 'backend'],
            ['name' => 'Vue.js', 'category' => 'frontend'],
            ['name' => 'Docker', 'category' => 'devops'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
