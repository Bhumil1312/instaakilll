<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_featured_product_has_a_canonical_url_and_truthful_structured_data(): void
    {
        $response = $this->get('/products/transparent-cockroach-gel?utm_source=demo')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://instaakilll.in/products/transparent-cockroach-gel" />', false)
            ->assertSee('20 g / 40 g / 80 g')
            ->assertSee('data-quote="trans-gel"', false);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $match);
        $graph = collect(json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@graph']);
        $product = $graph->firstWhere('@type', 'Product');

        $this->assertSame('Transparent Cockroach Gel Tube', $product['name']);
        $this->assertSame('https://instaakilll.in/assets/posters/trans-gel.jpeg', $product['image']);
        $this->assertArrayNotHasKey('offers', $product);
        $this->assertArrayNotHasKey('aggregateRating', $product);
        $this->assertNotNull($graph->firstWhere('@type', 'BreadcrumbList'));
        $this->get('/products/missing-product')->assertNotFound();
    }

    public function test_catalogue_discovery_updates_with_admin_products_and_preserves_renamed_urls(): void
    {
        $category = Category::create(['name' => 'Test category', 'slug' => 'test-category']);
        $product = $category->products()->create([
            'name' => 'Test pesticide',
            'slug' => 'test-pesticide',
            'actives' => 'Test product description',
            'pack_sizes' => ['15 g'],
        ]);

        $path = '/products/catalogue/'.$product->id.'/test-pesticide';
        $categoryPath = '/categories/'.$category->id.'/test-category';

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://instaakilll.in'.$path.'</loc>', false)
            ->assertSee('<loc>https://instaakilll.in'.$categoryPath.'</loc>', false)
            ->assertSee('<loc>https://instaakilll.in/wholesale</loc>', false);
        $this->get($path)->assertOk()->assertSee('Test pesticide');
        $this->get($categoryPath)->assertOk()->assertSee('Test pesticide');
        $this->get('/products')->assertOk()->assertSee($path);
        $this->get('/llms.txt')->assertOk()->assertSee('Test pesticide');
        $product->update(['slug' => 'renamed-pesticide']);

        $newPath = '/products/catalogue/'.$product->id.'/renamed-pesticide';
        $this->get($path)->assertStatus(301)->assertRedirect($newPath);
        $this->get('/sitemap.xml')->assertOk()->assertSee($newPath)->assertDontSee($path);
        $product->delete();
        $this->get($newPath)->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee($newPath)->assertDontSee($categoryPath);
    }
}
