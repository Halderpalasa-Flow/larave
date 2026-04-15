{{-- 
    PORTFOLIO DE HALDER PALASA - VERSION BANGER FR
    Ingénieur Informaticien Monstrueux
    Tous les noms de classes, ID et variables sont en français
--}}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halder Palasa - Ingénieur Informaticien Monstrueux 👾</title>
    
    {{-- Bootstrap 5 pour la structure responsive --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome pour les icônes --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Police Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           VARIABLES CSS - COULEURS ET DÉGRADÉS MONSTRES
        ============================================ */
        :root {
            --degrade-principal: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --degrade-monstre: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --degrade-sombre: linear-gradient(135deg, #0a0a1a 0%, #1a0a2e 50%, #0a0a1a 100%);
            --ombre-lumineuse: 0 0 20px rgba(102, 126, 234, 0.5);
            --rose-neon: #ff6b6b;
            --violet-neon: #c44eff;
        }

        /* ============================================
           STYLES GÉNÉRAUX
        ============================================ */
        body {
            background: var(--degrade-sombre);
            color: white;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* ============================================
           ANIMATION DU MONSTRE FLOTTANT (BUREAU)
        ============================================ */
        .monstre-animation {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 100px;
            animation: rebond 2s infinite, flottant 3s ease-in-out infinite;
            cursor: pointer;
            z-index: 1000;
            transition: transform 0.3s;
        }

        .monstre-animation:hover {
            transform: scale(1.2);
            filter: drop-shadow(0 0 15px var(--rose-neon));
        }

        @keyframes rebond {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes flottant {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(10deg); }
        }

        /* ============================================
           CARROUSEL D'IMAGES MATÉRIEL INFORMATIQUE
        ============================================ */
        .carrousel-images {
            position: relative;
            height: 500px;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: var(--ombre-lumineuse);
            margin: 30px 0;
        }

        .diapositive-carrousel {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            object-fit: cover;
        }

        .diapositive-carrousel.active {
            opacity: 1;
        }

        /* ============================================
           CARTES PROJETS - EFFETS BANGER
        ============================================ */
        .carte-projet {
            background: linear-gradient(135deg, rgba(30,30,47,0.9), rgba(45,45,68,0.9));
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            cursor: pointer;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .carte-projet:hover {
            transform: translateY(-25px) scale(1.03);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5), 0 0 30px rgba(240,147,251,0.3);
            border-color: rgba(240,147,251,0.5);
        }

        .carte-projet::before {
            content: '👾';
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 40px;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            z-index: 10;
            transform: rotate(0deg);
        }

        .carte-projet:hover::before {
            opacity: 1;
            transform: rotate(20deg);
        }

        .image-projet {
            transition: transform 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carte-projet:hover .image-projet {
            transform: scale(1.15);
        }

        .superposition-projet {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102,126,234,0.95), rgba(240,147,251,0.95));
            opacity: 0;
            transition: opacity 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .carte-projet:hover .superposition-projet {
            opacity: 1;
        }

        .titre-projet {
            transition: all 0.3s;
        }

        .carte-projet:hover .titre-projet {
            text-shadow: 0.05em 0 0 rgba(255,0,0,0.5), -0.05em -0.025em 0 rgba(0,255,0,0.5);
            animation: texteGlitch 300ms infinite;
        }

        @keyframes texteGlitch {
            0%, 100% { transform: skew(0deg, 0deg); }
            95% { transform: skew(2deg, 1deg); }
        }

        /* ============================================
           GRILLES FLEXBOX ET GRID
        ============================================ */
        .grille-portfolio {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 40px;
            padding: 20px;
        }

        .grille-competences {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 50px;
        }

        /* ============================================
           BARRES DE COMPÉTENCES ANIMÉES
        ============================================ */
        .barre-competence {
            background: rgba(255,255,255,0.1);
            border-radius: 50px;
            overflow: hidden;
            margin: 15px 0;
        }

        .progression-competence {
            background: var(--degrade-monstre);
            padding: 12px 20px;
            color: white;
            text-align: right;
            transition: width 1.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border-radius: 50px;
            position: relative;
            overflow: hidden;
            font-weight: bold;
        }

        .progression-competence::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: brillance 2s infinite;
        }

        @keyframes brillance {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* ============================================
           TEXTE GLITCH PRINCIPAL
        ============================================ */
        .texte-glitch {
            font-size: 4.5rem;
            font-weight: 800;
            position: relative;
            text-shadow: 0.05em 0 0 rgba(255,0,0,0.75), -0.05em -0.025em 0 rgba(0,255,0,0.75);
            animation: glitchPrincipal 500ms infinite;
        }

        @keyframes glitchPrincipal {
            0%, 100% { transform: skew(0deg, 0deg); text-shadow: 0.05em 0 0 rgba(255,0,0,0.75), -0.05em -0.025em 0 rgba(0,255,0,0.75); }
            95% { transform: skew(3deg, 1deg); text-shadow: -0.05em 0 0 rgba(255,0,0,0.75), 0.05em 0.025em 0 rgba(0,255,0,0.75); }
        }

        /* ============================================
           DÉGRADÉS MONSTRES ANIMÉS
        ============================================ */
        .fond-monstre {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 200% 200%;
            animation: degradeMobile 5s ease infinite;
        }

        @keyframes degradeMobile {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ============================================
           BOUTONS MONSTRES
        ============================================ */
        .btn-monstre {
            background: var(--degrade-monstre);
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-monstre:hover {
            transform: scale(1.08);
            box-shadow: 0 0 30px rgba(240, 147, 251, 0.6);
            color: white;
        }

        /* ============================================
           SECTION HERO
        ============================================ */
        .section-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .section-hero::before {
            content: '🧟‍♂️🧛‍♂️👻🧙‍♂️🐉🤖';
            position: absolute;
            font-size: 200px;
            opacity: 0.08;
            animation: monstresFlottants 25s linear infinite;
            white-space: nowrap;
        }

        @keyframes monstresFlottants {
            0% { transform: translate(-10%, 0) rotate(0deg); }
            50% { transform: translate(10%, -10%) rotate(5deg); }
            100% { transform: translate(-10%, 0) rotate(0deg); }
        }

        /* ============================================
           NAVIGATION STICKY
        ============================================ */
        .navbar {
            background: rgba(0,0,0,0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        /* ============================================
           FORMULAIRES STYLISÉS
        ============================================ */
        .controle-formulaire {
            background: rgba(255,255,255,0.1) !important;
            border: 1px solid rgba(255,255,255,0.2);
            color: white !important;
            padding: 12px 20px;
            border-radius: 12px;
        }

        .controle-formulaire:focus {
            background: rgba(255,255,255,0.15) !important;
            border-color: #f093fb;
            box-shadow: 0 0 15px rgba(240,147,251,0.3);
        }

        /* ============================================
           BADGES TECHNOLOGIES
        ============================================ */
        .badge-technologie {
            background: linear-gradient(135deg, rgba(102,126,234,0.8), rgba(118,75,162,0.8));
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .badge-technologie:hover {
            transform: scale(1.05);
            background: var(--degrade-monstre);
            box-shadow: 0 0 10px rgba(240,147,251,0.5);
        }

        /* ============================================
           ANIMATION D'APPARITION DES CARTES
        ============================================ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .carte-projet {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        /* ============================================
           RESPONSIVE
        ============================================ */
        @media (max-width: 768px) {
            .texte-glitch {
                font-size: 2.5rem;
            }
            .grille-portfolio {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            .carrousel-images {
                height: 300px;
            }
        }

        /* ============================================
           PAGINATION STYLISÉE
        ============================================ */
        .pagination {
            justify-content: center;
            margin-top: 30px;
        }
        .pagination .page-link {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            margin: 0 5px;
            border-radius: 10px;
        }
        .pagination .page-link:hover {
            background: var(--degrade-monstre);
            border-color: #f093fb;
        }
        .pagination .active .page-link {
            background: var(--degrade-monstre);
            border-color: #f093fb;
        }
    </style>
</head>
<body>

    {{-- ============================================
         NAVIGATION PRINCIPALE (STICKY)
    ============================================ --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand texte-glitch" href="#" style="font-size: 1.5rem;">👾 Halder Palasa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#barreNavigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="barreNavigation">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#sectionAccueil">🏠 Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sectionCompetences">🧪 Compétences</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sectionProjets">🔥 Projets</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sectionContact">📧 Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ============================================
         MONSTRE ANIMÉ (BUREAU)
    ============================================ --}}
    <div class="monstre-animation" onclick="alerteMonstre()">
        🧟‍♂️
    </div>

    {{-- ============================================
         SECTION HERO / ACCUEIL
         Avec carrousel d'images de matériel informatique
    ============================================ --}}
    <section id="sectionAccueil" class="section-hero" style="padding-top: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="texte-glitch">Halder Palasa le Monstre du code </h1>
                    <h2 class="mb-4" style="background: var(--degrade-monstre); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700;">
                        🧙‍♂️ Ingénieur Informaticien Monstrueux en programmation
                    </h2>
                    <p class="lead mb-4" style="font-size: 1.2rem;">
                        Je transforme le code en créatures magiques. Spécialiste en Laravel, React, 
                        robotique, cartes embarquées (Jetson, Arduino, Raspberry Pi) et technologies obscures.
                        Prêt à donner vie à vos projets les plus fous ! 🚀🤖
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#sectionContact" class="btn btn-monstre">
                            <i class="fas fa-paw"></i> Engager le monstre
                        </a>
                        <a href="#sectionProjets" class="btn btn-outline-light">
                            <i class="fas fa-dragon"></i> Voir les griffes
                        </a>
                        <a href="#" class="btn btn-outline-light" onclick="alerteCV()">
                            <i class="fas fa-file-pdf"></i> CV Monstre
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    {{-- Carrousel d'images style cyber/tech --}}
                    <div class="carrousel-images" id="carrouselPrincipal">
                        <img src="{{ asset('storage/Halder1.jpg') }}" class="diapositive-carrousel" alt="halder">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800" class="diapositive-carrousel active" alt="Cyber Tech">
                        <img src="{{ asset('storage/Halder2.jpg') }}" class="diapositive-carrousel" alt="halder">
                        <img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&fit=crop&q=80&w=800" class="diapositive-carrousel" alt="Future Code">
                        <img src="{{ asset('storage/Halder3.jpg') }}" class="diapositive-carrousel" alt="halder">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800" class="diapositive-carrousel" alt="Cyber Tech">
                        <img src="{{ asset('storage/Halder4.jpg') }}" class="diapositive-carrousel" alt="halder">
                        <img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&fit=crop&q=80&w=800" class="diapositive-carrousel" alt="Future Code">
                        <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?auto=format&fit=crop&q=80&w=800" class="diapositive-carrousel" alt="Circuit Board">
                    
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================
         SECTION COMPÉTENCES
         Avec barres de progression animées au scroll
    ============================================ --}}
    <section id="sectionCompetences" class="py-5" style="background: rgba(0,0,0,0.3);">
        <div class="container">
            <h2 class="text-center mb-3 texte-glitch" style="font-size: 3rem;">
                🧪 Compétences Monstrueuses
            </h2>
            <p class="text-center mb-5" style="color: #aaa;">
                Des années d'expérience à dompter les technologies les plus puissantes
            </p>
            
            <div class="grille-competences">
                @foreach($competences as $categorie => $competencesCategorie)
                <div class="categorie-competence">
                    <h3 class="mb-4" style="font-size: 1.8rem;">
                        @if($categorie == 'frontend') 
                            🎨 Frontend
                        @elseif($categorie == 'backend') 
                            ⚙️ Backend
                        @elseif($categorie == 'database') 
                            🗄️ Database
                        @elseif($categorie == 'embarque')
                            🤖 Embarqué & Robotique
                        @else 
                            🛠️ Outils & DevOps
                        @endif
                    </h3>
                    
                    @foreach($competencesCategorie as $competence)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>
                                <i class="{{ $competence->icon ?? 'fas fa-code' }}"></i> 
                                {{ $competence->name }}
                            </span>
                            <span style="color: #f093fb; font-weight: bold;">{{ $competence->percentage }}%</span>
                        </div>
                        <div class="barre-competence">
                            <div class="progression-competence" style="width: {{ $competence->percentage }}%">
                                {{ $competence->percentage }}%
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================
         SECTION PROJETS - VERSION BANGER 🔥
         Avec cartes animées, effet zoom, overlay au survol
         Images en rapport avec chaque projet
    ============================================ --}}
    <section id="sectionProjets" class="py-5" style="background: linear-gradient(135deg, #0a0a1a 0%, #1a0a2e 50%, #0a0a1a 100%); position: relative; overflow: hidden;">
        
        {{-- Monstres flottants en arrière-plan (effet ambiance) --}}
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.06; pointer-events: none;">
            <div style="position: absolute; top: 10%; left: -5%; font-size: 300px; animation: monstresFlottants 20s ease-in-out infinite;">👾</div>
            <div style="position: absolute; bottom: 10%; right: -5%; font-size: 250px; animation: monstresFlottants 25s ease-in-out infinite reverse;">🧛‍♂️</div>
            <div style="position: absolute; top: 50%; left: 50%; font-size: 200px; animation: monstresFlottants 30s linear infinite;">🧟‍♂️</div>
            <div style="position: absolute; top: 20%; right: 20%; font-size: 150px; animation: monstresFlottants 15s ease-in-out infinite;">🤖</div>
        </div>
        
        <div class="container" style="position: relative; z-index: 2;">
            {{-- En-tête de section --}}
            <h2 class="text-center mb-3 texte-glitch" style="font-size: 4rem;">
                🔥 PROJETS MONSTRUEUX 🔥
            </h2>
            <p class="text-center mb-5" style="font-size: 1.2rem; color: #ccc;">
                Des créations en robotique, embarqué et web qui ont terrorisé le monde de la tech
            </p>
            
            {{-- Grille des projets (display: grid) --}}
            <div class="grille-portfolio">
                @foreach($tousLesProjets as $index => $projet)
                <div class="carte-projet" style="animation-delay: {{ $index * 0.1 }}s;" 
                     onclick="window.location.href='/projet/{{ $projet->slug }}'">
                    
                    {{-- Badge "Projet Vedette" pour les projets en vedette --}}
                    @if($projet->featured)
                    <div style="position: absolute; top: 15px; left: 15px; z-index: 20;">
                        <span style="background: linear-gradient(135deg, #ff0844, #ffb199); padding: 6px 18px; border-radius: 50px; font-size: 12px; font-weight: bold; box-shadow: 0 0 20px rgba(255,8,68,0.5);">
                            ⭐ PROJET VEDETTE
                        </span>
                    </div>
                    @endif
                    
                    {{-- Zone image avec effet zoom et overlay --}}
                    <div style="position: relative; overflow: hidden; height: 280px;">
                        {{-- Images en rapport avec le projet --}}
                        @php
                            $imagesProjets = [
                                0 => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=800', // Robot
                                1 => 'https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?auto=format&fit=crop&q=80&w=800', // Carte NVIDIA
                                2 => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800', // Code/Dev
                                3 => 'https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?auto=format&fit=crop&q=80&w=800', // Circuit board
                            ];
                            $imageProjet = $imagesProjets[$index % count($imagesProjets)];
                        @endphp
                        <img src="{{ $imageProjet }}" class="image-projet" 
                             style="width: 100%; height: 100%; object-fit: cover;" 
                             alt="{{ $projet->title }}">
                        
                        {{-- Overlay avec boutons qui apparaît au survol --}}
                        <div class="superposition-projet">
                            <a href="{{ $projet->lien_demo ?? '#' }}" class="btn btn-light" style="border-radius: 50px; padding: 10px 25px;" 
                               onclick="event.stopPropagation();">
                                <i class="fas fa-eye"></i> Voir Demo
                            </a>
                            <a href="{{ $projet->lien_code ?? '#' }}" class="btn btn-dark" style="border-radius: 50px; padding: 10px 25px;" 
                               onclick="event.stopPropagation();">
                                <i class="fab fa-github"></i> Code Source
                            </a>
                        </div>
                    </div>
                    
                    {{-- Contenu texte de la carte --}}
                    <div class="p-4">
                        <h3 class="titre-projet" style="font-size: 1.5rem; font-weight: 700; margin-bottom: 10px;">
                            {{ $projet->title }}
                        </h3>
                        
                        {{-- Description avec guillemets --}}
                        <p style="color: #aaa !important; font-size: 0.9rem; margin-bottom: 15px;">
                            <i class="fas fa-quote-left" style="color: #f093fb; margin-right: 5px;"></i>
                            {{ Str::limit($projet->description, 120) }}
                        </p>
                        
                        {{-- Métadonnées : date et client --}}
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 12px; color: #888;">
                            <span><i class="far fa-calendar-alt"></i> {{ $projet->completed_date ? date('M Y', strtotime($projet->completed_date)) : '2024' }}</span>
                            <span><i class="fas fa-user"></i> {{ $projet->client ?? 'Halder Corp' }}</span>
                        </div>
                        
                        {{-- Technologies utilisées (badges) --}}
                        <div class="d-flex flex-wrap gap-2">
                            @php
                                // Conversion des technologies en tableau (supporte string ou JSON)
                                if (is_string($projet->technologies)) {
                                    $chainePropre = str_replace(['[', ']', '"', "'"], '', $projet->technologies);
                                    $listeTechnos = array_map('trim', explode(',', $chainePropre));
                                } elseif (is_array($projet->technologies)) {
                                    $listeTechnos = $projet->technologies;
                                } else {
                                    $listeTechnos = [];
                                }
                            @endphp
                            
                            @foreach($listeTechnos as $techno)
                                @if(!empty($techno))
                                    <span class="badge-technologie">
                                        <i class="fas fa-microchip"></i> {{ $techno }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            {{-- Pagination --}}
            <div class="text-center mt-5">
                {{ $tousLesProjets->links() }}
            </div>
        </div>
    </section>

    {{-- ============================================
         SECTION CONTACT
         Formulaire avec validation Laravel
    ============================================ --}}
    <section id="sectionContact" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="texte-glitch mb-4" style="font-size: 2.5rem;">
                        📧 Contactez le Monstre Halder
                    </h2>
                    <p class="mb-4" style="font-size: 1.1rem;">
                        Prêt à créer quelque chose de monstrueux ? Envoyez-moi un message 
                        et je vous répondrai dans les plus brefs délais ! 🧟‍♂️🤖
                    </p>
                    
                    {{-- Message de succès --}}
                    @if(session('success'))
                    <div class="alert alert-success" style="background: rgba(40,167,69,0.2); border: 1px solid #28a745;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif

                    {{-- Messages d'erreur de validation --}}
                    @if($errors->any())
                    <div class="alert alert-danger" style="background: rgba(220,53,69,0.2); border: 1px solid #dc3545;">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erreur)
                                <li><i class="fas fa-exclamation-triangle"></i> {{ $erreur }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Formulaire de contact --}}
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="controle-formulaire w-100" 
                                   placeholder="👤 Votre nom complet" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="controle-formulaire w-100" 
                                   placeholder="📧 Votre email" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="subject" class="controle-formulaire w-100" 
                                   placeholder="🎯 Sujet de votre message" value="{{ old('subject') }}" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" class="controle-formulaire w-100" rows="5" 
                                      placeholder="💬 Votre message ici..." required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-monstre w-100">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                </div>
                
                <div class="col-lg-6">
                    {{-- Carte d'informations personnelles --}}
                    <div class="card p-4" style="background: rgba(0,0,0,0.4) !important; border: 1px solid rgba(255,255,255,0.1); border-radius: 20px;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="font-size: 80px;">🧙‍♂️🤖</div>
                            <h3 class="mt-2">Halder Palasa</h3>
                            <p style="color: #f093fb;">Ingénieur Informaticien Monstrueux</p>
                            <p style="font-size: 0.9rem;">Spécialiste Robotique & Systèmes Embarqués</p>
                        </div>
                        
                        <hr style="border-color: rgba(255,255,255,0.1);">
                        
                        {{-- Coordonnées --}}
                        <div class="mb-3">
                            <p><i class="fas fa-envelope" style="color: #f093fb; width: 30px;"></i> halder@monsterdev.com</p>
                            <p><i class="fab fa-github" style="color: #f093fb; width: 30px;"></i> github.com/halder-monster</p>
                            <p><i class="fab fa-linkedin" style="color: #f093fb; width: 30px;"></i> linkedin.com/in/halder-palasa</p>
                            <p><i class="fab fa-twitter" style="color: #f093fb; width: 30px;"></i> @halder_monster</p>
                        </div>
                        
                        <hr style="border-color: rgba(255,255,255,0.1);">
                        
                        {{-- Stack technique --}}
                        <div>
                            <h4 class="mb-3"><i class="fas fa-microchip"></i> Stack Technique</h4>
                            <div class="d-flex flex-wrap gap-3">
                                <i class="fab fa-php fa-3x" style="color: #777bb4;" title="PHP"></i>
                                <i class="fab fa-laravel fa-3x" style="color: #ff2d20;" title="Laravel"></i>
                                <i class="fab fa-react fa-3x" style="color: #61dafb;" title="React"></i>
                                <i class="fab fa-python fa-3x" style="color: #3776ab;" title="Python"></i>
                                <i class="fab fa-js fa-3x" style="color: #f7df1e;" title="JavaScript"></i>
                                <i class="fab fa-vuejs fa-3x" style="color: #4fc08d;" title="Vue.js"></i>
                                <i class="fab fa-node fa-3x" style="color: #68a063;" title="Node.js"></i>
                                <i class="fas fa-microchip fa-3x" style="color: #76b900;" title="NVIDIA Jetson"></i>
                                <i class="fas fa-microchip fa-3x" style="color: #cc0000;" title="Arduino"></i>
                                <i class="fas fa-microchip fa-3x" style="color: #c51a4a;" title="Raspberry Pi"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================
         FOOTER
    ============================================ --}}
    <footer class="text-center py-4" style="background: rgba(0,0,0,0.9); border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container">
            <p class="mb-0"> 2026 Halder Palasa - Ingénieur Informaticien, Monstre de la programmation 👾🤖</p>
            <p class="mb-0 mt-2" style="font-size: 0.85rem; color: #888;">
                <i class="fas fa-microchip"></i> Robotique | Embarqué | Web | IA <i class="fas fa-code"></i>
            </p>
        </div>
    </footer>

    {{-- ============================================
         SCRIPTS JAVASCRIPT
         - Carrousel auto (3 secondes)
         - Animation barres compétences au scroll
         - Smooth scroll navigation
    ============================================ --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ============================================
        // FONCTIONS UTILITAIRES
        // ============================================
        function alerteMonstre() {
            alert('GRRRRRR ! Je suis Halder le monstre codeur ! 🧟‍♂️🤖\nPrêt à coder des trucs de ouf avec des robots !');
        }
        
        function alerteCV() {
            alert('📄 CV Monstrueux disponible sur demande !\nContactez-moi pour plus d\'infos 👾');
        }
        
        // ============================================
        // CARROUSEL D'IMAGES - CHANGE TOUTES LES 3 SECONDES
        // ============================================
        let diapositiveCourante = 0;
        const diapositives = document.querySelectorAll('.diapositive-carrousel');
        
        function diapositiveSuivante() {
            if(diapositives.length > 0) {
                diapositives[diapositiveCourante].classList.remove('active');
                diapositiveCourante = (diapositiveCourante + 1) % diapositives.length;
                diapositives[diapositiveCourante].classList.add('active');
            }
        }
        
        if(diapositives.length > 0) {
            setInterval(diapositiveSuivante, 3000);
        }
        
        // ============================================
        // ANIMATION BARRES DE COMPÉTENCES AU SCROLL
        // ============================================
        const optionsObservateur = {
            threshold: 0.3,
            rootMargin: '0px'
        };
        
        const observateur = new IntersectionObserver((entrees) => {
            entrees.forEach(entree => {
                if(entree.isIntersecting) {
                    const barres = entree.target.querySelectorAll('.progression-competence');
                    barres.forEach(barre => {
                        const largeur = barre.style.width;
                        barre.style.width = '0%';
                        setTimeout(() => {
                            barre.style.width = largeur;
                        }, 200);
                    });
                    observateur.unobserve(entree.target);
                }
            });
        }, optionsObservateur);
        
        document.querySelectorAll('.categorie-competence').forEach(categorie => {
            observateur.observe(categorie);
        });
        
        // ============================================
        // SMOOTH SCROLL POUR LA NAVIGATION
        // ============================================
        document.querySelectorAll('a[href^="#"]').forEach(ancre => {
            ancre.addEventListener('click', function (e) {
                e.preventDefault();
                const cible = document.querySelector(this.getAttribute('href'));
                if(cible) {
                    cible.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // ============================================
        // CONSOLE MESSAGE D'ACCUEIL MONSTRUEUX
        // ============================================
        console.log('%c👾 HALDER PALASA - INGÉNIEUR MONSTRUEUX (ROBOTIQUE & EMBARQUÉ) 👾', 'color: #f093fb; font-size: 20px; font-weight: bold;');
        console.log('%cBienvenue dans mon portfolio de robotique et code de ouf ! 🤖🧙‍♂️', 'color: #667eea; font-size: 14px;');
        console.log('%cNVIDIA Jetson | Arduino | Raspberry Pi | Laravel | React', 'color: #ff6b6b; font-size: 12px;');
    </script>
</body>
</html>