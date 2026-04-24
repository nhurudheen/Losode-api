<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Vendor;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $vendors = Vendor::all();
        foreach ($vendors as $vendor) {
            for ($i = 0; $i < 7; $i++) {
                Product::create([
                    'vendor_id' => $vendor->id,
                    'name' => ucfirst($faker->unique()->words(2, true)),
                    'description' => $faker->sentence(12),
                    'price' => $faker->numberBetween(1000, 50000),
                    'quantity' => $faker->numberBetween(1, 100),
                ]);
            }
            $faker->unique(true);
        }
    }
}
