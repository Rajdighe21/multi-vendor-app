<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            ['name' => 'TechZone Electronics', 'email' => 'vendor1@example.com', 'phone' => '9876543210', 'address' => 'Mumbai, MH'],
            ['name' => 'Fashion Hub',           'email' => 'vendor2@example.com', 'phone' => '9876543211', 'address' => 'Delhi, DL'],
            ['name' => 'Home Essentials',       'email' => 'vendor3@example.com', 'phone' => '9876543212', 'address' => 'Pune, MH'],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}
