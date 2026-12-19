<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        return Offer::active()
            ->with('product')
            ->get()
            ->map(fn($o) => [
                'id' => 'off-' . $o->id,
                'productId' => $o->product->slug,
                'label' => $o->label,
                'discount' => $o->discount_percent,
                'end' => $o->end_date?->format('Y-m-d'),
            ]);
    }
}
