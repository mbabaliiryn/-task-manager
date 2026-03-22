<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'name' => 'Personal Projects',
            'description' => 'Track your personal projects and tasks',
        ]);

        Project::create([
            'name' => 'Work Tasks',
            'description' => 'Manage your work-related tasks',
        ]);

        Project::create([
            'name' => 'Home Improvements',
            'description' => 'Keep track of home improvement and maintenance tasks',
        ]);
    }
}
