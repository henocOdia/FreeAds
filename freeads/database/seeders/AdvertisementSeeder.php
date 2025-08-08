<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Advertisement;
use App\Models\User;

class AdvertisementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le premier utilisateur ou en créer un
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Utilisateur Test',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        $advertisements = [
            [
                'title' => 'iPhone 13 Pro - Excellent état',
                'description' => 'iPhone 13 Pro 128GB en excellent état, acheté il y a 6 mois. Livré avec chargeur et coque. Pas de rayures, batterie à 95%.',
                'price' => 699.99,
                'category' => 'multimedia',
                'location' => 'Paris',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Peugeot 208 - 2019 - Diesel',
                'description' => 'Peugeot 208 Diesel de 2019, 45 000 km, très bon état. Contrôle technique OK, assurance jusqu\'en décembre. Vente pour changement de véhicule.',
                'price' => 12500.00,
                'category' => 'vehicules',
                'location' => 'Lyon',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Appartement T3 - Centre ville',
                'description' => 'Bel appartement T3 de 65m² au centre ville, 2 chambres, cuisine équipée, balcon. Idéal pour jeune couple ou petite famille.',
                'price' => 185000.00,
                'category' => 'immobilier',
                'location' => 'Marseille',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Canapé cuir - 3 places',
                'description' => 'Canapé cuir marron 3 places, très confortable. Acheté il y a 2 ans, parfait état. Livraison possible.',
                'price' => 450.00,
                'category' => 'maison',
                'location' => 'Toulouse',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Guitare acoustique Yamaha',
                'description' => 'Guitare acoustique Yamaha en excellent état. Idéale pour débutant ou confirmé. Livrée avec housse et accordeur.',
                'price' => 180.00,
                'category' => 'loisirs',
                'location' => 'Bordeaux',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Service de jardinage',
                'description' => 'Service de jardinage professionnel : tonte, taille, désherbage, plantation. Tarifs compétitifs, devis gratuit.',
                'price' => null,
                'category' => 'services',
                'location' => 'Nantes',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Vélo VTT - Trek Marlin 5',
                'description' => 'Vélo VTT Trek Marlin 5, taille L, très bon état. Idéal pour randonnées et chemins forestiers. Vendu avec casque et pompe.',
                'price' => 350.00,
                'category' => 'loisirs',
                'location' => 'Strasbourg',
                'status' => 'active',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Machine à laver Samsung',
                'description' => 'Machine à laver Samsung 8kg, achetée il y a 3 ans. Fonctionne parfaitement, vente pour déménagement.',
                'price' => 200.00,
                'category' => 'maison',
                'location' => 'Nice',
                'status' => 'active',
                'user_id' => $user->id,
            ],
        ];

        foreach ($advertisements as $advertisement) {
            Advertisement::create($advertisement);
        }
    }
}
