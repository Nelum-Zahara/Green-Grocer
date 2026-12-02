<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DeliverySlot;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class GreenGrocerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Delivery Slots
        $slots = [
            [
                'name' => 'Early Morning (07:00 AM - 10:00 AM)',
                'start_time' => '07:00:00',
                'end_time' => '10:00:00',
                'max_orders' => 30,
            ],
            [
                'name' => 'Midday Refresh (12:00 PM - 03:00 PM)',
                'start_time' => '12:00:00',
                'end_time' => '15:00:00',
                'max_orders' => 25,
            ],
            [
                'name' => 'Evening Prime (05:00 PM - 08:00 PM)',
                'start_time' => '17:00:00',
                'end_time' => '20:00:00',
                'max_orders' => 40,
            ],
        ];

        foreach ($slots as $slot) {
            DeliverySlot::firstOrCreate(['name' => $slot['name']], $slot);
        }

        // 2. Categories
        $categories = [
            [
                'name' => 'Organic Fruits',
                'slug' => 'organic-fruits',
                'icon' => '🍎',
                'description' => 'Tree-ripened, pesticide-free seasonal fruits harvested from certified biodynamic orchards.',
                'image_url' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Fresh Vegetables',
                'slug' => 'fresh-vegetables',
                'icon' => '🥕',
                'description' => 'Crisp, nutrient-dense organic greens, roots, and farm-fresh daily cooking essentials.',
                'image_url' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Daily Dairy & Eggs',
                'slug' => 'daily-dairy-eggs',
                'icon' => '🥛',
                'description' => 'Fresh farm milk, pasture-raised eggs, artisanal butter, and Greek yogurt.',
                'image_url' => 'https://images.unsplash.com/photo-1528750997573-59b89d56f4f7?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Pantry & Staples',
                'slug' => 'pantry-staples',
                'icon' => '🌾',
                'description' => 'Unrefined grains, raw pulses, cold-pressed virgin oils, and natural pink Himalayan salts.',
                'image_url' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Bakery & Breakfast',
                'slug' => 'bakery-breakfast',
                'icon' => '🍞',
                'description' => 'Naturally fermented sourdough loaves, organic rolled oats, and pure mountain honey.',
                'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Products
        $products = [
            // Fruits
            [
                'category_id' => $categoryModels['organic-fruits']->id,
                'name' => 'Crisp Gala Apples',
                'slug' => 'crisp-gala-apples',
                'short_description' => 'Naturally sweet, juicy, and 100% pesticide-free.',
                'description' => 'Harvested at peak crispness from high-altitude organic orchards. Ideal for healthy snacking, fresh salads, and juicing.',
                'price' => 3.99,
                'sale_price' => 3.49,
                'unit_type' => 'kg',
                'step_quantity' => 0.50,
                'min_quantity' => 0.50,
                'stock_quantity' => 120,
                'is_organic' => true,
                'organic_certification' => 'USDA Certified Organic',
                'farm_origin' => 'Cedar Valley Organic Orchards',
                'harvest_date' => Carbon::now()->subDays(2),
                'image_url' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['organic-fruits']->id,
                'name' => 'Sweet Cavendish Bananas',
                'slug' => 'sweet-cavendish-bananas',
                'short_description' => 'Rich in potassium, smooth texture and rich flavor.',
                'description' => 'Sun-ripened organic bananas grown without synthetic ripening agents or preservatives.',
                'price' => 1.89,
                'sale_price' => null,
                'unit_type' => 'bunch',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 85,
                'is_organic' => true,
                'organic_certification' => 'Rainforest Alliance & Organic',
                'farm_origin' => 'Tropical Palms Bio-Cooperative',
                'harvest_date' => Carbon::now()->subDays(3),
                'image_url' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['organic-fruits']->id,
                'name' => 'Wild Forest Blueberries',
                'slug' => 'wild-forest-blueberries',
                'short_description' => 'Antioxidant powerhouse, tart-sweet freshly picked berries.',
                'description' => 'Organically harvested wild berries packaged in biodegradable punnets.',
                'price' => 4.99,
                'sale_price' => 4.29,
                'unit_type' => 'pack',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 40,
                'is_organic' => true,
                'organic_certification' => 'EU Bio Standard',
                'farm_origin' => 'Pine Ridge Berry Farm',
                'harvest_date' => Carbon::now()->subDays(1),
                'image_url' => 'https://images.unsplash.com/photo-1498557850523-fd3d118b962e?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],

            // Vegetables
            [
                'category_id' => $categoryModels['fresh-vegetables']->id,
                'name' => 'Farm-Fresh Spinach (Palak)',
                'slug' => 'farm-fresh-spinach',
                'short_description' => 'Crisp tender leaves packed with iron and vitamins.',
                'description' => 'Hand-harvested at dawn, rinsed in natural spring water, and ready to cook for soups, curries, and smoothies.',
                'price' => 1.49,
                'sale_price' => 1.19,
                'unit_type' => 'bunch',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 60,
                'is_organic' => true,
                'organic_certification' => 'Certified Chemical-Free',
                'farm_origin' => 'Green Fields Agro Farm',
                'harvest_date' => Carbon::now()->subHours(10),
                'image_url' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['fresh-vegetables']->id,
                'name' => 'Heritage Heirloom Tomatoes',
                'slug' => 'heritage-heirloom-tomatoes',
                'short_description' => 'Rich, vine-ripened flavor with vibrant coloration.',
                'description' => 'Open-pollinated heritage seeds grown in compost-rich living soil without synthetic pesticides.',
                'price' => 2.99,
                'sale_price' => 2.69,
                'unit_type' => 'kg',
                'step_quantity' => 0.50,
                'min_quantity' => 0.50,
                'stock_quantity' => 95,
                'is_organic' => true,
                'organic_certification' => 'USDA Certified Organic',
                'farm_origin' => 'Sunrise Organic Valley',
                'harvest_date' => Carbon::now()->subDays(1),
                'image_url' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['fresh-vegetables']->id,
                'name' => 'Crunchy Dutch Carrots',
                'slug' => 'crunchy-dutch-carrots',
                'short_description' => 'Sweet, vibrant orange root carrots with fresh leafy tops.',
                'description' => 'Slow-grown for concentrated sweetness and crunchy texture. Perfect for roasting, raw snacks, or salads.',
                'price' => 2.29,
                'sale_price' => null,
                'unit_type' => 'kg',
                'step_quantity' => 0.50,
                'min_quantity' => 0.50,
                'stock_quantity' => 70,
                'is_organic' => true,
                'organic_certification' => 'Bio-Cert Global',
                'farm_origin' => 'Meadow Springs Farm',
                'harvest_date' => Carbon::now()->subDays(2),
                'image_url' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=600&q=80',
                'is_featured' => false,
            ],

            // Daily Dairy & Eggs
            [
                'category_id' => $categoryModels['daily-dairy-eggs']->id,
                'name' => 'Fresh Organic A2 Whole Milk',
                'slug' => 'fresh-organic-a2-whole-milk',
                'short_description' => 'Pasteurized, un-homogenized pure farm milk in glass bottle.',
                'description' => 'Sourced exclusively from grass-fed cows roaming open organic pastures. Creamy, nutrient-rich, and easily digestible.',
                'price' => 3.20,
                'sale_price' => 2.95,
                'unit_type' => 'litre',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 50,
                'is_organic' => true,
                'organic_certification' => '100% Grass-Fed Certified',
                'farm_origin' => 'Willow Brook Dairy Cooperative',
                'harvest_date' => Carbon::now()->subHours(12),
                'image_url' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['daily-dairy-eggs']->id,
                'name' => 'Pasture-Raised Free-Range Eggs',
                'slug' => 'pasture-raised-free-range-eggs',
                'short_description' => 'Rich golden yolks from hens free to forage in sunlight.',
                'description' => 'Grade-A large brown eggs laid by hens fed non-GMO organic feeds and pasture bugs.',
                'price' => 4.50,
                'sale_price' => null,
                'unit_type' => 'pack',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 45,
                'is_organic' => true,
                'organic_certification' => 'Certified Humane & Organic',
                'farm_origin' => 'Highland Pasture Poultry',
                'harvest_date' => Carbon::now()->subDays(1),
                'image_url' => 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],

            // Pantry Staples
            [
                'category_id' => $categoryModels['pantry-staples']->id,
                'name' => 'Cold-Pressed Extra Virgin Olive Oil',
                'slug' => 'cold-pressed-extra-virgin-olive-oil',
                'short_description' => 'First cold press, single estate olives, unfiltered.',
                'description' => 'Extracted without heat or chemicals to maintain polyphenol content, rich peppery aroma, and buttery finish.',
                'price' => 12.50,
                'sale_price' => 10.99,
                'unit_type' => 'litre',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 35,
                'is_organic' => true,
                'organic_certification' => 'Organic Farming EU',
                'farm_origin' => 'Olive Grove Estate',
                'harvest_date' => Carbon::now()->subDays(20),
                'image_url' => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['pantry-staples']->id,
                'name' => 'Royal Himalayan Basmati Rice',
                'slug' => 'royal-himalayan-basmati-rice',
                'short_description' => 'Aged long-grain aromatic rice, non-GMO.',
                'description' => 'Cultivated in pure glacier-fed valleys, aged for two years for unmatched aroma and fluffy, non-sticky grains.',
                'price' => 6.80,
                'sale_price' => null,
                'unit_type' => 'kg',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 60,
                'is_organic' => true,
                'organic_certification' => 'India Organic Standard',
                'farm_origin' => 'Foothill Farmer Collective',
                'harvest_date' => Carbon::now()->subDays(45),
                'image_url' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80',
                'is_featured' => false,
            ],

            // Bakery & Breakfast
            [
                'category_id' => $categoryModels['bakery-breakfast']->id,
                'name' => 'Artisan Country Sourdough Loaf',
                'slug' => 'artisan-country-sourdough-loaf',
                'short_description' => '36-hour slow fermentation with whole stone-ground flour.',
                'description' => 'Baked fresh daily in stone deck ovens. Crisp blistered crust with a soft, open, naturally tangy crumb.',
                'price' => 4.25,
                'sale_price' => null,
                'unit_type' => 'piece',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 25,
                'is_organic' => true,
                'organic_certification' => '100% Organic Flour Certified',
                'farm_origin' => 'The Rustic Hearth Bakery',
                'harvest_date' => Carbon::now()->subHours(6),
                'image_url' => 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
            [
                'category_id' => $categoryModels['bakery-breakfast']->id,
                'name' => 'Raw Wildflower Honey (Pure & Unfiltered)',
                'slug' => 'raw-wildflower-honey',
                'short_description' => 'Pure unpasteurized honey rich in natural pollens & enzymes.',
                'description' => 'Harvested by ethical beekeepers preserving native bee ecosystems. Never micro-filtered or heat-treated.',
                'price' => 8.90,
                'sale_price' => 7.99,
                'unit_type' => 'piece',
                'step_quantity' => 1.00,
                'min_quantity' => 1.00,
                'stock_quantity' => 30,
                'is_organic' => true,
                'organic_certification' => 'Pure Apiary Certified',
                'farm_origin' => 'Wild Bloom Apiaries',
                'harvest_date' => Carbon::now()->subDays(15),
                'image_url' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
            ],
        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(['slug' => $prod['slug']], $prod);
        }
    }
}

