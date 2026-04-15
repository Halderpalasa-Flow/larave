<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $projects = [
            [
                'title' => 'E-commerce Monstrueux',
                'slug' => 'e-commerce-monstrueux',
                'description' => 'Plateforme e-commerce avec IA pour recommander des produits "monstrueux"',
                'technologies' => json_encode(['Laravel', 'Vue.js', 'MySQL', 'Tailwind']),
                'client' => 'MonsterShop Inc.',
                'completed_date' => '2024-01-15',
                'featured' => true,
                'image_url' => 'projects/ecommerce.jpg',
                'lien_demo' => 'https://demo.com',
                'lien_code' => 'https://github.com/halder/ecommerce',
            ],
            [
                'title' => 'Portfolio Animé',
                'slug' => 'portfolio-anime',
                'description' => 'Portfolio avec animations monstres et effets 3D',
                'technologies' => json_encode(['React', 'Three.js', 'CSS3']),
                'client' => 'Personnel',
                'completed_date' => '2024-02-01',
                'featured' => true,
                'image_url' => 'projects/portfolio.jpg',
                'lien_demo' => 'https://portfolio-demo.com',
                'lien_code' => 'https://github.com/halder/portfolio',
            ],
            [
                'title' => 'API REST Monstre',
                'slug' => 'api-rest-monstre',
                'description' => 'API RESTful pour application mobile avec documentation Swagger',
                'technologies' => json_encode(['Laravel', 'PostgreSQL', 'JWT']),
                'client' => 'API Corp',
                'completed_date' => '2023-12-10',
                'featured' => false,
                'image_url' => 'projects/api.jpg',
                'lien_demo' => null,
                'lien_code' => 'https://github.com/halder/api-monster',
            ]
        ];

        foreach($projects as $project) {
            Project::create($project);
        }
    }
}