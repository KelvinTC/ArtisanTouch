<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ArtisanProfile;
use App\Models\ClientProfile;
use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ArtisanClientSeeder extends Seeder
{
    public function run(): void
    {
        // Create artisans with portfolio items - diverse categories
        $artisansData = [
            // Woodworking
            [
                'name' => 'Sarah', 'last_name' => 'Miller', 'email' => 'sarah.miller@artisan.com',
                'city' => 'Seattle', 'state' => 'Washington', 'specialty' => 'Woodworking',
                'bio' => 'Master woodworker with 15+ years of experience in custom furniture.',
                'items' => [
                    ['title' => 'Custom Oak Dining Table', 'category' => 'furniture'],
                    ['title' => 'Rustic Kitchen Cabinets', 'category' => 'cabinetry']
                ]
            ],
            [
                'name' => 'Robert', 'last_name' => 'Thompson', 'email' => 'robert.t@artisan.com',
                'city' => 'Nashville', 'state' => 'Tennessee', 'specialty' => 'Woodworking',
                'bio' => 'Specializing in handcrafted guitar bodies and wooden instruments.',
                'items' => [
                    ['title' => 'Acoustic Guitar Body', 'category' => 'instruments'],
                    ['title' => 'Wooden Rocking Chair', 'category' => 'furniture']
                ]
            ],
            
            // Jewelry Making
            [
                'name' => 'Marcus', 'last_name' => 'Johnson', 'email' => 'marcus.j@artisan.com',
                'city' => 'Austin', 'state' => 'Texas', 'specialty' => 'Jewelry Making',
                'bio' => 'Award-winning jewelry designer specializing in custom engagement rings.',
                'items' => [
                    ['title' => 'Custom Diamond Ring', 'category' => 'jewelry'],
                    ['title' => 'Silver Artisan Necklace', 'category' => 'jewelry']
                ]
            ],
            [
                'name' => 'Sophia', 'last_name' => 'Martinez', 'email' => 'sophia.m@artisan.com',
                'city' => 'Santa Barbara', 'state' => 'California', 'specialty' => 'Jewelry Making',
                'bio' => 'Contemporary jewelry artist creating bold statement pieces.',
                'items' => [
                    ['title' => 'Geometric Gold Earrings', 'category' => 'jewelry'],
                    ['title' => 'Rose Gold Wedding Band Set', 'category' => 'jewelry']
                ]
            ],
            
            // Pottery & Ceramics
            [
                'name' => 'Elena', 'last_name' => 'Rodriguez', 'email' => 'elena.r@artisan.com',
                'city' => 'Santa Fe', 'state' => 'New Mexico', 'specialty' => 'Pottery',
                'bio' => 'Traditional potter creating functional ceramics using ancient techniques.',
                'items' => [
                    ['title' => 'Ceramic Dinnerware Set', 'category' => 'pottery'],
                    ['title' => 'Decorative Southwestern Vases', 'category' => 'pottery']
                ]
            ],
            [
                'name' => 'James', 'last_name' => 'Wright', 'email' => 'james.w@artisan.com',
                'city' => 'Asheville', 'state' => 'North Carolina', 'specialty' => 'Pottery',
                'bio' => 'Modern ceramic artist creating sculptural pottery pieces.',
                'items' => [
                    ['title' => 'Abstract Ceramic Bowl Collection', 'category' => 'pottery'],
                    ['title' => 'Glazed Garden Planters', 'category' => 'pottery']
                ]
            ],
            
            // Metalworking
            [
                'name' => 'David', 'last_name' => 'Chen', 'email' => 'david.chen@artisan.com',
                'city' => 'Portland', 'state' => 'Oregon', 'specialty' => 'Metalworking',
                'bio' => 'Skilled blacksmith creating custom ironwork and sculptures.',
                'items' => [
                    ['title' => 'Wrought Iron Garden Gate', 'category' => 'metalwork'],
                    ['title' => 'Abstract Metal Sculpture', 'category' => 'sculpture']
                ]
            ],
            [
                'name' => 'Maria', 'last_name' => 'Santos', 'email' => 'maria.s@artisan.com',
                'city' => 'Phoenix', 'state' => 'Arizona', 'specialty' => 'Metalworking',
                'bio' => 'Contemporary metal artist specializing in copper and brass work.',
                'items' => [
                    ['title' => 'Copper Wind Chimes', 'category' => 'metalwork'],
                    ['title' => 'Brass Kitchen Hardware', 'category' => 'metalwork']
                ]
            ],
            
            // Textile Arts
            [
                'name' => 'Isabella', 'last_name' => 'Foster', 'email' => 'isabella.f@artisan.com',
                'city' => 'Charleston', 'state' => 'South Carolina', 'specialty' => 'Textile Arts',
                'bio' => 'Master weaver creating custom tapestries and traditional textiles.',
                'items' => [
                    ['title' => 'Hand-woven Wall Tapestry', 'category' => 'textile'],
                    ['title' => 'Custom Table Runners', 'category' => 'textile']
                ]
            ],
            [
                'name' => 'Rachel', 'last_name' => 'Kim', 'email' => 'rachel.k@artisan.com',
                'city' => 'Portland', 'state' => 'Maine', 'specialty' => 'Textile Arts',
                'bio' => 'Fashion designer creating sustainable, handmade clothing.',
                'items' => [
                    ['title' => 'Organic Cotton Dresses', 'category' => 'clothing'],
                    ['title' => 'Hand-knitted Sweaters', 'category' => 'clothing']
                ]
            ],
            
            // Glass Art
            [
                'name' => 'Michael', 'last_name' => 'Anderson', 'email' => 'michael.a@artisan.com',
                'city' => 'Corning', 'state' => 'New York', 'specialty' => 'Glass Art',
                'bio' => 'Master glassblower creating stunning decorative and functional pieces.',
                'items' => [
                    ['title' => 'Stained Glass Window Panel', 'category' => 'glass'],
                    ['title' => 'Hand-blown Glass Vase Collection', 'category' => 'glass']
                ]
            ],
            [
                'name' => 'Amanda', 'last_name' => 'Blake', 'email' => 'amanda.b@artisan.com',
                'city' => 'Venice', 'state' => 'California', 'specialty' => 'Glass Art',
                'bio' => 'Contemporary glass artist specializing in fused glass art.',
                'items' => [
                    ['title' => 'Fused Glass Wall Art', 'category' => 'glass'],
                    ['title' => 'Glass Jewelry Collection', 'category' => 'glass']
                ]
            ],
            
            // Painting & Art
            [
                'name' => 'Carlos', 'last_name' => 'Rivera', 'email' => 'carlos.r@artisan.com',
                'city' => 'Miami', 'state' => 'Florida', 'specialty' => 'Painting',
                'bio' => 'Professional muralist and portrait artist with Caribbean influences.',
                'items' => [
                    ['title' => 'Custom Family Portraits', 'category' => 'painting'],
                    ['title' => 'Tropical Landscape Paintings', 'category' => 'painting']
                ]
            ],
            [
                'name' => 'Emma', 'last_name' => 'Johnson', 'email' => 'emma.j@artisan.com',
                'city' => 'Taos', 'state' => 'New Mexico', 'specialty' => 'Painting',
                'bio' => 'Abstract painter creating vibrant contemporary art pieces.',
                'items' => [
                    ['title' => 'Abstract Canvas Collection', 'category' => 'painting'],
                    ['title' => 'Desert Sunrise Series', 'category' => 'painting']
                ]
            ],
            
            // Leather Crafts
            [
                'name' => 'Thomas', 'last_name' => 'Brown', 'email' => 'thomas.b@artisan.com',
                'city' => 'Austin', 'state' => 'Texas', 'specialty' => 'Leather Crafts',
                'bio' => 'Traditional leather craftsman creating durable goods and accessories.',
                'items' => [
                    ['title' => 'Handmade Leather Bags', 'category' => 'leather'],
                    ['title' => 'Custom Leather Belts', 'category' => 'leather']
                ]
            ],
            [
                'name' => 'Victoria', 'last_name' => 'Stone', 'email' => 'victoria.s@artisan.com',
                'city' => 'Denver', 'state' => 'Colorado', 'specialty' => 'Leather Crafts',
                'bio' => 'Designer leather goods artist focusing on contemporary styles.',
                'items' => [
                    ['title' => 'Minimalist Leather Wallets', 'category' => 'leather'],
                    ['title' => 'Leather Journal Covers', 'category' => 'leather']
                ]
            ]
        ];

        foreach ($artisansData as $data) {
            if (!User::where('email', $data['email'])->exists()) {
                $user = User::create([
                    'name' => $data['name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => '+1234567890',
                    'password' => Hash::make('password'),
                    'role' => 'artisan',
                    'city' => $data['city'],
                    'state' => $data['state'],
                    'country' => 'USA',
                    'is_activated' => true,
                    'password_reset' => null,
                    'password_last_changed' => now()
                ]);

                ArtisanProfile::create([
                    'user_id' => $user->id,
                    'skills' => $data['specialty'],
                    'portfolio_description' => $data['bio'],
                    'views' => rand(50, 300),
                    'availability' => ['status' => 'available', 'hours' => 'flexible']
                ]);

                foreach ($data['items'] as $item) {
                    PortfolioItem::create([
                        'artisan_id' => $user->id,
                        'title' => $item['title'],
                        'description' => 'High-quality handcrafted item showcasing excellent workmanship.',
                        'media_url' => 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=800',
                        'type' => 'image',
                        'views' => rand(20, 150),
                        'created_at' => now()->subDays(rand(1, 60))
                    ]);
                }
            }
        }

        // Create clients
        $clientsData = [
            ['name' => 'Jennifer', 'last_name' => 'Smith', 'email' => 'jennifer.smith@client.com', 'city' => 'Los Angeles'],
            ['name' => 'Robert', 'last_name' => 'Davis', 'email' => 'robert.davis@client.com', 'city' => 'Chicago'],
            ['name' => 'Lisa', 'last_name' => 'Wilson', 'email' => 'lisa.wilson@client.com', 'city' => 'Miami']
        ];

        foreach ($clientsData as $data) {
            if (!User::where('email', $data['email'])->exists()) {
                $user = User::create([
                    'name' => $data['name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => '+1555000001',
                    'password' => Hash::make('password'),
                    'role' => 'client',
                    'city' => $data['city'],
                    'state' => 'California',
                    'country' => 'USA',
                    'is_activated' => true,
                    'password_reset' => null,
                    'password_last_changed' => now()
                ]);

                ClientProfile::create([
                    'user_id' => $user->id,
                    'company_name' => null
                ]);
            }
        }
    }
}
