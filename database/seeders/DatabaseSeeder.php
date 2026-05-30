<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Offer;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //  ADMIN
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // CUSTOMER
        $customer = User::create([
            'name' => 'User',
            'email' => 'user@test.com',
            'password' => Hash::make('123456'),
            'role' => 'customer'
        ]);

        // VENDORS
        $amazon = Vendor::create([
            'name' => 'Amazon'
        ]);

        $flipkart = Vendor::create([
            'name' => 'Flipkart'
        ]);

        //  OFFERS
        Offer::create([
            'vendor_id' => $amazon->id,
            'title' => 'Amazon Signup Offer',
            'description' => 'Get ₹500 cashback on signup',
            'reward' => 500,
            'start_date' => now(),
            'end_date' => now()->addDays(10),
            'max_applications' => 100,
            'status' => 'live'
        ]);

        Offer::create([
            'vendor_id' => $flipkart->id,
            'title' => 'Flipkart Sale Offer',
            'description' => 'Flat ₹300 cashback',
            'reward' => 300,
            'start_date' => now(),
            'end_date' => now()->addDays(5),
            'max_applications' => 50,
            'status' => 'draft' // not visible
        ]);
    }
}