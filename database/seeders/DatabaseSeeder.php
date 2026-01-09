<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir']);

        // Create users
        $manager = User::firstOrCreate(
            ['email' => 'manager@apotek.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
            ]
        );
        $manager->assignRole($managerRole);

        $admin = User::firstOrCreate(
            ['email' => 'admin@apotek.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        $kasir = User::firstOrCreate(
            ['email' => 'kasir@apotek.com'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('password'),
            ]
        );
        $kasir->assignRole($kasirRole);

        // Create categories
        $categories = [
            ['name' => 'Obat Bebas', 'description' => 'Obat yang dapat dibeli tanpa resep'],
            ['name' => 'Obat Bebas Terbatas', 'description' => 'Obat yang dapat dibeli dengan peringatan'],
            ['name' => 'Obat Keras', 'description' => 'Obat yang memerlukan resep dokter'],
            ['name' => 'Vitamin & Suplemen', 'description' => 'Vitamin dan suplemen kesehatan'],
            ['name' => 'Alat Kesehatan', 'description' => 'Alat-alat kesehatan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        // Create suppliers
        $suppliers = [
            [
                'name' => 'PT Farmasi Sejahtera',
                'email' => 'info@farmasisejahtera.com',
                'phone' => '021-12345678',
                'address' => 'Jl. Industri No. 123, Jakarta',
            ],
            [
                'name' => 'CV Medika Jaya',
                'email' => 'contact@medikajaya.com',
                'phone' => '021-87654321',
                'address' => 'Jl. Raya Medika No. 456, Bandung',
            ],
            [
                'name' => 'PT Obat Nusantara',
                'email' => 'sales@obatnusantara.com',
                'phone' => '021-11223344',
                'address' => 'Jl. Nusantara No. 789, Surabaya',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['name' => $supplier['name']], $supplier);
        }

        // Create products
        $products = [
            [
                'name' => 'Paracetamol 500mg',
                'code' => 'PRC-001',
                'barcode' => '1234567890123',
                'category_id' => Category::where('name', 'Obat Bebas')->first()->id,
                'purchase_price' => 5000,
                'selling_price' => 7500,
                'stock' => 100,
                'min_stock' => 20,
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'code' => 'IBP-001',
                'barcode' => '1234567890124',
                'category_id' => Category::where('name', 'Obat Bebas')->first()->id,
                'purchase_price' => 6000,
                'selling_price' => 9000,
                'stock' => 80,
                'min_stock' => 15,
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'code' => 'VIT-001',
                'barcode' => '1234567890125',
                'category_id' => Category::where('name', 'Vitamin & Suplemen')->first()->id,
                'purchase_price' => 15000,
                'selling_price' => 25000,
                'stock' => 50,
                'min_stock' => 10,
            ],
            [
                'name' => 'Amoxicillin 500mg',
                'code' => 'AMX-001',
                'barcode' => '1234567890126',
                'category_id' => Category::where('name', 'Obat Keras')->first()->id,
                'purchase_price' => 12000,
                'selling_price' => 18000,
                'stock' => 30,
                'min_stock' => 5,
            ],
            [
                'name' => 'Masker Medis',
                'code' => 'MSK-001',
                'barcode' => '1234567890127',
                'category_id' => Category::where('name', 'Alat Kesehatan')->first()->id,
                'purchase_price' => 2000,
                'selling_price' => 3500,
                'stock' => 200,
                'min_stock' => 50,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['code' => $product['code']], $product);
        }
    }
}
