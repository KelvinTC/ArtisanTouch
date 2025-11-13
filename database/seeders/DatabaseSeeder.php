<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ArtisanProfile;
use App\Models\ClientProfile;
use App\Models\PortfolioItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Model::unguard();

        // User

        /** @var User $user */
        $user = User::query()->create([
            'name' => 'KC',
            'last_name' => 'System',
            'email' => 'kchisanga@system',
            'phone' => '263772222545',
            'password' => Hash::make('password'),
            'two_factor' => 'disabled',
            'password_expiry_days' => '365',
            'password_reset' => null,
            'password_last_changed' => now()
        ]);

        // Roles Permissions

        collect([

            'manage-users',
            'manage-configuration',

        ])->each(function ($permission){

            /** @var Role $admin */
            $admin = Role::query()->create([
                'name' => $permission,
            ]);

            $admin->givePermissionTo(Permission::query()->create([
                'name' => $permission
            ]));
        });

        $user->assignRole(Role::all());


        Artisan::call('seed:system');
        Artisan::call('seed:reports');

        // Seed artisan and client data
        $this->seedArtisansAndClients();

    }

    private function seedArtisansAndClients()
    {
        // Define artisan data with diverse skills and locations
        $artisansData = [
            [
                'name' => 'Sarah',
                'last_name' => 'Miller',
                'email' => 'sarah.miller@artisan.com',
                'phone' => '+1234567890',
                'city' => 'Seattle',
                'state' => 'Washington',
                'country' => 'USA',
                'specialty' => 'woodworking',
                'bio' => 'Master woodworker with 15+ years of experience creating custom furniture and cabinetry.',
                'hourly_rate' => 85.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Oak Dining Table',
                        'description' => 'Handcrafted dining table made from sustainable oak wood with intricate joinery.',
                        'category' => 'furniture',
                        'price' => 1200.00,
                        'completion_time_days' => 21,
                        'media_url' => 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=800'
                    ],
                    [
                        'title' => 'Rustic Kitchen Cabinets',
                        'description' => 'Complete kitchen cabinet set with custom hardware and soft-close hinges.',
                        'category' => 'cabinetry',
                        'price' => 3500.00,
                        'completion_time_days' => 35,
                        'media_url' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800'
                    ]
                ]
            ],
            [
                'name' => 'Marcus',
                'last_name' => 'Johnson',
                'email' => 'marcus.j@artisan.com',
                'phone' => '+1234567891',
                'city' => 'Austin',
                'state' => 'Texas',
                'country' => 'USA',
                'specialty' => 'jewelry',
                'bio' => 'Award-winning jewelry designer specializing in custom engagement rings and precious metals.',
                'hourly_rate' => 120.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Diamond Engagement Ring',
                        'description' => 'Handcrafted platinum ring with ethically sourced diamonds.',
                        'category' => 'jewelry',
                        'price' => 2800.00,
                        'completion_time_days' => 14,
                        'media_url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=800'
                    ],
                    [
                        'title' => 'Silver Artisan Necklace',
                        'description' => 'Unique sterling silver necklace with hand-stamped patterns.',
                        'category' => 'jewelry',
                        'price' => 450.00,
                        'completion_time_days' => 7,
                        'media_url' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800'
                    ]
                ]
            ],
            [
                'name' => 'Elena',
                'last_name' => 'Rodriguez',
                'email' => 'elena.r@artisan.com',
                'phone' => '+1234567892',
                'city' => 'Santa Fe',
                'state' => 'New Mexico',
                'country' => 'USA',
                'specialty' => 'pottery',
                'bio' => 'Traditional potter creating functional and decorative ceramics using ancient techniques.',
                'hourly_rate' => 65.00,
                'portfolio_items' => [
                    [
                        'title' => 'Handmade Ceramic Dinnerware Set',
                        'description' => 'Complete 8-piece dinnerware set with unique glazing techniques.',
                        'category' => 'pottery',
                        'price' => 320.00,
                        'completion_time_days' => 28,
                        'media_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
                    ],
                    [
                        'title' => 'Decorative Ceramic Vases',
                        'description' => 'Set of three artistic vases with southwestern-inspired patterns.',
                        'category' => 'pottery',
                        'price' => 180.00,
                        'completion_time_days' => 14,
                        'media_url' => 'https://images.unsplash.com/photo-1578166909784-4e88e2ff64b9?w=800'
                    ]
                ]
            ],
            [
                'name' => 'David',
                'last_name' => 'Chen',
                'email' => 'david.chen@artisan.com',
                'phone' => '+1234567893',
                'city' => 'Portland',
                'state' => 'Oregon',
                'country' => 'USA',
                'specialty' => 'metalworking',
                'bio' => 'Skilled metalworker and blacksmith creating custom ironwork and sculptures.',
                'hourly_rate' => 95.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Iron Garden Gate',
                        'description' => 'Hand-forged iron gate with decorative scrollwork and durable finish.',
                        'category' => 'metalwork',
                        'price' => 1500.00,
                        'completion_time_days' => 18,
                        'media_url' => 'https://images.unsplash.com/photo-1582582621959-48d27397dc69?w=800'
                    ],
                    [
                        'title' => 'Metal Sculpture Art Piece',
                        'description' => 'Abstract metal sculpture suitable for indoor or outdoor display.',
                        'category' => 'sculpture',
                        'price' => 800.00,
                        'completion_time_days' => 12,
                        'media_url' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800'
                    ]
                ]
            ],
            [
                'name' => 'Isabella',
                'last_name' => 'Thompson',
                'email' => 'isabella.t@artisan.com',
                'phone' => '+1234567894',
                'city' => 'Asheville',
                'state' => 'North Carolina',
                'country' => 'USA',
                'specialty' => 'textile',
                'bio' => 'Expert textile artist specializing in custom clothing and fiber arts.',
                'hourly_rate' => 75.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Wedding Dress',
                        'description' => 'Bespoke wedding gown with hand-embroidered details and silk fabric.',
                        'category' => 'clothing',
                        'price' => 2200.00,
                        'completion_time_days' => 42,
                        'media_url' => 'https://images.unsplash.com/photo-1594736797933-d0c6b7d3c6e4?w=800'
                    ],
                    [
                        'title' => 'Handwoven Tapestry',
                        'description' => 'Large decorative tapestry with geometric patterns and natural dyes.',
                        'category' => 'textile',
                        'price' => 650.00,
                        'completion_time_days' => 25,
                        'media_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
                    ]
                ]
            ],
            [
                'name' => 'Michael',
                'last_name' => 'Anderson',
                'email' => 'michael.a@artisan.com',
                'phone' => '+1234567895',
                'city' => 'Denver',
                'state' => 'Colorado',
                'country' => 'USA',
                'specialty' => 'glass',
                'bio' => 'Master glassblower creating stunning decorative and functional glass pieces.',
                'hourly_rate' => 110.00,
                'portfolio_items' => [
                    [
                        'title' => 'Stained Glass Window Panel',
                        'description' => 'Custom stained glass panel with intricate religious motifs.',
                        'category' => 'glass',
                        'price' => 950.00,
                        'completion_time_days' => 20,
                        'media_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
                    ],
                    [
                        'title' => 'Blown Glass Art Collection',
                        'description' => 'Set of five unique blown glass pieces with vibrant colors.',
                        'category' => 'glass',
                        'price' => 1200.00,
                        'completion_time_days' => 16,
                        'media_url' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800'
                    ]
                ]
            ],
            [
                'name' => 'Rachel',
                'last_name' => 'Williams',
                'email' => 'rachel.w@artisan.com',
                'phone' => '+1234567896',
                'city' => 'Charleston',
                'state' => 'South Carolina',
                'country' => 'USA',
                'specialty' => 'painting',
                'bio' => 'Professional artist specializing in custom portraits and mural work.',
                'hourly_rate' => 80.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Family Portrait',
                        'description' => 'Oil painting portrait capturing family memories in realistic detail.',
                        'category' => 'painting',
                        'price' => 1800.00,
                        'completion_time_days' => 30,
                        'media_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
                    ],
                    [
                        'title' => 'Restaurant Mural Commission',
                        'description' => 'Large-scale mural depicting local landscape and culture.',
                        'category' => 'mural',
                        'price' => 4500.00,
                        'completion_time_days' => 45,
                        'media_url' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800'
                    ]
                ]
            ],
            [
                'name' => 'James',
                'last_name' => 'Brown',
                'email' => 'james.b@artisan.com',
                'phone' => '+1234567897',
                'city' => 'Nashville',
                'state' => 'Tennessee',
                'country' => 'USA',
                'specialty' => 'leather',
                'bio' => 'Traditional leather craftsman creating durable and stylish leather goods.',
                'hourly_rate' => 70.00,
                'portfolio_items' => [
                    [
                        'title' => 'Custom Leather Messenger Bag',
                        'description' => 'Handstitched leather bag with brass hardware and personalized embossing.',
                        'category' => 'leather',
                        'price' => 280.00,
                        'completion_time_days' => 10,
                        'media_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
                    ],
                    [
                        'title' => 'Leather Boot Restoration',
                        'description' => 'Professional restoration of vintage leather boots with new soles.',
                        'category' => 'restoration',
                        'price' => 150.00,
                        'completion_time_days' => 7,
                        'media_url' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800'
                    ]
                ]
            ]
        ];

        // Create artisans
        foreach ($artisansData as $artisanData) {
            // Create user
            $user = User::create([
                'name' => $artisanData['name'],
                'last_name' => $artisanData['last_name'],
                'email' => $artisanData['email'],
                'phone' => $artisanData['phone'],
                'password' => Hash::make('password'),
                'role' => 'artisan',
                'city' => $artisanData['city'],
                'state' => $artisanData['state'],
                'country' => $artisanData['country'],
                'is_activated' => true,
                'password_reset' => null,
                'password_last_changed' => now()
            ]);

            // Create artisan profile using existing columns
            $artisanProfile = ArtisanProfile::create([
                'user_id' => $user->id,
                'skills' => $artisanData['specialty'],
                'portfolio_description' => $artisanData['bio'],
                'views' => rand(50, 500),
                'availability' => 'available'
            ]);

            // Create portfolio items
            foreach ($artisanData['portfolio_items'] as $itemData) {
                PortfolioItem::create([
                    'artisan_id' => $user->id,
                    'title' => $itemData['title'],
                    'description' => $itemData['description'],
                    'category' => $itemData['category'],
                    'price' => $itemData['price'],
                    'completion_time_days' => $itemData['completion_time_days'],
                    'media_type' => 'image',
                    'media_url' => $itemData['media_url'],
                    'views' => rand(20, 200),
                    'is_featured' => rand(0, 1) === 1,
                    'created_at' => now()->subDays(rand(1, 90))
                ]);
            }
        }

        // Create client accounts
        $clientsData = [
            [
                'name' => 'Jennifer',
                'last_name' => 'Smith',
                'email' => 'jennifer.smith@client.com',
                'phone' => '+1555000001',
                'city' => 'Los Angeles',
                'state' => 'California',
                'country' => 'USA'
            ],
            [
                'name' => 'Robert',
                'last_name' => 'Davis',
                'email' => 'robert.davis@client.com',
                'phone' => '+1555000002',
                'city' => 'Chicago',
                'state' => 'Illinois',
                'country' => 'USA'
            ],
            [
                'name' => 'Lisa',
                'last_name' => 'Wilson',
                'email' => 'lisa.wilson@client.com',
                'phone' => '+1555000003',
                'city' => 'Miami',
                'state' => 'Florida',
                'country' => 'USA'
            ],
            [
                'name' => 'Kevin',
                'last_name' => 'Martinez',
                'email' => 'kevin.martinez@client.com',
                'phone' => '+1555000004',
                'city' => 'Phoenix',
                'state' => 'Arizona',
                'country' => 'USA'
            ],
            [
                'name' => 'Amanda',
                'last_name' => 'Taylor',
                'email' => 'amanda.taylor@client.com',
                'phone' => '+1555000005',
                'city' => 'Boston',
                'state' => 'Massachusetts',
                'country' => 'USA'
            ]
        ];

        // Create clients
        foreach ($clientsData as $clientData) {
            $user = User::create([
                'name' => $clientData['name'],
                'last_name' => $clientData['last_name'],
                'email' => $clientData['email'],
                'phone' => $clientData['phone'],
                'password' => Hash::make('password'),
                'role' => 'client',
                'city' => $clientData['city'],
                'state' => $clientData['state'],
                'country' => $clientData['country'],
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
