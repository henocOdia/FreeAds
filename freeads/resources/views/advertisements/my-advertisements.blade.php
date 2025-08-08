<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Annonces - Petites Annonces</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .page-title {
            font-size: 2rem;
            font-weight: bold;
            color: #1f2937;
        }
        .advertisement-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }
        .advertisement-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            background: white;
            position: relative;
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
        .advertisement-meta {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            color: white;
        }
        .status-active {
            background: #059669;
        }
        .status-sold {
            background: #d97706;
        }
        .status-inactive {
            background: #dc2626;
        }
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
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
        .btn-danger {
            background: #dc2626;
            color: white;
        }
        .btn-danger:hover {
            background: #b91c1c;
        }
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        .btn-secondary:hover {
            background: #4b5563;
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
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        .empty-state h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .empty-state p {
            margin-bottom: 2rem;
        }
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            .advertisement-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.375rem; border: 1px solid #a7f3d0; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="page-header">
            <h1 class="page-title">Mes Annonces</h1>
            <a href="{{ route('advertisements.create') }}" class="btn btn-success">Créer une nouvelle annonce</a>
        </div>
        
        @if($advertisements->count() > 0)
            <div class="advertisement-grid">
                @foreach($advertisements as $advertisement)
                    <div class="advertisement-card">
                        <div class="status-badge status-{{ $advertisement->status }}">
                            @switch($advertisement->status)
                                @case('active')
                                    Actif
                                    @break
                                @case('sold')
                                    Vendu
                                    @break
                                @case('inactive')
                                    Inactif
                                    @break
                            @endswitch
                        </div>
                        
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
                            
                            <div class="advertisement-meta">
                                Publié {{ $advertisement->created_at->diffForHumans() }}
                            </div>
                            
                            <div>
                                <a href="{{ route('advertisements.show', $advertisement) }}" class="btn btn-primary">Voir</a>
                                <a href="{{ route('advertisements.edit', $advertisement) }}" class="btn btn-success">Modifier</a>
                                <form action="{{ route('advertisements.destroy', $advertisement) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($advertisements->hasPages())
                <div class="pagination">
                    {{ $advertisements->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <h2>Vous n'avez pas encore d'annonces</h2>
                <p>Commencez par créer votre première annonce pour vendre vos biens ou proposer vos services.</p>
                <a href="{{ route('advertisements.create') }}" class="btn btn-success">Créer ma première annonce</a>
            </div>
        @endif
    </div>
</body>
</html> 