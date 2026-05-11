<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Projects
        Project::create([
            'title' => 'Aetheria - FinTech App',
            'category' => 'Mobile App Design',
            'description' => 'A high-end banking experience for modern investors.',
            'image_path' => 'images/work-1.jpg',
            'project_url' => '#',
        ]);

        Project::create([
            'title' => 'Natura - E-commerce',
            'category' => 'Web Design',
            'description' => 'A minimalist shopping experience for sustainable fashion.',
            'image_path' => 'images/work-2.jpg',
            'project_url' => '#',
        ]);

        // Seed Experiences
        Experience::create([
            'company' => 'Tokopedia',
            'position' => 'Senior Product Designer',
            'start_date' => '2021-01-01',
            'description' => 'Leading the design team for fintech products.',
        ]);

        Experience::create([
            'company' => 'Doku Wallet',
            'position' => 'UI/UX Designer',
            'start_date' => '2019-01-01',
            'end_date' => '2021-01-01',
            'description' => 'Designing mobile wallet experiences.',
        ]);

        // Seed Skills
        $skills = [
            ['name' => 'UI Design', 'category' => 'Hard Skill', 'percentage' => 95],
            ['name' => 'UX Research', 'category' => 'Hard Skill', 'percentage' => 85],
            ['name' => 'Figma', 'category' => 'Hard Skill', 'percentage' => 98],
            ['name' => 'Laravel', 'category' => 'Hard Skill', 'percentage' => 80],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
