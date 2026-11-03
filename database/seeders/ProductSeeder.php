<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /** Products shown in the "Featured" section. */
    private array $featured = [
        'wheat-flour',
        'basmati-rice',
        'cooking-oil',
        'desi-ghee',
        'sugar',
        'honey',
        'tea',
        'noodles',
        'dairy-milk',
        'kitkat',
        'laundry-detergent',
        'olive-oil',
    ];

    /** Fixed stock for testing stock-status logic. */
    private array $stockOverrides = [
        'bounty' => 0,
        'olive-oil' => 4,
    ];

    public function run(): void
    {
        foreach ($this->catalog() as $categorySlug => $rows) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                $this->command->error(
                    "Category [{$categorySlug}] not found. Run CategorySeeder first."
                );
                continue;
            }

            foreach ($rows as [
                $name,
                $slug,
                $unit,
                $price,
                $oldPrice,
                $description
            ]) {
                $product = Product::firstOrNew([
                    'slug' => $slug
                ]);

                $product->category_id = $category->id;
                $product->name = $name;
                $product->unit = $unit;
                $product->description = $description;

                // Only when product is created first time.
                if (! $product->exists) {
                    $product->price = $price;
                    $product->old_price = $oldPrice;

                    $product->stock =
                        $this->stockOverrides[$slug]
                        ?? (20 + (crc32($slug) % 81));

                    $product->sold_count =
                        crc32(strrev($slug)) % 200;

                    $product->is_featured =
                        in_array($slug, $this->featured, true);

                    $product->is_active = true;
                }

                // Optional local image
                if ($image = $this->localImage($slug)) {
                    $product->image = $image;
                }

                $product->save();
            }
        }

        $this->command->info(
            'Products in database: ' . Product::count()
        );
    }

    private function localImage(string $slug): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (file_exists(
                public_path("images/products/{$slug}.{$ext}")
            )) {
                return "images/products/{$slug}.{$ext}";
            }
        }

        return null;
    }

    private function catalog(): array
    {
        return [

            /* ============ DAAL, AATA & GRAINS (16) ============ */

            'daal-aata-grains' => [

                [
                    'Wheat Flour (Aata)',
                    'wheat-flour',
                    '10 kg',
                    1450,
                    1550,
                    'Freshly milled whole wheat flour for soft, fluffy rotis, parathas and naan.'
                ],

                [
                    'Fine Flour (Maida)',
                    'fine-flour-maida',
                    '1 kg',
                    190,
                    null,
                    'Refined fine flour, ideal for bakery items, samosa patti, cakes and more.'
                ],

                [
                    'Gram Flour (Besan)',
                    'gram-flour-besan',
                    '1 kg',
                    420,
                    460,
                    'Finely ground gram flour for pakoras, kadhi, sweets and batters.'
                ],

                [
                    'Semolina (Suji)',
                    'semolina-suji',
                    '1 kg',
                    230,
                    null,
                    'Coarse semolina for halwa, upma, desserts and baking.'
                ],

                [
                    'Rice',
                    'rice',
                    '5 kg',
                    1100,
                    null,
                    'Everyday white rice, clean and well polished for daily cooking.'
                ],

                [
                    'Basmati Rice',
                    'basmati-rice',
                    '5 kg',
                    2200,
                    2400,
                    'Long-grain aromatic basmati rice that cooks fluffy for biryani and pulao.'
                ],

                [
                    'Sella Rice',
                    'sella-rice',
                    '5 kg',
                    2350,
                    null,
                    'Parboiled sella rice with firm grains, perfect for biryani and special dishes.'
                ],

                [
                    'Broken Rice',
                    'broken-rice',
                    '5 kg',
                    850,
                    null,
                    'Budget-friendly broken rice that cooks quickly for khichdi and everyday meals.'
                ],

                [
                    'Moong Daal',
                    'moong-daal',
                    '1 kg',
                    340,
                    null,
                    'Cleaned moong daal that cooks quickly and tastes great in everyday daal dishes.'
                ],

                [
                    'Masoor Daal',
                    'masoor-daal',
                    '1 kg',
                    310,
                    null,
                    'Red masoor daal, quick cooking and a household favourite for daily meals.'
                ],

                [
                    'Chana Daal',
                    'chana-daal',
                    '1 kg',
                    280,
                    null,
                    'Premium chana daal for rich daal, kebabs and traditional recipes.'
                ],

                [
                    'Mash Daal',
                    'mash-daal',
                    '1 kg',
                    560,
                    null,
                    'Quality mash daal, a classic choice for hearty traditional dishes.'
                ],

                [
                    'Arhar Daal',
                    'arhar-daal',
                    '1 kg',
                    380,
                    null,
                    'Arhar (toor) daal for sambar and everyday home-style daal.'
                ],

                [
                    'Corn Flour',
                    'corn-flour',
                    '400 g',
                    160,
                    null,
                    'Fine corn flour for thickening soups, sauces and crispy coatings.'
                ],

                [
                    'Barley',
                    'barley',
                    '1 kg',
                    240,
                    null,
                    'Whole barley grains for soups, stews and traditional drinks.'
                ],

                [
                    'Oats',
                    'oats',
                    '500 g',
                    420,
                    460,
                    'Rolled oats for a quick, wholesome breakfast and baking.'
                ],
            ],

            /* ============ OIL, GHEE & SUGAR (8) ============ */

            'oil-ghee-sugar' => [

                [
                    'Cooking Oil',
                    'cooking-oil',
                    '5 Litre',
                    2850,
                    3000,
                    'Refined cooking oil for everyday frying and cooking.'
                ],

                [
                    'Canola Oil',
                    'canola-oil',
                    '5 Litre',
                    3200,
                    null,
                    'Light canola oil with a neutral taste for everyday cooking and frying.'
                ],

                [
                    'Sunflower Oil',
                    'sunflower-oil',
                    '5 Litre',
                    3350,
                    3500,
                    'Light sunflower oil for frying, sautéing and baking.'
                ],

                [
                    'Olive Oil',
                    'olive-oil',
                    '500 ml',
                    1950,
                    2150,
                    'Olive oil for salads, sautéing and Mediterranean-style cooking.'
                ],

                [
                    'Banaspati Ghee',
                    'banaspati-ghee',
                    '1 kg',
                    560,
                    590,
                    'Banaspati ghee for traditional cooking, frying and sweets.'
                ],

                [
                    'Desi Ghee',
                    'desi-ghee',
                    '1 kg',
                    2100,
                    2250,
                    'Rich, aromatic desi ghee for authentic taste in daily meals and sweets.'
                ],

                [
                    'Sugar (Chini)',
                    'sugar',
                    '1 kg',
                    175,
                    null,
                    'Fine white sugar (chini) for tea, desserts and everyday use.'
                ],

                [
                    'Iodized Salt',
                    'iodized-salt',
                    '800 g',
                    75,
                    null,
                    'Iodized table salt for everyday cooking and seasoning.'
                ],
            ],

            /* ============ KITCHEN & FOOD ITEMS (20) ============ */

            'kitchen-food-items' => [

                [
                    'Tomato Ketchup',
                    'tomato-ketchup',
                    '500 g',
                    320,
                    350,
                    'Tangy tomato ketchup, perfect with fries, burgers, nuggets and snacks.'
                ],

                [
                    'Chilli Garlic Sauce',
                    'chilli-garlic-sauce',
                    '300 g',
                    260,
                    null,
                    'Spicy chilli garlic sauce for rolls, noodles, fried snacks and dips.'
                ],

                [
                    'Soy Sauce',
                    'soy-sauce',
                    '300 ml',
                    180,
                    null,
                    'Classic soy sauce for Chinese-style cooking, marinades and fried rice.'
                ],

                [
                    'Vinegar',
                    'vinegar',
                    '500 ml',
                    120,
                    null,
                    'Kitchen vinegar for salads, pickling, cooking and cleaning.'
                ],

                [
                    'Mayonnaise',
                    'mayonnaise',
                    '400 ml',
                    420,
                    null,
                    'Creamy mayonnaise for sandwiches, burgers, salads and dips.'
                ],

                [
                    'Pickle (Achar)',
                    'pickle-achar',
                    '400 g',
                    350,
                    null,
                    'Traditional mixed pickle (achar) with a spicy, tangy taste.'
                ],

                [
                    'Jam',
                    'jam',
                    '440 g',
                    380,
                    null,
                    'Fruit jam for bread, paratha, toast and desserts.'
                ],

                [
                    'Honey',
                    'honey',
                    '500 g',
                    1250,
                    1400,
                    'Natural honey, great with tea, bread and everyday use.'
                ],

                [
                    'Peanut Butter',
                    'peanut-butter',
                    '340 g',
                    690,
                    750,
                    'Creamy peanut butter for toast, sandwiches and smoothies.'
                ],

                [
                    'Tea',
                    'tea',
                    '430 g',
                    1050,
                    1120,
                    'Strong, aromatic black tea for a perfect cup of chai.'
                ],

                [
                    'Green Tea',
                    'green-tea',
                    '25 bags',
                    290,
                    null,
                    'Refreshing green tea bags for a light, soothing cup.'
                ],

                [
                    'Coffee',
                    'coffee',
                    '50 g',
                    780,
                    null,
                    'Instant coffee for a quick, rich and smooth cup anytime.'
                ],

                [
                    'Milk Powder',
                    'milk-powder',
                    '900 g',
                    2250,
                    2400,
                    'Full cream milk powder for tea, desserts and daily use.'
                ],

                [
                    'Custard Powder',
                    'custard-powder',
                    '275 g',
                    210,
                    null,
                    'Creamy custard powder for trifles, desserts and fruit chaat.'
                ],

                [
                    'Baking Powder',
                    'baking-powder',
                    '50 g',
                    95,
                    null,
                    'Baking powder for light, fluffy cakes, cookies and muffins.'
                ],

                [
                    'Baking Soda',
                    'baking-soda',
                    '100 g',
                    70,
                    null,
                    'Baking soda for baking, cooking and household use.'
                ],

                [
                    'Vermicelli (Sawaiyan)',
                    'vermicelli-sawaiyan',
                    '200 g',
                    110,
                    null,
                    'Fine vermicelli (sawaiyan) for sweet dishes and festive treats.'
                ],

                [
                    'Noodles',
                    'noodles',
                    'Pack of 5',
                    300,
                    330,
                    'Quick-cooking noodles with a tasty seasoning, ready in minutes.'
                ],

                [
                    'Pasta',
                    'pasta',
                    '400 g',
                    190,
                    null,
                    'Quality pasta for creamy, baked and tomato-based dishes.'
                ],

                [
                    'Corn Flakes',
                    'corn-flakes',
                    '500 g',
                    850,
                    920,
                    'Crunchy corn flakes for a quick, ready-to-eat breakfast.'
                ],
            ],

            /* ============ CHOCOLATES (10) ============ */

            'chocolates' => [

                [
                    'Dairy Milk',
                    'dairy-milk',
                    '90 g',
                    450,
                    490,
                    'Smooth and creamy milk chocolate bar.'
                ],

                [
                    'KitKat',
                    'kitkat',
                    '4 finger',
                    190,
                    null,
                    'Crispy wafer fingers covered in smooth milk chocolate.'
                ],

                [
                    'Mars',
                    'mars',
                    '51 g',
                    220,
                    null,
                    'Soft nougat and caramel covered in milk chocolate.'
                ],

                [
                    'Snickers',
                    'snickers',
                    '50 g',
                    220,
                    null,
                    'Peanuts, caramel and nougat covered in milk chocolate.'
                ],

                [
                    'Bounty',
                    'bounty',
                    '57 g',
                    230,
                    null,
                    'Coconut filling covered in smooth milk chocolate.'
                ],

                [
                    'Twix',
                    'twix',
                    '50 g',
                    220,
                    null,
                    'Crunchy biscuit with caramel covered in milk chocolate.'
                ],

                [
                    'Galaxy',
                    'galaxy',
                    '36 g',
                    190,
                    null,
                    'Silky smooth milk chocolate with a rich, creamy taste.'
                ],

                [
                    'Milkybar',
                    'milkybar',
                    '25 g',
                    160,
                    null,
                    'Creamy white chocolate loved by kids and adults alike.'
                ],

                [
                    'Munch',
                    'munch',
                    '28 g',
                    90,
                    null,
                    'Crunchy wafer coated in chocolate, a tasty everyday snack.'
                ],

                [
                    'Perk',
                    'perk',
                    '30 g',
                    60,
                    null,
                    'Light, crispy wafer in chocolate, a budget-friendly treat.'
                ],
            ],

            /* ============ GENERAL STORE / HOUSEHOLD (17) ============ */

            'general-store-household' => [

                [
                    'Laundry Detergent',
                    'laundry-detergent',
                    '1 kg',
                    520,
                    560,
                    'Powerful laundry detergent for clean, fresh-smelling clothes.'
                ],

                [
                    'Washing Soap',
                    'washing-soap',
                    '200 g bar',
                    110,
                    null,
                    'Washing soap bar for removing tough stains from clothes.'
                ],

                [
                    'Dishwashing Liquid',
                    'dishwashing-liquid',
                    '500 ml',
                    330,
                    null,
                    'Dishwashing liquid that cuts grease and leaves utensils sparkling.'
                ],

                [
                    'Dishwashing Bar',
                    'dishwashing-bar',
                    '250 g',
                    120,
                    null,
                    'Dishwashing bar for tough grease and everyday utensil cleaning.'
                ],

                [
                    'Floor Cleaner',
                    'floor-cleaner',
                    '1 Litre',
                    460,
                    null,
                    'Floor cleaner for a spotless, fresh-smelling shine.'
                ],

                [
                    'Toilet Cleaner',
                    'toilet-cleaner',
                    '500 ml',
                    280,
                    null,
                    'Toilet cleaner that removes stains and leaves a fresh fragrance.'
                ],

                [
                    'Glass Cleaner',
                    'glass-cleaner',
                    '500 ml',
                    320,
                    null,
                    'Glass cleaner for streak-free windows, mirrors and glass surfaces.'
                ],

                [
                    'Bleach',
                    'bleach',
                    '1 Litre',
                    190,
                    null,
                    'Household bleach for whitening and disinfecting.'
                ],

                [
                    'Hand Wash',
                    'hand-wash',
                    '250 ml',
                    300,
                    null,
                    'Gentle hand wash with a fresh fragrance for daily use.'
                ],

                [
                    'Bath Soap',
                    'bath-soap',
                    '130 g',
                    190,
                    null,
                    'Fragrant bath soap for a fresh, clean feeling.'
                ],

                [
                    'Shampoo',
                    'shampoo',
                    '200 ml',
                    480,
                    540,
                    'Shampoo for clean, soft and manageable hair.'
                ],

                [
                    'Toothpaste',
                    'toothpaste',
                    '140 g',
                    290,
                    320,
                    'Toothpaste for fresh breath and everyday cavity protection.'
                ],

                [
                    'Toothbrush',
                    'toothbrush',
                    '1 piece',
                    150,
                    null,
                    'Comfortable toothbrush with soft bristles for daily brushing.'
                ],

                [
                    'Hair Oil',
                    'hair-oil',
                    '200 ml',
                    390,
                    null,
                    'Nourishing hair oil for smooth, shiny hair.'
                ],

                [
                    'Tissue Box',
                    'tissue-box',
                    '150 pulls',
                    260,
                    null,
                    'Soft facial tissues in a convenient box.'
                ],

                [
                    'Toilet Tissue',
                    'toilet-tissue',
                    'Pack of 4 rolls',
                    380,
                    null,
                    'Soft, absorbent toilet tissue rolls.'
                ],

                [
                    'Mosquito Repellent',
                    'mosquito-repellent',
                    'Spray 300 ml',
                    560,
                    null,
                    'Mosquito repellent spray for protection at home.'
                ],
            ],
        ];
    }
}