<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sneakerData = [
            'Nike' => [
                [
                    'name' => 'Air Max Plus Sunset',
                    'description' => 'The striking sunset gradient mesh upper brings defiant attitude to the streets, paired alongside revolutionary Tuned Air chambers delivering premium cushioning.',
                    'price' => 185.00,
                    'sku' => 'DX0755-600',
                    'is_featured' => true,
                    'primary_image' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?q=80&w=600&auto=format&fit=crop',
                    'secondary_image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=600&auto=format&fit=crop'
                ],
                [
                    'name' => 'Air Force 1 Triple White',
                    'description' => 'The radiance lives on in the basketball original. Combining hardwood comfort with off-court flair, pristine premium white-on-white synthetic leather structures dominate design execution.',
                    'price' => 115.00,
                    'sku' => 'CW2288-111',
                    'is_featured' => false,
                    'primary_image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=600&auto=format&fit=crop',
                    'secondary_image' => null
                ]
            ],
            'Adidas' => [
                [
                    'name' => 'Samba OG Black Gum',
                    'description' => 'Born on the pitch, the Samba is a timeless icon of street style. Featuring a low-profile premium suede toe bumper overlay sitting clean atop an organic gum traction bottom matrix.',
                    'price' => 100.00,
                    'sku' => 'B75807',
                    'is_featured' => true,
                    'primary_image' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?q=80&w=600&auto=format&fit=crop',
                    'secondary_image' => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?q=80&w=600&auto=format&fit=crop'
                ]
            ],
            'New Balance' => [
                [
                    'name' => '990v6 Grey Essentials',
                    'description' => 'The designers of the original 990 were tasked with creating the single best running shoe on the market. Made with premium pigskin overlays and dynamic FuelCell midsole mechanics.',
                    'price' => 199.99,
                    'sku' => 'M990GL6',
                    'is_featured' => true,
                    'primary_image' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=600&auto=format&fit=crop',
                    'secondary_image' => null
                ]
            ],
            'Puma' => [
                [
                    'name' => 'Palermo Leather Classic',
                    'description' => 'Straight from the archive vault, this quintessential terrace legend returns, detailed with signature gold foil branding accents alongside signature retro upper stitching layers.',
                    'price' => 90.00,
                    'sku' => '396464-01',
                    'is_featured' => false,
                    'primary_image' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?q=80&w=600&auto=format&fit=crop',
                    'secondary_image' => null
                ]
            ]
        ];

        foreach ($sneakerData as $brandName => $products) {
            $brand = Brand::create([
                'name' => $brandName,
                'slug' => Str::slug($brandName),
                'logo' => null
            ]);

            foreach ($products as $pData) {
                $product = Product::create([
                    'brand_id' => $brand->id,
                    'name' => $pData['name'],
                    'slug' => Str::slug($brandName . '-' . $pData['name']),
                    'description' => $pData['description'],
                    'price' => $pData['price'],
                    'sku' => $pData['sku'],
                    'is_featured' => $pData['is_featured'],
                    'primary_image' => $pData['primary_image'],
                    'secondary_image' => $pData['secondary_image']
                ]);

                // Loop size options to mock accurate product stock layers
                foreach (['7', '8', '9', '10', '11', '12', '13'] as $size) {
                    ProductStock::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'quantity' => rand(2, 12)
                    ]);
                }
            }
        }
    }
}