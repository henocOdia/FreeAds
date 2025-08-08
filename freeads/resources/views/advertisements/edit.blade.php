<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'annonce - Petites Annonces</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            font-size: 2rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 2rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
        .form-file {
            border: 2px dashed #d1d5db;
            border-radius: 0.375rem;
            padding: 2rem;
            text-align: center;
            transition: border-color 0.2s;
            cursor: pointer;
        }
        .form-file:hover {
            border-color: #3b82f6;
        }
        .form-file input[type="file"] {
            display: none;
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
            background: #3b82f6;
            color: white;
        }
        .btn-primary:hover {
            background: #2563eb;
        }
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 0.375rem;
            margin-top: 1rem;
        }
        .current-image {
            margin-bottom: 1rem;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 0.375rem;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .status-group {
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
            .form-container {
                margin: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="form-container">
        <h1 class="form-title">Modifier l'annonce</h1>
        
        @if($errors->any())
            <div style="background: #fef2f2; color: #dc2626; padding: 1rem; border-radius: 0.375rem; border: 1px solid #fecaca; margin-bottom: 1.5rem;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('advertisements.update', $advertisement) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title" class="form-label">Titre de l'annonce *</label>
                <input type="text" id="title" name="title" class="form-input" value="{{ old('title', $advertisement->title) }}" required>
            </div>
            
            <div class="form-group">
                <label for="category" class="form-label">Catégorie *</label>
                <select id="category" name="category" class="form-input form-select" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <option value="vehicules" {{ old('category', $advertisement->category) == 'vehicules' ? 'selected' : '' }}>Véhicules</option>
                    <option value="immobilier" {{ old('category', $advertisement->category) == 'immobilier' ? 'selected' : '' }}>Immobilier</option>
                    <option value="emploi" {{ old('category', $advertisement->category) == 'emploi' ? 'selected' : '' }}>Emploi</option>
                    <option value="services" {{ old('category', $advertisement->category) == 'services' ? 'selected' : '' }}>Services</option>
                    <option value="multimedia" {{ old('category', $advertisement->category) == 'multimedia' ? 'selected' : '' }}>Multimédia</option>
                    <option value="maison" {{ old('category', $advertisement->category) == 'maison' ? 'selected' : '' }}>Maison & Jardin</option>
                    <option value="loisirs" {{ old('category', $advertisement->category) == 'loisirs' ? 'selected' : '' }}>Loisirs</option>
                    <option value="vetements" {{ old('category', $advertisement->category) == 'vetements' ? 'selected' : '' }}>Vêtements</option>
                    <option value="autres" {{ old('category', $advertisement->category) == 'autres' ? 'selected' : '' }}>Autres</option>
                </select>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label for="price" class="form-label">Prix (€)</label>
                    <input type="number" id="price" name="price" class="form-input" value="{{ old('price', $advertisement->price) }}" step="0.01" min="0">
                </div>
                
                <div class="form-group">
                    <label for="location" class="form-label">Localisation</label>
                    <input type="text" id="location" name="location" class="form-input" value="{{ old('location', $advertisement->location) }}" placeholder="Ville, région...">
                </div>
            </div>
            
            <div class="form-group">
                <label for="status" class="form-label">Statut</label>
                <select id="status" name="status" class="form-input form-select">
                    <option value="active" {{ old('status', $advertisement->status) == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="sold" {{ old('status', $advertisement->status) == 'sold' ? 'selected' : '' }}>Vendu</option>
                    <option value="inactive" {{ old('status', $advertisement->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label">Description *</label>
                <textarea id="description" name="description" class="form-input form-textarea" required>{{ old('description', $advertisement->description) }}</textarea>
            </div>
            
            <div class="form-group">
                <label for="image" class="form-label">Image</label>
                
                @if($advertisement->image)
                    <div class="current-image">
                        <p style="margin-bottom: 0.5rem; color: #6b7280;">Image actuelle :</p>
                        <img src="{{ Storage::url($advertisement->image) }}" alt="Image actuelle">
                    </div>
                @endif
                
                <div class="form-file" onclick="document.getElementById('image').click()">
                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <div>
                        <p style="margin: 0; color: #6b7280;">Cliquez pour changer l'image</p>
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.875rem; color: #9ca3af;">JPG, PNG, GIF jusqu'à 2MB</p>
                    </div>
                </div>
                <img id="preview" class="preview-image" style="display: none;">
            </div>
            
            <div class="form-actions">
                <a href="{{ route('advertisements.show', $advertisement) }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </div>
        </form>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html> 