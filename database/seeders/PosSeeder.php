<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Barber;
use App\Models\Customer;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        // Data Layanan Cukur
        Service::insert([
            ['name' => 'Haircut (Potong Rambut)', 'price' => 50000, 'status' => 'active'],
            ['name' => 'Shaving / Cukur Jenggot', 'price' => 25000, 'status' => 'active'],
            ['name' => 'Hair Wash (Cuci Rambut)', 'price' => 20000, 'status' => 'active'],
            ['name' => 'Pomade & Styling', 'price' => 15000, 'status' => 'active'],
            ['name' => 'Full Package (Cukur + Cuci + Styling)', 'price' => 80000, 'status' => 'active'],
        ]);

        // Data Barber / Kapster
        Barber::insert([
            ['name' => 'Budi (Senior Barber)', 'phone' => '081234567890', 'status' => 'active'],
            ['name' => 'Andi (Stylist)', 'phone' => '081298765432', 'status' => 'active'],
            ['name' => 'Joko (Junior Barber)', 'phone' => '081345678901', 'status' => 'active'],
        ]);

        // Data Pelanggan Umum
        Customer::insert([
            ['name' => 'Umum / Guest', 'phone' => '-', 'address' => '-'],
            ['name' => 'Bapak Rian', 'phone' => '08111222333', 'address' => 'Jl. Merdeka No. 10'],
        ]);
    }
}