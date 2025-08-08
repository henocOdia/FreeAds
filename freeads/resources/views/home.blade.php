<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreeAds - Petites Annonces</title>
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn-primary {
            background: white;
            color: #667eea;
        }
        .btn-primary:hover {
            background: #f8fafc;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary:hover {
            background: white;
            color: #667eea;
        }
        .welcome-message {
            background: white;
            padding: 2rem;
            margin: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .welcome-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        .welcome-text {
            color: #6b7280;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="hero-section">
        <h1 class="hero-title">Bienvenue sur FreeAds</h1>
        <p class="hero-subtitle">La plateforme de petites annonces simple et efficace</p>
        <div class="hero-buttons">
            <a href="{{ route('advertisements.index') }}" class="btn btn-primary">Voir les annonces</a>
            @auth
                <a href="{{ route('advertisements.create') }}" class="btn btn-secondary">Créer une annonce</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-secondary">S'inscrire</a>
            @endauth
        </div>
    </div>
    
    @auth
        <div class="welcome-message">
            <h2 class="welcome-title">Salut, {{ Auth::user()->name }} !</h2>
            <p class="welcome-text">Que souhaitez-vous faire aujourd'hui ?</p>
            <div class="hero-buttons">
                <a href="{{ route('advertisements.create') }}" class="btn btn-primary">Créer une annonce</a>
                <a href="{{ route('advertisements.my') }}" class="btn btn-secondary">Mes annonces</a>
            </div>
        </div>
    @endauth
</body>
</html>