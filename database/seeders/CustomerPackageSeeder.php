<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua customer dan package yang sudah ada
        $customers = DB::table('customers')->pluck('id');
        $packages = DB::table('packages')->pluck('id');

        // Cek dulu, kalau salah satu kosong, jangan lanjut biar gak error
        if ($customers->isEmpty() || $packages->isEmpty()) {
            $this->command->warn('Tidak ada data di tabel customers atau packages. Seeder customer_packages dilewati.');
            return;
        }

        // Kombinasikan beberapa pasangan customer-package secara acak
        $data = [];
        foreach ($customers as $customerId) {
            $randomPackageId = $packages->random();
            $data[] = [
                'id' => Str::uuid(),
                'customer_id' => $customerId,
                'package_id' => $randomPackageId,
                'address' => fake()->address(),
                'location_code' => strtoupper(fake()->bothify('LOC-###')),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('customer_packages')->insert($data);

        $this->command->info('CustomerPackageSeeder berhasil dijalankan.');
    }
}
