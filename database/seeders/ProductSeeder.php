<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cockroach control pesticides', 'slug' => 'cockroach-control', 'short' => 'Targeted gel and spray formulations for cockroach infestation.', 'sort_order' => 1],
            ['name' => 'Mosquito control pesticides', 'slug' => 'mosquito-control', 'short' => 'Indoor and outdoor solutions for adult and larval stages.', 'sort_order' => 2],
            ['name' => 'Termite control pesticides', 'slug' => 'termite-control', 'short' => 'Soil and wood treatments for long-lasting termite defence.', 'sort_order' => 3],
            ['name' => 'Household insect control', 'slug' => 'household-insect', 'short' => 'Ready-to-use sprays for common crawling and flying insects.', 'sort_order' => 4],
            ['name' => 'Public health vector control', 'slug' => 'public-health', 'short' => 'Formulations aligned to municipal and institutional programs.', 'sort_order' => 5],
        ];

        $products = [
            ['slug' => 'cr-gel-40', 'name' => 'Instaakilll CR Gel', 'pack_sizes' => ['15 g'], 'actives' => 'Advanced bait matrix with modern molecules', 'use_cases' => 'Kitchens, restaurants, hospitality, residential', 'category_idx' => 0, 'sort_order' => 1],
            ['slug' => 'cr-spray-40', 'name' => 'Instaakilll CR 40', 'pack_sizes' => ['40 ml', '100 ml'], 'actives' => 'Contact knock-down plus long residual', 'use_cases' => 'Cracks, crevices, drains and damp areas', 'category_idx' => 0, 'sort_order' => 2],
            ['slug' => 'cr-insta', 'name' => 'Instaakilll Cockroach Spray', 'pack_sizes' => ['250 ml', '500 ml'], 'actives' => 'Fast knock-down household spray', 'use_cases' => 'Apartments, homes and small shops', 'category_idx' => 0, 'sort_order' => 3],
            ['slug' => 'ms-liquid-40', 'name' => 'Instaakilll MS 40 EC', 'pack_sizes' => ['40 ml', '500 ml', '1 L'], 'actives' => 'Synthetic pyrethroid blend', 'use_cases' => 'Fogging, ULV and residual spray', 'category_idx' => 1, 'sort_order' => 1],
            ['slug' => 'ms-larvicide', 'name' => 'Instaakilll Larvex', 'pack_sizes' => ['100 ml', '250 ml'], 'actives' => 'Larvicidal formulation', 'use_cases' => 'Stagnant water bodies, drains, breeding hotspots', 'category_idx' => 1, 'sort_order' => 2],
            ['slug' => 'ms-insta', 'name' => 'Instaakilll Mosquito Spray', 'pack_sizes' => ['250 ml'], 'actives' => 'Ready-to-use flying insect spray', 'use_cases' => 'Bedrooms, balconies and verandas', 'category_idx' => 1, 'sort_order' => 3],
            ['slug' => 'tm-soil', 'name' => 'Instaakilll TermiGuard', 'pack_sizes' => ['1 L'], 'actives' => 'Non-repellent chemistry', 'use_cases' => 'Pre- and post-construction soil treatment', 'category_idx' => 2, 'sort_order' => 1],
            ['slug' => 'tm-wood', 'name' => 'Instaakilll WoodGuard', 'pack_sizes' => ['500 ml', '1 L'], 'actives' => 'Wood preservative for doors, frames and furniture', 'use_cases' => 'Wooden fixtures in homes and offices', 'category_idx' => 2, 'sort_order' => 2],
            ['slug' => 'hh-all', 'name' => 'Instaakilll All-in-One', 'pack_sizes' => ['250 ml', '500 ml'], 'actives' => 'Fast knock-down multi-insect formulation', 'use_cases' => 'Cockroaches, ants and other crawling insects', 'category_idx' => 3, 'sort_order' => 1],
            ['slug' => 'hh-flying', 'name' => 'Instaakilll Flying Insect', 'pack_sizes' => ['250 ml'], 'actives' => 'Aerosol for flies and mosquitoes', 'use_cases' => 'Living rooms, shops and reception areas', 'category_idx' => 3, 'sort_order' => 2],
            ['slug' => 'ph-space', 'name' => 'Instaakilll VectorPro', 'pack_sizes' => ['1 L'], 'actives' => 'Space spray concentrate', 'use_cases' => 'Corporations, municipalities, hospitals and campuses', 'category_idx' => 4, 'sort_order' => 1],
            ['slug' => 'ph-larv', 'name' => 'Instaakilll PH Larvicide', 'pack_sizes' => ['500 ml', '1 L'], 'actives' => 'Larvicide for breeding sites', 'use_cases' => 'Drains, tanks, construction sites', 'category_idx' => 4, 'sort_order' => 2],
        ];

        foreach ($categories as $i => $catData) {
            $category = Category::create($catData);

            $catProducts = array_filter($products, fn($p) => $p['category_idx'] === $i);
            foreach ($catProducts as $prodData) {
                unset($prodData['category_idx']);
                $prodData['category_id'] = $category->id;
                Product::create($prodData);
            }
        }

        $monsoonProduct = Product::where('slug', 'ms-liquid-40')->first();
        if ($monsoonProduct) {
            Offer::create([
                'product_id' => $monsoonProduct->id,
                'label' => 'Monsoon Special',
                'discount_percent' => 15,
                'start_date' => '2025-06-01',
                'end_date' => '2026-08-31',
            ]);
        }
    }
}
