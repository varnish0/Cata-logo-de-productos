<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'The Noir Coat',
                'description' => 'A timeless piece crafted from the finest wool. Perfect for layering in cold weather while maintaining an elegant silhouette.',
                'price' => 450.00,
                'image_url' => 'images/products/old_money_coat.jpg',
            ],
            [
                'name' => 'Midnight Elegance Dress',
                'description' => 'A beautifully tailored minimalist black dress. An essential for sophisticated evening gatherings.',
                'price' => 280.00,
                'image_url' => 'images/products/minimalist_black_dress.jpg',
            ],
            [
                'name' => 'Crisp Linen Shirt',
                'description' => 'A staple white linen shirt for a relaxed yet refined look. Breathable and flawlessly cut.',
                'price' => 120.00,
                'image_url' => 'images/products/white_linen_shirt.jpg',
            ],
            [
                'name' => 'Signature Tailored Trousers',
                'description' => 'Black tailored trousers with a perfect drape. Versatile for both formal and smart-casual occasions.',
                'price' => 195.00,
                'image_url' => 'images/products/black_tailored_trousers.jpg',
            ],
            [
                'name' => 'Pure Cashmere Sweater',
                'description' => 'Luxuriously soft white cashmere sweater. Unmatched comfort and understated luxury.',
                'price' => 320.00,
                'image_url' => 'images/products/white_cashmere_sweater.jpg',
            ],
            [
                'name' => 'Classic Wool Blazer',
                'description' => 'A structured black wool blazer. The ultimate symbol of old money sophistication.',
                'price' => 410.00,
                'image_url' => 'images/products/black_wool_blazer.jpg',
            ],
            [
                'name' => 'Pearl Silk Blouse',
                'description' => 'A delicately draped white silk blouse. Adds a touch of grace to any ensemble.',
                'price' => 215.00,
                'image_url' => 'images/products/white_silk_blouse.jpg',
            ],
            [
                'name' => 'Essential Turtleneck',
                'description' => 'A sleek black turtleneck sweater. Ideal for layering and achieving a refined, intellectual aesthetic.',
                'price' => 140.00,
                'image_url' => 'images/products/black_turtleneck.jpg',
            ],
            [
                'name' => 'Heritage Trench Coat',
                'description' => 'A minimalist reinterpretation of the classic trench coat in deep black.',
                'price' => 520.00,
                'image_url' => 'images/products/minimalist_trench_coat.jpg',
            ],
            [
                'name' => 'Ivory Pleated Skirt',
                'description' => 'A beautifully structured white pleated skirt. Moves with effortless grace.',
                'price' => 175.00,
                'image_url' => 'images/products/white_pleated_skirt.jpg',
            ],
            [
                'name' => 'Handcrafted Loafers',
                'description' => 'Classic black leather loafers with impeccable stitching. The foundation of any timeless wardrobe.',
                'price' => 290.00,
                'image_url' => 'images/products/black_leather_loafers.jpg',
            ],
            [
                'name' => 'Monochrome Cashmere Scarf',
                'description' => 'An elegant scarf to complete your winter look. Soft, warm, and sophisticated.',
                'price' => 95.00,
                'image_url' => 'images/products/monochrome_scarf.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
