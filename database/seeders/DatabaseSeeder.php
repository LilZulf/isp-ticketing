<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'full_name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'full_name' => 'CS',
            'email' => 'cs@gmail.com',
            'password' => Hash::make('cs123'),
            'role' => 'cs',
        ]);

        User::factory()->create([
            'full_name' => 'noc',
            'email' => 'noc@gmail.com',
            'password' => Hash::make('noc123'),
            'role' => 'noc',
        ]);

        $this->call(CustomerSeeder::class);

        Package::create([
            'name' => 'Basic',
            'speed' => '10 Mbps',
            'payment_term' => 'Monthly',
            'price' => 300000,
            'status' => 'active',
        ]);
        Package::create([
            'name' => 'Standard',
            'speed' => '50 Mbps',
            'payment_term' => 'Monthly',
            'price' => 500000,
            'status' => 'active',
        ]);
        Package::create([
            'name' => 'Premium',
            'speed' => '100 Mbps',
            'payment_term' => 'Monthly',
            'price' => 800000,
            'status' => 'active',
        ]);

        $this->call([
            CustomerPackageSeeder::class,
        ]);

    }
}
