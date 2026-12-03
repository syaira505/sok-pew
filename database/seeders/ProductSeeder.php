<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // JERSEY PERSIB HOME
        // =========================

        $jersey = Category::where('name', 'Jersey')->first();

        $product = Product::create([
            'category_id' => $jersey->id,
            'sku' => 'JRS-HOME-001',
            'name' => 'Jersey Persib Home',
            'description' => 'Jersey Persib Home',
            'price' => 600000,
            'image' => null,
            'status' => true,
        ]);

        foreach (['S', 'M', 'L', 'XL'] as $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'variant' => $size,
                'stock' => 10,
            ]);
        }


        // =========================
        // JERSEY PERSIB AWAY
        // =========================

        $product = Product::create([
            'category_id' => $jersey->id,
            'sku' => 'JRS-AWAY-001',
            'name' => 'Jersey Persib Away',
            'description' => 'Jersey Persib Away',
            'price' => 600000,
            'image' => null,
            'status' => true,
        ]);

        foreach (['S', 'M', 'L', 'XL'] as $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'variant' => $size,
                'stock' => 10,
            ]);
        }


        // =========================
        // KAOS PERSIB
        // =========================

        $kaos = Category::where('name', 'Kaos')->first();

        $product = Product::create([
            'category_id' => $kaos->id,
            'sku' => 'KOS-001',
            'name' => 'Kaos Persib',
            'description' => 'Kaos Persib',
            'price' => 250000,
            'image' => null,
            'status' => true,
        ]);

        foreach (['S', 'M', 'L', 'XL'] as $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'variant' => $size,
                'stock' => 10,
            ]);
        }


        // =========================
        // TOPI PERSIB
        // =========================

        $aksesoris = Category::where('name', 'Aksesoris')->first();

        $product = Product::create([
            'category_id' => $aksesoris->id,
            'sku' => 'TOPI-001',
            'name' => 'Topi Persib',
            'description' => 'Topi Persib',
            'price' => 150000,
            'image' => null,
            'status' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'variant' => 'All Size',
            'stock' => 10,
        ]);
    }
}