<?php

namespace Database\Seeders;

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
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
        $createUser = function (array $attributes, string $role, ?int $merchantId = null, ?int $foodcourtId = null): User {
            $user = User::create($attributes);
            $user->role = $role;
            $user->merchant_id = $merchantId;
            $user->foodcourt_id = $foodcourtId;
            $user->save();

            return $user;
        };

        // Create Superadmin
        $superadmin = $createUser([
            'name' => 'Super Admin',
            'email' => 'admin@courtorder.com',
            'password' => Hash::make('password'),
        ], 'superadmin');

        // Create Food Courts
        $foodcourtJakarta = Foodcourt::create([
            'name' => 'Food Court Jakarta',
            'location' => 'Jakarta',
            'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            'description' => 'Premier food court in the heart of Jakarta',
            'open_time' => '10:00',
            'close_time' => '22:00',
            'total_tables' => 24,
            'is_active' => true,
        ]);

        $foodcourtJogja = Foodcourt::create([
            'name' => 'Food Court Jogja',
            'location' => 'Jogja',
            'address' => 'Jl. Malioboro No. 45, Yogyakarta',
            'description' => 'Traditional and modern cuisine in Yogyakarta',
            'open_time' => '09:00',
            'close_time' => '21:00',
            'total_tables' => 18,
            'is_active' => true,
        ]);

        // Create Owners
        $ownerJakarta = $createUser([
            'name' => 'Owner Jakarta',
            'email' => 'owner.jakarta@courtorder.com',
            'password' => Hash::make('password'),
        ], 'owner', foodcourtId: $foodcourtJakarta->id);

        $ownerJogja = $createUser([
            'name' => 'Owner Jogja',
            'email' => 'owner.jogja@courtorder.com',
            'password' => Hash::make('password'),
        ], 'owner', foodcourtId: $foodcourtJogja->id);

        // Create Merchants in Jakarta
        $merchantKFC = Merchant::create([
            'foodcourt_id' => $foodcourtJakarta->id,
            'name' => 'KFC',
            'description' => 'Kentucky Fried Chicken - Finger Lickin Good',
            'is_active' => true,
        ]);

        $merchantTruffleBelly = Merchant::create([
            'foodcourt_id' => $foodcourtJakarta->id,
            'name' => 'Truffle Belly',
            'description' => 'Premium Western Cuisine',
            'is_active' => true,
        ]);

        $merchantPadangSederhana = Merchant::create([
            'foodcourt_id' => $foodcourtJakarta->id,
            'name' => 'Padang Sederhana',
            'description' => 'Authentic Indonesian Padang Cuisine',
            'is_active' => true,
        ]);

        // Create Merchants in Jogja
        $merchantBakso = Merchant::create([
            'foodcourt_id' => $foodcourtJogja->id,
            'name' => 'Bakso President',
            'description' => 'The Best Meatball Soup in Town',
            'is_active' => true,
        ]);

        $merchantSate = Merchant::create([
            'foodcourt_id' => $foodcourtJogja->id,
            'name' => 'Sate Klathak Pak Pong',
            'description' => 'Traditional Grilled Satay',
            'is_active' => true,
        ]);

        // Create Merchant Users
        $merchantUserKFC = $createUser([
            'name' => 'Manager KFC',
            'email' => 'kfc@courtorder.com',
            'password' => Hash::make('password'),
        ], 'merchant', merchantId: $merchantKFC->id, foodcourtId: $foodcourtJakarta->id);

        $merchantUserTruffle = $createUser([
            'name' => 'Manager Truffle Belly',
            'email' => 'truffle@courtorder.com',
            'password' => Hash::make('password'),
        ], 'merchant', merchantId: $merchantTruffleBelly->id, foodcourtId: $foodcourtJakarta->id);

        $merchantUserPadang = $createUser([
            'name' => 'Manager Padang',
            'email' => 'padang@courtorder.com',
            'password' => Hash::make('password'),
        ], 'merchant', merchantId: $merchantPadangSederhana->id, foodcourtId: $foodcourtJakarta->id);

        $merchantUserBakso = $createUser([
            'name' => 'Manager Bakso',
            'email' => 'bakso@courtorder.com',
            'password' => Hash::make('password'),
        ], 'merchant', merchantId: $merchantBakso->id, foodcourtId: $foodcourtJogja->id);

        $merchantUserSate = $createUser([
            'name' => 'Manager Sate',
            'email' => 'sate@courtorder.com',
            'password' => Hash::make('password'),
        ], 'merchant', merchantId: $merchantSate->id, foodcourtId: $foodcourtJogja->id);

        // Create Menu Items for KFC
        MenuItem::create([
            'merchant_id' => $merchantKFC->id,
            'name' => 'Paket Ayam 2 Pcs',
            'description' => '2 pcs ayam goreng, nasi, dan minuman',
            'price' => 45000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 150,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantKFC->id,
            'name' => 'Bucket 9 Pcs',
            'description' => '9 pcs ayam goreng untuk berbagi',
            'price' => 135000,
            'is_available' => true,
            'is_bestseller' => false,
            'order_count' => 80,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantKFC->id,
            'name' => 'Burger Zinger',
            'description' => 'Burger dengan ayam zinger pedas',
            'price' => 35000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 120,
        ]);

        // Create Menu Items for Truffle Belly
        MenuItem::create([
            'merchant_id' => $merchantTruffleBelly->id,
            'name' => 'Truffle Beef Burger',
            'description' => 'Premium beef burger with truffle sauce',
            'price' => 85000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 95,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantTruffleBelly->id,
            'name' => 'Truffle Pasta',
            'description' => 'Creamy pasta with truffle oil',
            'price' => 75000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 110,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantTruffleBelly->id,
            'name' => 'Grilled Salmon',
            'description' => 'Fresh salmon with lemon butter sauce',
            'price' => 95000,
            'is_available' => true,
            'is_bestseller' => false,
            'order_count' => 65,
        ]);

        // Create Menu Items for Padang Sederhana
        MenuItem::create([
            'merchant_id' => $merchantPadangSederhana->id,
            'name' => 'Nasi Rendang',
            'description' => 'Nasi dengan rendang daging sapi',
            'price' => 35000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 200,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantPadangSederhana->id,
            'name' => 'Ayam Pop',
            'description' => 'Ayam goreng khas Padang yang lembut',
            'price' => 30000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 180,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantPadangSederhana->id,
            'name' => 'Gulai Kepala Kakap',
            'description' => 'Kepala ikan kakap dengan gulai kuning',
            'price' => 45000,
            'is_available' => true,
            'is_bestseller' => false,
            'order_count' => 90,
        ]);

        // Create Menu Items for Bakso President
        MenuItem::create([
            'merchant_id' => $merchantBakso->id,
            'name' => 'Bakso Komplit',
            'description' => 'Bakso dengan segala isian',
            'price' => 25000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 250,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantBakso->id,
            'name' => 'Bakso Urat',
            'description' => 'Bakso dengan urat sapi',
            'price' => 28000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 190,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantBakso->id,
            'name' => 'Mie Ayam Bakso',
            'description' => 'Mie ayam dengan bakso',
            'price' => 22000,
            'is_available' => true,
            'is_bestseller' => false,
            'order_count' => 140,
        ]);

        // Create Menu Items for Sate Klathak
        MenuItem::create([
            'merchant_id' => $merchantSate->id,
            'name' => 'Sate Kambing 10 Tusuk',
            'description' => 'Sate kambing bakar dengan bumbu khas',
            'price' => 50000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 160,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantSate->id,
            'name' => 'Sate Ayam 10 Tusuk',
            'description' => 'Sate ayam dengan bumbu kacang',
            'price' => 35000,
            'is_available' => true,
            'is_bestseller' => true,
            'order_count' => 210,
        ]);

        MenuItem::create([
            'merchant_id' => $merchantSate->id,
            'name' => 'Gulai Kambing',
            'description' => 'Gulai kambing dengan kuah gurih',
            'price' => 55000,
            'is_available' => true,
            'is_bestseller' => false,
            'order_count' => 85,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('Superadmin: admin@courtorder.com / password');
        $this->command->info('Owner Jakarta: owner.jakarta@courtorder.com / password');
        $this->command->info('Owner Jogja: owner.jogja@courtorder.com / password');
        $this->command->info('Merchant KFC: kfc@courtorder.com / password');
        $this->command->info('Merchant Truffle: truffle@courtorder.com / password');
        $this->command->info('Merchant Padang: padang@courtorder.com / password');
        $this->command->info('Merchant Bakso: bakso@courtorder.com / password');
        $this->command->info('Merchant Sate: sate@courtorder.com / password');
    }
}
