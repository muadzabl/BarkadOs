<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Service;
use App\Models\StockProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = [
            ['name' => 'Rian Hidayat', 'phone' => '081234567891', 'status' => 'active'],
            ['name' => 'Doni Setiawan', 'phone' => '081234567892', 'status' => 'active'],
            ['name' => 'Eko Prasetyo', 'phone' => '081234567893', 'status' => 'active'],
        ];
        foreach ($barbers as $b) {
            Barber::firstOrCreate(['name' => $b['name']], $b);
        }

        $firstBarber = Barber::first();

        User::firstOrCreate(
            ['email' => 'kadir@gmail.com'],
            [
                'name' => 'Abdul Kadir Jailani',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        User::firstOrCreate(
            ['email' => 'cimen@gmail.com'],
            [
                'name' => 'Salahudin',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
            ]
        );

        User::firstOrCreate(
            ['email' => 'baba@gmail.com'],
            [
                'name' => 'Baba (Kasir)',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
                'barber_id' => $firstBarber?->id,
            ]
        );

        $services = [
            ['name' => 'Gentleman Haircut + Wash', 'price' => 50000, 'default_commission' => 20000, 'is_active' => 1],
            ['name' => 'Premium Haircut + Massage + Hot Towel', 'price' => 75000, 'default_commission' => 30000, 'is_active' => 1],
            ['name' => 'Kids Haircut', 'price' => 40000, 'default_commission' => 15000, 'is_active' => 1],
            ['name' => 'Beard Trim & Shave', 'price' => 25000, 'default_commission' => 10000, 'is_active' => 1],
            ['name' => 'Hair Color / Basic Black', 'price' => 60000, 'default_commission' => 25000, 'is_active' => 1],
        ];
        foreach ($services as $s) {
            Service::firstOrCreate(['name' => $s['name']], $s);
        }

        $products = [
            ['name' => 'Pomade Water Based', 'category' => 'Pomade & Styling', 'unit' => 'botol', 'stock_qty' => 15, 'min_stock' => 5, 'buy_price' => 25000, 'sell_price' => 45000],
            ['name' => 'Pomade Oil Based', 'category' => 'Pomade & Styling', 'unit' => 'botol', 'stock_qty' => 8, 'min_stock' => 5, 'buy_price' => 30000, 'sell_price' => 55000],
            ['name' => 'Hair Wax Premium', 'category' => 'Pomade & Styling', 'unit' => 'botol', 'stock_qty' => 12, 'min_stock' => 5, 'buy_price' => 20000, 'sell_price' => 38000],
            ['name' => 'Shampoo Barbershop 500ml', 'category' => 'Perawatan Rambut', 'unit' => 'botol', 'stock_qty' => 6, 'min_stock' => 3, 'buy_price' => 35000, 'sell_price' => 60000],
        ];
        foreach ($products as $p) {
            StockProduct::firstOrCreate(['name' => $p['name']], $p);
        }
    }
}
