<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'ساعة أنيقة',
            'description' => 'ساعة جميلة وعصرية',
            'price' => 50,
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500',
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'حذاء رياضي',
            'description' => 'حذاء رياضي مريح',
            'price' => 80,
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500',
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'سماعات حديثة',
            'description' => 'سماعات بجودة صوت ممتازة',
            'price' => 65,
            'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=500&q=80',
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'كاميرا تصوير',
            'description' => 'كاميرا لتصوير اللحظات الجميلة',
            'price' => 120,
            'image' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=500',
            'stock' => 10,
        ]);
    }
}