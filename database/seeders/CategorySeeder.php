<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Daal, Aata & Grains',
                'slug' => 'daal-aata-grains',
                'icon' => '🌾',
                'description' => 'Fresh aata, rice, daals and everyday grains for your kitchen.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Oil, Ghee & Sugar',
                'slug' => 'oil-ghee-sugar',
                'icon' => '🛢️',
                'description' => 'Cooking oils, ghee, sugar and salt, the basics of every Pakistani kitchen.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kitchen & Food Items',
                'slug' => 'kitchen-food-items',
                'icon' => '🥫',
                'description' => 'Sauces, spreads, tea, coffee, baking needs and ready-to-cook food items.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Chocolates',
                'slug' => 'chocolates',
                'icon' => '🍫',
                'description' => 'Your favourite chocolate bars and treats at one place.',
                'sort_order' => 4,
            ],
            [
                'name' => 'General Store / Household',
                'slug' => 'general-store-household',
                'icon' => '🧴',
                'description' => 'Cleaning, laundry, personal care and daily household essentials.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $data) {
            $category = Category::firstOrNew([
                'slug' => $data['slug']
            ]);

            $category->name = $data['name'];
            $category->icon = $data['icon'];
            $category->description = $data['description'];
            $category->sort_order = $data['sort_order'];

            if (! $category->exists) {
                $category->is_active = true;
            }

            if ($image = $this->localImage($data['slug'])) {
                $category->image = $image;
            }

            $category->save();
        }

        $this->command->info(
            'Categories in database: ' . Category::count()
        );
    }

    private function localImage(string $slug): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (file_exists(
                public_path("images/categories/{$slug}.{$ext}")
            )) {
                return "images/categories/{$slug}.{$ext}";
            }
        }

        return null;
    }
}