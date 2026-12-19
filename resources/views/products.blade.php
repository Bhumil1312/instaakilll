@extends('layouts.app')
@section('title', 'Pest Control Products Manufacturer & Supplier | Instaakilll India')
@section('description', 'Browse transparent and chocolate cockroach gels, syringe applicators, repellent sprays, chalk, mosquito and termite products. Request wholesale or retail quotations in India.')

<x-catalogue-options :products="$categories->flatMap->products"/>

@section('content')
<section class="page-hero">
  <div class="container">
    <x-breadcrumbs :crumbs="$crumbs"/>
    <p class="eyebrow">Product catalogue</p>
    <h1>Pest control product catalogue</h1>
    <p class="lead">Find household and professional pest control products from Instaakilll Pesticide. Request wholesale and retailer quotations directly from our Gujarat team.</p>
  </div>
</section>

<div class="container section catalogue">
  <div class="filters" role="group" aria-label="Filter by pest">
    @php
      $hasDeals = $categories->flatMap->products->contains(fn ($item) => $item->activeOffers->isNotEmpty());
      $filters = ['All products', ...($hasDeals ? ['Current offers'] : []), ...config('showcase.pests'), 'Other'];
    @endphp
    @foreach($filters as $filter)
      <button data-filter="{{ $filter }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $filter }}</button>
    @endforeach
  </div>
  <p class="visually-hidden" aria-live="polite" id="results"></p>
  <section class="collection">
    <h2>Featured range</h2>
    <x-featured :items="config('showcase.products')"/>
  </section>
  @foreach($categories as $category)
    @continue($category->products->isEmpty())
    <section class="collection" id="{{ $category->slug }}">
      <h2><a class="detail-link" href="{{ route('catalogue.category', [$category->id, $category->slug]) }}">{{ $category->name }}</a></h2>
      <p>{{ $category->short }}</p>
      <div class="cards">
        @foreach($category->products as $product)
          @php
            $pests = match ($category->slug) {
              'cockroach-control' => 'Cockroaches',
              'termite-control' => 'Termites',
              'mosquito-control' => 'Mosquitoes',
              default => match ($product->slug) {
                'hh-all' => 'Cockroaches,Ants',
                'hh-flying' => 'Mosquitoes,Other',
                default => 'Other',
              },
            };
          @endphp
          <x-catalogue-card :product="$product" :pests="$pests"/>
        @endforeach
      </div>
    </section>
  @endforeach
  <p hidden id="no-results">No matches in this category. <a class="action" href="{{ route('contact') }}">Ask our team <x-icon name="arrow"/></a></p>
</div>
<x-trade/>
@endsection
