<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class FixTechnologiesSeeder extends Seeder
{
    public function run()
    {
        $projects = Project::all();
        
        foreach($projects as $project) {
            // Si technologies est une chaîne, convertissez-la en tableau JSON
            if(is_string($project->technologies)) {
                // Si c'est une liste séparée par des virgules
                if(str_contains($project->technologies, ',')) {
                    $techArray = array_map('trim', explode(',', $project->technologies));
                } else {
                    // Si c'est déjà un tableau encodé en JSON mais stocké comme string
                    $decoded = json_decode($project->technologies, true);
                    $techArray = $decoded ?: [$project->technologies];
                }
                
                $project->technologies = json_encode($techArray);
                $project->save();
            }
        }
        
        $this->command->info('Technologies corrigées !');
    }
}