<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@inventarich.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Create a regular Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventarich.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample categories
        $categories = [
            [
                'name' => 'Cameras',
                'description' => 'Digital cameras, DSLRs, mirrorless cameras, and cinema cameras',
            ],
            [
                'name' => 'Lenses',
                'description' => 'Camera lenses of various focal lengths and types',
            ],
            [
                'name' => 'Lighting Equipment',
                'description' => 'Studio lights, LED panels, softboxes, and light modifiers',
            ],
            [
                'name' => 'Audio Equipment',
                'description' => 'Microphones, recorders, and audio accessories',
            ],
            [
                'name' => 'Accessories',
                'description' => 'Tripods, gimbals, batteries, memory cards, and other accessories',
            ],
            [
                'name' => 'Grip Equipment',
                'description' => 'C-stands, boom poles, sandbags, and rigging equipment',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
