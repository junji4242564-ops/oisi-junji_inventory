<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            ['name' => '東京文具商事', 'phone' => '03-1234-5678', 'email' => 'info@tokyo-bungu.example.com', 'address' => '東京千代田区1-1-1'],
            ['name' => '大阪オフィスサプライ', 'phone' => '06-2345-6789', 'email' => 'sales@osaka-office.example.com', 'address' => '大阪府大阪市北区2-2-2'],
            ['name' => '名古屋生活用品', 'phone' => '052-345-6789', 'email' => null, 'address' => null],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
