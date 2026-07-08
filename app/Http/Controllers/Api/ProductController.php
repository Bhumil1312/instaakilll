<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return Product::with('activeOffers')->orderBy('sort_order')->get()->map(fn($p) => [
            'id' => $p->slug,
            'catId' => $p->category->slug,
            'name' => $p->name,
            'packSizes' => $p->pack_sizes ?? [],
            'actives' => $p->actives,
            'useCases' => $p->use_cases,
            'offers' => $p->activeOffers->map(fn($o) => [
                'id' => $o->id,
                'label' => $o->label,
                'discount' => $o->discount_percent,
            ]),
        ]);
    }
}
