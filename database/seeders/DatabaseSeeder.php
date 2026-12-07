<?php

namespace Database\Seeders;

use App\Models\AdoptionApplication;
use App\Models\Dog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a user for each role: Client, Dog Provider, and Admin
        $client = User::updateOrCreate(
            ['email' => 'client@goldendoodle.test'],
            [
                'name' => 'Alex Johnson',
                'password' => Hash::make('password123'),
                'role' => 'client',
                'phone' => '+234 801 234 5678',
                'city' => 'Austin, TX',
            ]
        );

        $provider = User::updateOrCreate(
            ['email' => 'provider@goldendoodle.test'],
            [
                'name' => 'Golden Paws Sanctuary',
                'password' => Hash::make('password123'),
                'role' => 'provider',
                'phone' => '+1 512 555 0199',
                'city' => 'Denver, CO',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@goldendoodle.test'],
            [
                'name' => 'Goldendoodle Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '+1 800 555 3647',
                'city' => 'Sanctuary Headquarters',
            ]
        );

        // 2. Run Dog Seeder
        $this->call(DogSeeder::class);

        // Associate existing available dogs to provider if user_id is null
        Dog::whereNull('user_id')->update([
            'user_id' => $provider->id,
            'provider_name' => 'Golden Paws Sanctuary',
        ]);

        // 3. Seed Sample Adoption Applications
        $bella = Dog::where('name', 'Bella')->first();
        $max = Dog::where('name', 'Max')->first();
        $charlie = Dog::where('name', 'Charlie')->first();

        if ($bella) {
            AdoptionApplication::updateOrCreate(
                ['user_id' => $client->id, 'dog_id' => $bella->id],
                [
                    'applicant_name' => $client->name,
                    'applicant_email' => $client->email,
                    'applicant_phone' => $client->phone,
                    'home_environment' => 'House with Secure Fenced Yard',
                    'care_plan' => 'I work remotely from home and have a spacious fenced garden. Bella will have constant company and daily walks in the park.',
                    'status' => 'pending',
                    'provider_notes' => 'Application received, initial phone screening planned.',
                ]
            );
        }

        if ($max) {
            AdoptionApplication::updateOrCreate(
                ['user_id' => $client->id, 'dog_id' => $max->id],
                [
                    'applicant_name' => $client->name,
                    'applicant_email' => $client->email,
                    'applicant_phone' => $client->phone,
                    'home_environment' => 'Townhouse with Patio',
                    'care_plan' => 'Experienced dog lover, previous owner of a Border Collie for 11 years. Highly active weekend hiker.',
                    'status' => 'approved',
                    'provider_notes' => 'Home environment verified. Ready for meet-and-greet on Saturday!',
                ]
            );
        }

        if ($charlie) {
            AdoptionApplication::updateOrCreate(
                ['user_id' => $client->id, 'dog_id' => $charlie->id],
                [
                    'applicant_name' => $client->name,
                    'applicant_email' => $client->email,
                    'applicant_phone' => $client->phone,
                    'home_environment' => 'Farm / Rural Acreage',
                    'care_plan' => 'Open countryside property with 3 acres. Plenty of room to exercise safely.',
                    'status' => 'under_review',
                    'provider_notes' => 'Reviewing veterinary references.',
                ]
            );
        }
    }
}
