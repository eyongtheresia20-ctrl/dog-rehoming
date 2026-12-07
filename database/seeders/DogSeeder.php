<?php

namespace Database\Seeders;

use App\Models\Dog;
use Illuminate\Database\Seeder;

class DogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Active Dogs Available for Rehoming
        $availableDogs = [
            [
                'name' => 'Bella',
                'breed' => 'Golden Retriever',
                'age' => '2 Years',
                'category' => 'young',
                'city' => 'Austin, TX',
                'latitude' => 30.2672,
                'longitude' => -97.7431,
                'image' => '/images/dog-1.jpg',
                'description' => 'Gentle and affectionate with children. Enjoys fetch in the yard and quiet evening cuddles. Fully house-trained and vaccinated.',
                'status' => 'available',
                'provider_name' => 'Emma Watson (Private Foster)',
                'provider_type' => 'private',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
            [
                'name' => 'Max',
                'breed' => 'Border Collie Mix',
                'age' => '9 Months',
                'category' => 'puppy',
                'city' => 'Denver, CO',
                'latitude' => 39.7392,
                'longitude' => -104.9903,
                'image' => '/images/dog-2.jpg',
                'description' => 'Clever, energetic, and eager to learn tricks. Ideal for an active owner or outdoorsy family who loves weekend hikes.',
                'status' => 'available',
                'provider_name' => 'Rocky Mountain Canine Rescue',
                'provider_type' => 'shelter',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
            [
                'name' => 'Luna',
                'breed' => 'French Bulldog',
                'age' => '3 Years',
                'category' => 'young',
                'city' => 'Seattle, WA',
                'latitude' => 47.6062,
                'longitude' => -122.3321,
                'image' => '/images/dog-3.jpg',
                'description' => 'Calm apartment dog who adores short walks and long sofa snoozes. Friendly with cats and other small companion dogs.',
                'status' => 'available',
                'provider_name' => 'Seattle Safe Paws Shelter',
                'provider_type' => 'shelter',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
            [
                'name' => 'Charlie',
                'breed' => 'Jack Russell Mix',
                'age' => '6 Months',
                'category' => 'puppy',
                'city' => 'Chicago, IL',
                'latitude' => 41.8781,
                'longitude' => -87.6298,
                'image' => '/images/dog-4.jpg',
                'description' => 'Curious and joyful puppy with high intelligence. Vaccinated with first puppy rounds, ready for loving family training.',
                'status' => 'available',
                'provider_name' => 'Windy City Dog Haven',
                'provider_type' => 'shelter',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => false,
            ],
            [
                'name' => 'Rocky',
                'breed' => 'German Shepherd',
                'age' => '4 Years',
                'category' => 'adult',
                'city' => 'San Diego, CA',
                'latitude' => 32.7157,
                'longitude' => -117.1611,
                'image' => '/images/dog-5.jpg',
                'description' => 'Impeccably trained, protective, and devoted. Excellent obedience recall and gentle manner with all human visitors.',
                'status' => 'available',
                'provider_name' => 'Marcus Vance (Private Owner)',
                'provider_type' => 'private',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
            [
                'name' => 'Daisy',
                'breed' => 'Beagle',
                'age' => '2 Years',
                'category' => 'young',
                'city' => 'Boston, MA',
                'latitude' => 42.3601,
                'longitude' => -71.0589,
                'image' => '/images/dog-6.jpg',
                'description' => 'Friendly, sociable, and cheerful hound. Great around other canines and loves exploring nature trails and backyard yards.',
                'status' => 'available',
                'provider_name' => 'New England Pet Rescue',
                'provider_type' => 'shelter',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
            [
                'name' => 'Teddy',
                'breed' => 'Goldendoodle',
                'age' => '1 Year',
                'category' => 'young',
                'city' => 'Dallas, TX',
                'latitude' => 32.7767,
                'longitude' => -96.7970,
                'image' => '/images/goldendoodle-hero.jpg',
                'description' => 'Gentle hypoallergenic Goldendoodle with soft curly coat and soulful eyes. Adores belly rubs and children.',
                'status' => 'available',
                'provider_name' => 'Texas Doodle Rescue',
                'provider_type' => 'shelter',
                'vaccinated' => true,
                'microchipped' => true,
                'neutered' => true,
            ],
        ];

        foreach ($availableDogs as $dogData) {
            Dog::updateOrCreate(
                ['name' => $dogData['name'], 'city' => $dogData['city']],
                $dogData
            );
        }

        // Generate verified historical rehomed dog records in database
        $rehomedBreeds = ['Goldendoodle', 'Labrador Retriever', 'Cavalier Spaniel', 'Poodle', 'Australian Shepherd', 'Boxer', 'Corgi'];
        $rehomedCities = ['Austin, TX', 'Denver, CO', 'Seattle, WA', 'Chicago, IL', 'San Diego, CA', 'Boston, MA', 'Dallas, TX'];

        for ($i = 1; $i <= 145; $i++) {
            $breed = $rehomedBreeds[$i % count($rehomedBreeds)];
            $city = $rehomedCities[$i % count($rehomedCities)];
            Dog::firstOrCreate(
                ['name' => "Rehomed Dog #$i", 'status' => 'rehomed'],
                [
                    'breed' => $breed,
                    'age' => ($i % 8 + 1).' Years',
                    'category' => ($i % 3 === 0) ? 'puppy' : (($i % 3 === 1) ? 'young' : 'adult'),
                    'city' => $city,
                    'description' => 'Successfully matched with a verified loving family.',
                    'status' => 'rehomed',
                    'provider_name' => 'Partner Dog Shelter',
                    'provider_type' => 'shelter',
                    'vaccinated' => true,
                    'microchipped' => true,
                    'neutered' => true,
                ]
            );
        }
    }
}
