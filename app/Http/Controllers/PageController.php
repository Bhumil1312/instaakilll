<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\Seo;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['active' => 'home']);
    }

    public function about()
    {
        return view('about', ['active' => 'about']);
    }

    public function products()
    {
        $categories = Category::with('products.activeOffers')->orderBy('sort_order')->get();
        $featured = collect(config('showcase.products'))->map(fn ($item) => [
            'name' => $item['page_name'],
            'path' => route('featured.show', $item['slug'], false),
        ])->values();
        $catalogue = $categories->flatMap->products->map(fn ($product) => [
            'name' => $product->name,
            'path' => route('catalogue.product', [$product->id, $product->slug], false),
        ]);

        return view('products', [
            'active' => 'products',
            'categories' => $categories,
            'pageType' => 'CollectionPage',
            'mainEntity' => Seo::itemList($featured->concat($catalogue)->all()),
            'crumbs' => [
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Products', 'path' => '/products'],
            ],
        ]);
    }

    public function contact()
    {
        return view('contact', ['active' => 'contact']);
    }

    public function insights()
    {
        return view('insights', ['active' => 'insights']);
    }

    public function admin()
    {
        return view('admin');
    }
}
