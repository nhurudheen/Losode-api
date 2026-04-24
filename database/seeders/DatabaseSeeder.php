<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Vendor::factory(10)->create();
        $this->call([
            VendorAccountSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
