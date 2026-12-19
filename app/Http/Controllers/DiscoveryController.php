<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Seo;

class DiscoveryController extends Controller
{
    public function sitemap()
    {
        $urls = collect(['home', 'about', 'products', 'contact', 'insights', 'wholesale', 'retailers'])
            ->map(fn ($name) => ['loc' => Seo::route($name)]);

        foreach (config('showcase.products') as $id => $item) {
            $urls->push([
                'loc' => Seo::route('featured.show', ['slug' => $item['slug']]),
                'image' => Seo::url("assets/posters/$id.jpeg"),
            ]);
        }

        foreach (Category::has('products')->orderBy('id')->get() as $category) {
            $urls->push(['loc' => Seo::route('catalogue.category', [$category->id, $category->slug])]);
        }

        foreach (Product::orderBy('id')->get() as $product) {
            $urls->push([
                'loc' => Seo::route('catalogue.product', [$product->id, $product->slug]),
                'lastmod' => $product->updated_at?->toW3cString(),
            ]);
        }

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function llms()
    {
        $lines = [
            '# Instaakilll Pesticide',
            '',
            '> '.config('seo.description'),
            '',
            'Manufacturing location: '.config('contact.address'),
            'Sales phone / WhatsApp: '.config('contact.phone'),
            'Sales email: '.config('contact.email'),
            'Request a quotation to confirm prices, quantities, labels and delivery availability.',
            '',
            '## Business and catalogue',
            '',
            '- [Home]('.Seo::route('home').')',
            '- [Manufacturer information]('.Seo::route('about').')',
            '- [Wholesale and distributor enquiries]('.Seo::route('wholesale').')',
            '- [Retail supply enquiries]('.Seo::route('retailers').')',
            '- [Product catalogue]('.Seo::route('products').')',
            '- [Buying guide]('.Seo::route('insights').')',
            '',
            '## Featured pest control products',
            '',
        ];

        foreach (config('showcase.products') as $item) {
            $lines[] = '- ['.$item['page_name'].']('.Seo::route('featured.show', ['slug' => $item['slug']]).'): '.$item['description'];
        }

        $lines[] = '';
        $lines[] = '## Additional catalogue products';
        $lines[] = '';

        foreach (Product::orderBy('sort_order')->get() as $product) {
            $lines[] = '- ['.$product->name.']('.Seo::route('catalogue.product', [$product->id, $product->slug]).')';
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
