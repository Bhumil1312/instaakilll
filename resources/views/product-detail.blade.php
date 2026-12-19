@extends('layouts.app')
@section('title', $item['name'].' | Wholesale India | Instaakilll')
@section('description', $item['description'].' Request wholesale and retail pricing from Instaakilll Pesticide in Gujarat, India.')
<x-catalogue-options :products="$catalogueProducts"/>

@section('content')
<section class="page-hero product-detail-hero">
  <div class="container">
    <x-breadcrumbs :crumbs="$crumbs"/>
    <div class="detail-hero">
      <div>
        <p class="eyebrow">{{ $item['category'] }}</p>
        <h1>{{ $item['name'] }}</h1>
        <p class="lead">{{ $item['description'] }}</p>
        <dl class="detail-facts">
          <div><dt>Manufacturer</dt><dd><a href="{{ route('about') }}">Instaakilll Pesticide</a></dd></div>
          <div><dt>Pack sizes</dt><dd>{{ implode(' / ', $item['sizes']) ?: 'Confirm with our sales team' }}</dd></div>
          @isset($item['format'])
            <div><dt>Format</dt><dd>{{ $item['format'] }}</dd></div>
          @endisset
          @isset($item['pests'])
            <div><dt>Target pests</dt><dd>{{ implode(', ', $item['pests']) }}</dd></div>
          @endisset
        </dl>
        @foreach($item['offers'] ?? [] as $offer)
          <p><strong class="offer">{{ $offer->label }} @if($offer->discount_percent) · {{ $offer->discount_percent }}% off @endif</strong></p>
        @endforeach
        <div class="detail-actions">
          <a class="button" href="{{ route('contact') }}" data-quote="{{ $item['quote'] }}" data-buyer="Wholesaler">Get wholesale price <x-icon name="arrow"/></a>
          <a class="action" href="{{ route('contact') }}" data-quote="{{ $item['quote'] }}" data-buyer="Retailer">Get retailer price <x-icon name="arrow"/></a>
        </div>
      </div>
      @isset($item['image'])
        <figure class="detail-photo">
          <a href="{{ asset($item['image']) }}" data-poster="{{ $item['quote'] }}" aria-label="View original {{ $item['name'] }} poster"><img src="{{ asset($item['image']) }}" width="899" height="1599" alt="{{ $item['name'] }} packaging and product information" fetchpriority="high"><span class="circle"><x-icon name="zoom"/></span></a>
        </figure>
      @endisset
    </div>
  </div>
</section>

<section class="section container product-explainer">
  <div>
    <p class="eyebrow">Product information</p>
    <h2>About {{ $item['name'] }}</h2>
    @if(!empty($item['detail'])) <p class="prose-text">{{ $item['detail'] }}</p> @endif
    @isset($item['feature']) <p class="prose-text"><strong>{{ $item['feature'] }}</strong></p> @endisset
    @isset($item['comparison']) <p class="prose-text">{{ $item['comparison'] }}</p> @endisset
    <p class="prose-text">Follow the product label for approved uses, directions and precautions. Ask for the current label and product documentation before placing an order.</p>
  </div>
  <aside class="buyer-box">
    <h2>Buy from the manufacturer</h2>
    <p>Our Gujarat sales team handles enquiries for retail packs, wholesale cartons and distribution opportunities.</p>
    <dl>
      <div><dt>Price</dt><dd>On quotation</dd></div>
      <div><dt>Minimum order</dt><dd>Confirmed by sales</dd></div>
      <div><dt>Delivery</dt><dd>Ask for your city</dd></div>
    </dl>
    <a class="button" href="{{ route('contact') }}" data-quote="{{ $item['quote'] }}">Prepare quotation request <x-icon name="arrow"/></a>
    <a class="action" href="tel:+{{ config('contact.phone_numeric') }}">Call {{ config('contact.phone') }}</a>
  </aside>
</section>

@if(!empty($item['reel']))
  <section class="section tint">
    <div class="container">
      <p class="eyebrow">Product demonstration</p>
      <h2>See the product in action</h2>
      <div class="detail-videos">
        @foreach(['en' => 'English', 'hi' => 'Hindi'] as $lang => $language)
          <figure>
            <video controls playsinline preload="none" poster="{{ asset($item['image']) }}" aria-label="{{ $item['name'] }} demonstration in {{ $language }}">
              <source src="{{ asset('assets/reels/'.$item['reel'].'-'.$lang.'.mp4') }}" type="video/mp4">
              <a href="{{ asset('assets/reels/'.$item['reel'].'-'.$lang.'.mp4') }}">Watch video</a>
            </video>
            <figcaption>{{ $item['name'] }} · {{ $language }}</figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>
@endif

<section class="section container">
  <div class="heading"><h2>Related pest control products</h2><a class="action" href="{{ route('products') }}">View all products <x-icon name="arrow"/></a></div>
  @if(!empty($related))
    <x-featured :items="$related"/>
  @elseif(isset($relatedCatalogue) && $relatedCatalogue->isNotEmpty())
    <div class="cards">@foreach($relatedCatalogue as $product)<x-catalogue-card :product="$product"/>@endforeach</div>
  @endif
  <a class="action" href="{{ route('wholesale') }}">Wholesale supply and distribution <x-icon name="arrow"/></a>
</section>
@if(empty($related) && !empty($item['image']))
  <x-poster-dialog/>
@endif
@endsection
