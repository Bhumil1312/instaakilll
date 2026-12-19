<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_showcase_has_media_and_trade_enquiries(): void
    {
        $home = $this->get('/')->assertOk()
            ->assertSee('data-buyer="Retailer"', false)
            ->assertSee('data-buyer="Wholesaler"', false)
            ->assertSee('data-whatsapp="'.config('contact.whatsapp_products').'"', false)
            ->assertDontSee('<video src=', false);

        foreach (config('showcase.products') as $id => $product) {
            $home->assertSee('data-quote="'.$id.'"', false);
            $this->assertFileExists(public_path("assets/posters/$id.jpeg"));
            if (isset($product['reel'])) {
                foreach (['en', 'hi'] as $lang) {
                    $this->assertFileExists(public_path("assets/reels/{$product['reel']}-$lang.mp4"));
                }
            }
        }

        foreach (config('showcase.pests') as $pest) {
            $home->assertSee(route('products', ['pest' => $pest]));
        }
    }

    public function test_clear_gel_and_syringe_lead_the_demonstrations(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-scene="trans-gel"', false)
            ->assertSeeInOrder(['data-id="trans-gel"', 'data-id="trans-in"', 'data-id="spray"'], false)
            ->assertDontSee('data-replay', false)
            ->assertDontSee('data-pause', false)
            ->assertDontSee('Time-compressed illustration');

        foreach (['roach', 'ant', 'termite', 'mosquito', 'mouse', 'gecko'] as $model) {
            $this->assertFileExists(public_path("assets/motion/$model.webp"));
        }
    }

    public function test_product_enquiries_include_itemised_review_and_print_controls(): void
    {
        foreach (['/', '/products', '/contact', '/about', '/insights'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('Quotation request')
                ->assertSee('name="quantity"', false)
                ->assertSee('Add another product')
                ->assertSee('Prepare request')
                ->assertSee('Edit request')
                ->assertSee('Print / PDF')
                ->assertSee('Open WhatsApp');
        }
    }

    public function test_catalogue_includes_admin_products_with_their_pack_sizes(): void
    {
        $product = $this->product();

        $this->get('/products')->assertOk()
            ->assertSee('Test gel')
            ->assertDontSee('data-filter="Current offers"', false)
            ->assertSee('data-quote="catalogue-'.$product->id.'"', false)
            ->assertSee('data-sizes="10 g|15 g"', false)
            ->assertSee('data-filter="Cockroaches"', false);
    }

    public function test_only_active_offers_are_shown_in_india_on_the_site_and_api(): void
    {
        // After midnight in India but still the previous UTC day.
        $this->travelTo(Carbon::parse('2026-09-01 19:30:00 UTC'));
        $product = $this->product();
        $product->offers()->createMany([
            ['label' => 'Previous deal', 'end_date' => '2026-09-01'],
            ['label' => 'September deal', 'start_date' => '2026-09-02', 'end_date' => '2026-09-02', 'discount_percent' => 12],
            ['label' => 'Future deal', 'start_date' => '2026-09-03'],
            ['label' => 'Ongoing deal'],
        ]);

        $this->get('/products')->assertOk()
            ->assertSee('data-filter="Current offers"', false)
            ->assertSee('September deal')->assertSee('12% off')->assertSee('Ongoing deal')
            ->assertDontSee('Previous deal')->assertDontSee('Future deal');

        foreach (['/api/products', '/api/offers'] as $url) {
            $this->getJson($url)->assertOk()
                ->assertJsonFragment(['label' => 'September deal'])
                ->assertJsonFragment(['label' => 'Ongoing deal'])
                ->assertJsonMissing(['label' => 'Previous deal'])
                ->assertJsonMissing(['label' => 'Future deal']);
        }
    }

    private function product(): Product
    {
        $category = Category::create(['name' => 'Cockroaches', 'slug' => 'cockroach-control']);

        return $category->products()->create([
            'name' => 'Test gel',
            'slug' => 'test-gel',
            'pack_sizes' => ['10 g', '15 g'],
        ]);
    }
}
