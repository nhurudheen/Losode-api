<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class VendorAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        Vendor::insert([
           [
               'firstname' => $faker->firstName,
               'lastname' => $faker->lastName,
               'email' => 'test@losode.com',
               'phone_number' => '0'. $faker->numberBetween(7000000000, 9099999999),
               'business_name' => $faker->unique()->company,
               'business_address' => $faker->address,
               'password' => Hash::make('Password@123'),
           ],
            [
                'firstname' => $faker->firstName,
                'lastname' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'phone_number' => '0'. $faker->numberBetween(7000000000, 9099999999),
                'business_name' => $faker->unique()->company,
                'business_address' => $faker->address,
                'password' => Hash::make('Password@123'),
            ]
        ]);
    }
}
