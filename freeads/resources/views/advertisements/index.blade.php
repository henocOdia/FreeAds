<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petites Annonces - Accueil</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .advertisement-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }
        .advertisement-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            background: white;
        }
        .advertisement-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .advertisement-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .advertisement-content {
            padding: 1rem;
        }
        .advertisement-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }
        .advertisement-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #059669;
            margin-bottom: 0.5rem;
        }
        .advertisement-category {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .advertisement-location {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .advertisement-description {
            color: #374151;
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        .advertisement-author {
            color: #6b7280;
            font-size: 0.875rem;
        }
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary {
            background: #3b82f6;
            color: white;
        }
        .btn-primary:hover {
            background: #2563eb;
        }
        .btn-success {
            background: #059669;
            color: white;
        }
        .btn-success:hover {
            background: #047857;
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }
        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .search-input {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            width: 300px;
        }
        .category-filter {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }
        .no-image {
            width: 100%;
            height: 200px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }
        .pagination {
            display: flex;
            justify-content: center;
            padding: 2rem;
            gap: 0.5rem;
        }
        .pagination a {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            text-decoration: none;
            color: #374151;
        }
        .pagination a:hover {
            background: #f3f4f6;
        }
        .pagination .active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="header-actions">
        <h1 class="text-3xl font-bold text-gray-900">Petites Annonces</h1>
        <div class="search-form">
            <input type="text" placeholder="Rechercher..." class="search-input">
            <select class="category-filter">
                <option value="">Toutes les catégories</option>
                <option value="vehicules">Véhicules</option>
                <option value="immobilier">Immobilier</option>
                <option value="emploi">Emploi</option>
                <option value="services">Services</option>
                <option value="multimedia">Multimédia</option>
                <option value="maison">Maison & Jardin</option>
                <option value="loisirs">Loisirs</option>
                <option value="vetements">Vêtements</option>
                <option value="autres">Autres</option>
            </select>
            @auth
                <a href="{{ route('advertisements.create') }}" class="btn btn-success">Créer une annonce</a>
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; margin: 1rem 2rem; border-radius: 0.375rem; border: 1px solid #a7f3d0;">
            {{ session('success') }}
        </div>
    @endif

    <div class="advertisement-grid">
        @forelse($advertisements as $advertisement)
            <div class="advertisement-card">
                @if($advertisement->image)
                    <img src="{{ Storage::url($advertisement->image) }}" alt="{{ $advertisement->title }}" class="advertisement-image">
                @else
                    <div class="no-image">
                        <span>Aucune image</span>
                    </div>
                @endif
                
                <div class="advertisement-content">
                    <div class="advertisement-category">{{ ucfirst($advertisement->category) }}</div>
                    <h2 class="advertisement-title">{{ $advertisement->title }}</h2>
                    
                    @if($advertisement->price)
                        <div class="advertisement-price">{{ number_format($advertisement->price, 2) }} €</div>
                    @endif
                    
                    @if($advertisement->location)
                        <div class="advertisement-location">📍 {{ $advertisement->location }}</div>
                    @endif
                    
                    <p class="advertisement-description">
                        {{ Str::limit($advertisement->description, 100) }}
                    </p>
                    
                    <div class="advertisement-author">
                        Par {{ $advertisement->user->name }} • {{ $advertisement->created_at->diffForHumans() }}
                    </div>
                    
                    <a href="{{ route('advertisements.show', $advertisement) }}" class="btn btn-primary" style="margin-top: 1rem;">
                        Voir l'annonce
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <h2 style="font-size: 1.5rem; color: #6b7280; margin-bottom: 1rem;">Aucune annonce trouvée</h2>
                <p style="color: #9ca3af;">Soyez le premier à créer une annonce !</p>
                @auth
                    <a href="{{ route('advertisements.create') }}" class="btn btn-success" style="margin-top: 1rem;">Créer une annonce</a>
                @endauth
            </div>
        @endforelse
    </div>

    @if($advertisements->hasPages())
        <div class="pagination">
            {{ $advertisements->links() }}
        </div>
    @endif
</body>
</html> 