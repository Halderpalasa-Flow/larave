<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'image_url', 'technologies',
        'client', 'completed_date', 'lien_demo', 'lien_code', 'featured'
    ];

    protected $casts = [
        'technologies' => 'array',  // ← Ceci convertit automatiquement le JSON en tableau
        'completed_date' => 'date',
        'featured' => 'boolean'
    ];
}