<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Seo;

class CatalogueController extends Controller
{
    public function featured(string $slug)
    {
        $id = collect(config('showcase.products'))->search(fn ($item) => $item['slug'] === $slug);
        abort_if($id === false, 404);

        $featured = config("showcase.products.$id");
        $item = [
            'name' => $featured['page_name'],
            'description' => $featured['description'],
            'detail' => $featured['detail'],
            'format' => $featured['format'],
            'feature' => $featured['feature'],
            'comparison' => $featured['comparison'],
            'sizes' => $featured['sizes'] ?? [],
            'pests' => $featured['pests'] ?? ['Cockroaches'],
            'category' => $id === 'spray' ? 'Household pest repellents' : 'Cockroach control products',
            'path' => route('featured.show', $slug, false),
            'image' => "assets/posters/$id.jpeg",
            'reel' => $featured['reel'] ?? null,
            'quote' => $id,
        ];

        $related = collect(config('showcase.products'))->except($id)
            ->filter(fn ($product) => ($id === 'spray') === isset($product['pests']))
            ->take(3)->all();
        if (!$related) {
            $related = collect(config('showcase.products'))->except($id)->take(3)->all();
        }

        return view('product-detail', [
            'active' => 'products',
            'item' => $item,
            'mainEntity' => Seo::product($item),
            'related' => $related,
            'catalogueProducts' => Product::with('activeOffers')->orderBy('sort_order')->get(),
            'crumbs' => [
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Products', 'path' => '/products'],
                ['name' => $item['name'], 'path' => $item['path']],
            ],
        ]);
    }

    public function product(Product $product, ?string $slug = null)
    {
        $path = route('catalogue.product', [$product->id, $product->slug], false);
        if (($slug ?? '') !== $product->slug) {
            return redirect($path, 301);
        }

        $product->load(['category', 'activeOffers']);
        $item = [
            'name' => $product->name,
            'description' => $product->actives ?: $product->category->short ?: $product->category->name,
            'detail' => $product->use_cases,
            'sizes' => $product->pack_sizes ?? [],
            'category' => $product->category->name,
            'path' => $path,
            'quote' => 'catalogue-'.$product->id,
            'offers' => $product->activeOffers,
        ];

        return view('product-detail', [
            'active' => 'products',
            'item' => $item,
            'mainEntity' => Seo::product($item),
            'catalogueProducts' => Product::with('activeOffers')->orderBy('sort_order')->get(),
            'relatedCatalogue' => $product->category->products()->with('activeOffers')->whereKeyNot($product->id)->get(),
            'crumbs' => [
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Products', 'path' => '/products'],
                ['name' => $product->category->name, 'path' => route('catalogue.category', [$product->category_id, $product->category->slug], false)],
                ['name' => $product->name, 'path' => $path],
            ],
        ]);
    }

    public function category(Category $category, ?string $slug = null)
    {
        $path = route('catalogue.category', [$category->id, $category->slug], false);
        if (($slug ?? '') !== $category->slug) {
            return redirect($path, 301);
        }

        $category->load('products.activeOffers');
        abort_if($category->products->isEmpty(), 404);

        $featured = collect(config('showcase.products'))->filter(fn ($item) => match ($category->slug) {
            'cockroach-control' => !isset($item['pests']),
            'mosquito-control' => in_array('Mosquitoes', $item['pests'] ?? []),
            'termite-control' => in_array('Termites', $item['pests'] ?? []),
            'household-insect' => true,
            default => false,
        })->all();

        $items = collect($featured)->map(fn ($item) => [
            'name' => $item['page_name'],
            'path' => route('featured.show', $item['slug'], false),
        ])->values()->concat($category->products->map(fn ($product) => [
            'name' => $product->name,
            'path' => route('catalogue.product', [$product->id, $product->slug], false),
        ]));

        return view('category-detail', [
            'active' => 'products',
            'category' => $category,
            'featured' => $featured,
            'catalogueProducts' => Product::with('activeOffers')->orderBy('sort_order')->get(),
            'pageType' => 'CollectionPage',
            'mainEntity' => Seo::itemList($items->all()),
            'crumbs' => [
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Products', 'path' => '/products'],
                ['name' => $category->name, 'path' => $path],
            ],
        ]);
    }

    public function wholesale()
    {
        return $this->trade('wholesale');
    }

    public function retailers()
    {
        return $this->trade('retailers');
    }

    private function trade(string $type)
    {
        return view('trade-detail', [
            'active' => 'trade',
            'type' => $type,
            'catalogueProducts' => Product::with('activeOffers')->orderBy('sort_order')->get(),
            'crumbs' => [
                ['name' => 'Home', 'path' => '/'],
                ['name' => $type === 'wholesale' ? 'Wholesale & distribution' : 'Retail supply', 'path' => '/'.$type],
            ],
        ]);
    }
}
