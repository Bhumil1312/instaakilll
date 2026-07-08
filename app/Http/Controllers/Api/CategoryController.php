<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::with(['products' => fn($q) => $q->orderBy('sort_order'), 'products.activeOffers'])
            ->orderBy('sort_order')
            ->get()
            ->map(fn($cat) => [
                'id' => $cat->slug,
                'name' => $cat->name,
                'short' => $cat->short,
                'products' => $cat->products->map(fn($p) => [
                    'id' => $p->slug,
                    'catId' => $cat->slug,
                    'name' => $p->name,
                    'packSizes' => $p->pack_sizes ?? [],
                    'actives' => $p->actives,
                    'useCases' => $p->use_cases,
                ]),
            ]);
    }
}
