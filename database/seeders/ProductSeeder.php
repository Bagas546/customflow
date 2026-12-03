<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $stiker = Category::where('slug', 'stiker')->first();
        if (! $stiker) {
            return;
        }

        $product = Product::firstOrCreate(
            ['name' => 'Stiker Die-Cut Vinyl'],
            [
                'category_id' => $stiker->id,
                'description' => 'Stiker tahan air bahan vinyl laminasi doff/glossy.',
                'is_active' => true,
            ]
        );

        $product->variants()->firstOrCreate(
            ['size' => '5x5 cm', 'material' => 'Vinyl Glossy'],
            ['price' => 3000, 'stock' => 100]
        );
        $product->variants()->firstOrCreate(
            ['size' => '8x8 cm', 'material' => 'Vinyl Doff'],
            ['price' => 5000, 'stock' => 50]
        );
    }
}
