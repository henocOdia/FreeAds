<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $advertisement->title }} - Petites Annonces</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .advertisement-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .advertisement-header {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .advertisement-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        .advertisement-meta {
            display: flex;
            gap: 2rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
            font-size: 0.875rem;
        }
        .advertisement-category {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .advertisement-price {
            font-size: 2rem;
            font-weight: bold;
            color: #059669;
            margin-bottom: 1rem;
        }
        .advertisement-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .advertisement-description {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .description-text {
            line-height: 1.7;
            color: #374151;
            font-size: 1.1rem;
        }
        .advertisement-sidebar {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }
        .advertisement-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .no-image {
            width: 100%;
            height: 300px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .contact-info {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        .contact-title {
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        .contact-item {
            color: #6b7280;
            margin-bottom: 0.5rem;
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
        .actions {
            margin-top: 1.5rem;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .status-active {
            background: #d1fae5;
            color: #065f46;
        }
        .status-sold {
            background: #fef3c7;
            color: #92400e;
        }
        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }
        @media (max-width: 768px) {
            .advertisement-content {
                grid-template-columns: 1fr;
            }
            .advertisement-container {
                padding: 0 1rem;
            }
            .advertisement-title {
                font-size: 2rem;
            }
            .advertisement-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="advertisement-container">
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.375rem; border: 1px solid #a7f3d0; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="advertisement-header">
            <div class="advertisement-category">{{ ucfirst($advertisement->category) }}</div>
            <h1 class="advertisement-title">{{ $advertisement->title }}</h1>
            
            <div class="advertisement-meta">
                <div class="meta-item">
                    <span>👤</span>
                    <span>Par {{ $advertisement->user->name }}</span>
                </div>
                <div class="meta-item">
                    <span>📅</span>
                    <span>Publié {{ $advertisement->created_at->diffForHumans() }}</span>
                </div>
                @if($advertisement->location)
                    <div class="meta-item">
                        <span>📍</span>
                        <span>{{ $advertisement->location }}</span>
                    </div>
                @endif
                <div class="meta-item">
                    <span>📊</span>
                    <span class="status-badge status-{{ $advertisement->status }}">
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
                    </span>
                </div>
            </div>
            
            @if($advertisement->price)
                <div class="advertisement-price">{{ number_format($advertisement->price, 2) }} €</div>
            @endif
        </div>
        
        <div class="advertisement-content">
            <div class="advertisement-description">
                <h2 style="font-size: 1.5rem; font-weight: bold; color: #1f2937; margin-bottom: 1rem;">Description</h2>
                <div class="description-text">
                    {!! nl2br(e($advertisement->description)) !!}
                </div>
            </div>
            
            <div class="advertisement-sidebar">
                @if($advertisement->image)
                    <img src="{{ Storage::url($advertisement->image) }}" alt="{{ $advertisement->title }}" class="advertisement-image">
                @else
                    <div class="no-image">
                        <span>Aucune image</span>
                    </div>
                @endif
                
                <div class="contact-info">
                    <div class="contact-title">Contact</div>
                    <div class="contact-item">📧 {{ $advertisement->user->email }}</div>
                    <div class="contact-item">👤 {{ $advertisement->user->name }}</div>
                </div>
                
                <div class="actions">
                    @auth
                        @if(auth()->id() === $advertisement->user_id)
                            <a href="{{ route('advertisements.edit', $advertisement) }}" class="btn btn-primary">Modifier</a>
                            <form action="{{ route('advertisements.destroy', $advertisement) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">
                                    Supprimer
                                </button>
                            </form>
                        @else
                            <a href="mailto:{{ $advertisement->user->email }}?subject=Intérêt pour votre annonce: {{ $advertisement->title }}" class="btn btn-success">
                                Contacter le vendeur
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Se connecter pour contacter</a>
                    @endauth
                    
                    <a href="{{ route('advertisements.index') }}" class="btn btn-secondary">Retour aux annonces</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 