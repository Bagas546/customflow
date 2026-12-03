<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            ['region' => 'Jawa Timur', 'cost' => 10000],
            ['region' => 'Jawa Tengah & DIY', 'cost' => 15000],
            ['region' => 'Jawa Barat & Jabodetabek', 'cost' => 18000],
            ['region' => 'Luar Jawa', 'cost' => 30000],
        ];

        foreach ($rates as $rate) {
            ShippingRate::firstOrCreate(['region' => $rate['region']], ['cost' => $rate['cost']]);
        }
    }
}
