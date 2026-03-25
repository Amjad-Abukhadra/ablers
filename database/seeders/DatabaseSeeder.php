<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ablers.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Sample approved artworks
        $artworks = [
            [
                'creator_name' => 'Ahmad Al-Rashid',
                'submitter_name' => 'Rania Al-Rashid',
                'image_path' => 'artworks/sample1.jpg',
                'description' => 'A vibrant abstract painting full of color and emotion.',
                'status' => 'approved',
            ],
            [
                'creator_name' => 'Lina Haddad',
                'submitter_name' => 'Sara Haddad',
                'image_path' => 'artworks/sample2.jpg',
                'description' => 'A beautiful landscape inspired by the Jordan Valley.',
                'status' => 'approved',
            ],
            [
                'creator_name' => 'Youssef Nasser',
                'submitter_name' => 'Karim Nasser',
                'image_path' => 'artworks/sample3.jpg',
                'description' => 'Geometric patterns with bold, joyful colors.',
                'status' => 'approved',
            ],
        ];

        foreach ($artworks as $artworkData) {
            $artwork = Artwork::create($artworkData);

            // Create two products per artwork
            Product::create([
                'artwork_id' => $artwork->id,
                'type' => 'tshirt',
                'price' => 25.00,
                'description' => 'High-quality cotton T-shirt featuring "' . $artwork->creator_name . '" artwork.',
            ]);
            Product::create([
                'artwork_id' => $artwork->id,
                'type' => 'hoodie',
                'price' => 45.00,
                'description' => 'Comfortable hoodie featuring "' . $artwork->creator_name . '" artwork.',
            ]);
        }
    }
}
