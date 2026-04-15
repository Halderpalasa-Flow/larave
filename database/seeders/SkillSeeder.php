<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run()
    {
        $skills = [
            // Frontend
            ['name' => 'Laravel', 'category' => 'frontend', 'percentage' => 95, 'icon' => 'fab fa-laravel'],
            ['name' => 'React.js', 'category' => 'frontend', 'percentage' => 90, 'icon' => 'fab fa-react'],
            ['name' => 'Vue.js', 'category' => 'frontend', 'percentage' => 85, 'icon' => 'fab fa-vuejs'],
            ['name' => 'Tailwind CSS', 'category' => 'frontend', 'percentage' => 92, 'icon' => 'fab fa-css3'],
            
            // Backend
            ['name' => 'PHP', 'category' => 'backend', 'percentage' => 98, 'icon' => 'fab fa-php'],
            ['name' => 'Python', 'category' => 'backend', 'percentage' => 85, 'icon' => 'fab fa-python'],
            ['name' => 'Node.js', 'category' => 'backend', 'percentage' => 80, 'icon' => 'fab fa-node'],
            
            // Database
            ['name' => 'MySQL', 'category' => 'database', 'percentage' => 95, 'icon' => 'fas fa-database'],
            ['name' => 'PostgreSQL', 'category' => 'database', 'percentage' => 88, 'icon' => 'fas fa-database'],
            ['name' => 'MongoDB', 'category' => 'database', 'percentage' => 75, 'icon' => 'fas fa-database'],
            
            // Tools
            ['name' => 'Git/GitHub', 'category' => 'tools', 'percentage' => 95, 'icon' => 'fab fa-git-alt'],
            ['name' => 'Docker', 'category' => 'tools', 'percentage' => 80, 'icon' => 'fab fa-docker'],
            ['name' => 'AWS', 'category' => 'tools', 'percentage' => 70, 'icon' => 'fab fa-aws'],
        ];

        foreach($skills as $skill) {
            Skill::create($skill);
        }
    }
}