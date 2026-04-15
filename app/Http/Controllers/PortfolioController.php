<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;

class PortfolioController extends Controller
{
    public function index()
    {
        // Récupérer les projets (renommé en français)
        $projetsEnVedette = Project::where('featured', true)->latest()->take(6)->get();
        $tousLesProjets = Project::latest()->paginate(9);
        
        // Récupérer les compétences (renommé en français)
        $competences = Skill::all()->groupBy('category');
        
        // Passer les variables à la vue
        return view('portfolio.index', compact('projetsEnVedette', 'tousLesProjets', 'competences'));
    }

    public function project($slug)
    {
        $projet = Project::where('slug', $slug)->firstOrFail();
        $projetsSimilaires = Project::where('id', '!=', $projet->id)->latest()->take(3)->get();
        
        return view('portfolio.project', compact('projet', 'projetsSimilaires'));
    }
}