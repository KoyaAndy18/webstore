<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
        
        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Create sample motorcycles
        Motorcycle::create([
            'brand' => 'Honda',
            'model' => 'CBR600RR',
            'year' => 2023,
            'price' => 11999,
            'engine_size' => '600cc',
            'color' => 'Red',
            'mileage' => 0,
            'description' => 'The Honda CBR600RR is a sport bike known for its exceptional handling and race-inspired performance.',
            'image' => 'https://picsum.photos/seed/1/400/200',
            'is_featured' => true,
            'is_available' => true,
        ]);
        
        Motorcycle::create([
            'brand' => 'Yamaha',
            'model' => 'MT-07',
            'year' => 2023,
            'price' => 7999,
            'engine_size' => '689cc',
            'color' => 'Storm Fluo',
            'mileage' => 1500,
            'description' => 'Versatile and fun, the MT-07 is perfect for both city commuting and weekend adventures.',
            'image' => 'https://picsum.photos/seed/2/400/200',
            'is_featured' => true,
            'is_available' => true,
        ]);
        
        // Create sample testimonial
        Testimonial::create([
            'customer_name' => 'John Doe',
            'content' => 'Amazing service! Found my dream bike and the staff was incredibly helpful.',
            'rating' => 5,
            'motorcycle_model' => 'Honda CBR600RR',
            'is_approved' => true,
        ]);
    }
}
