@extends('layouts.app')
@section('title', 'Household Pesticide Manufacturer India | Instaakilll')
@section('description', 'Instaakilll Pesticide manufactures pest control products in Gujarat, India. Explore transparent cockroach gel, syringe, sprays and chalk. Request wholesale and retailer quotes.')
@push('styles')
  <link rel="preload" as="image" href="{{ asset('assets/images/counter.webp') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v=4">
@endpush

@section('content')
@php
  $products = config('showcase.products');
@endphp
<section class="hero" aria-label="Product demonstrations" aria-roledescription="carousel" data-scene="trans-gel">
  <div class="backdrop" aria-hidden="true"></div>
  <div class="container showcase">
    <div class="intro">
      @foreach($products as $id => $item)
        <div class="pitch" data-for="{{ $id }}" @if(!$loop->first) hidden @endif>
          <p class="eyebrow"><x-icon name="shield"/> Instaakilll &nbsp; / &nbsp; {{ $item['format'] }}</p>
          <h2><a href="{{ route('featured.show', $item['slug']) }}"><span>{{ $item['headline'][0] }}</span><br>{{ $item['headline'][1] }}</a></h2>
          <p class="lead">{{ $item['intro'] }}</p>
          <div class="hero-actions">
            <button class="button" data-quote="{{ $id }}">Get a quote <x-icon name="arrow"/></button>
            @isset($item['reel'])
              <a class="demo-link" href="{{ asset('assets/reels/'.$item['reel'].'-en.mp4') }}" data-demo="{{ $item['reel'] }}"><x-icon name="play"/>Watch demo</a>
            @else
              <a class="demo-link" href="{{ asset("assets/posters/$id.jpeg") }}" data-poster="{{ $id }}"><x-icon name="zoom"/>View poster</a>
            @endisset
          </div>
        </div>
      @endforeach
    </div>
    <div class="stage">
      @foreach($products as $id => $item)
        <div class="scene" data-id="{{ $id }}" @if(!$loop->first) hidden @endif>
          @if($id === 'chalk')
            <x-pack product="chalk" :solo="true" :stick="true" class="stick"/>
          @endif
          @if(in_array($id, ['trans-in','trans-gel']))
            @php $partner = $id === 'trans-in' ? 'trans-gel' : 'trans-in'; @endphp
            <button class="companion" data-select="{{ $partner }}" aria-label="Show {{ $products[$partner]['format'] }}">
              <x-pack :product="$partner" :solo="true"/>
            </button>
          @endif
          <a class="display-pack" href="{{ asset("assets/posters/$id.jpeg") }}" data-poster="{{ $id }}" aria-label="View {{ $item['name'] }} {{ $item['format'] }} poster">
            <x-pack :product="$id" :solo="true"/>
          </a>
        </div>
      @endforeach
      <canvas aria-hidden="true"></canvas>
      <div class="playback">
        <button data-replay aria-label="Replay product animation" title="Replay"><x-icon name="replay"/></button>
        <button data-pause aria-label="Pause animation"><x-icon name="pause"/><x-icon name="play"/></button>
      </div>
      <small class="simulation">Time-compressed illustration</small>
    </div>
    <div class="controls" role="group" aria-label="Choose a product demo">
      @foreach($products as $id => $item)
        <button data-select="{{ $id }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ $item['name'] }}, {{ $item['format'] }}" title="{{ $item['name'] }} · {{ $item['format'] }}">
          <x-pack :product="$id" />
        </button>
      @endforeach
    </div>
  </div>
</section>

<section class="container pest-row" id="pests" aria-labelledby="pest-title">
  <div><h2 id="pest-title">Find by pest</h2><p>Select a pest to see products</p></div>
  @foreach(config('showcase.pests') as $pest)
    <a href="{{ route('products', ['pest' => $pest]) }}">
      <span class="specimen" style="--x: {{ ($loop->index % 3) * 50 }}%; --y: {{ $loop->index > 2 ? 100 : 0 }}%"></span>
      {{ $pest }}
    </a>
  @endforeach
</section>

<section class="section intro-company">
  <div class="container split">
    <div>
      <p class="eyebrow">Made by Instaakilll Pesticide</p>
      <h1>Household pest control product manufacturer in India</h1>
      <p class="lead">Based in Gujarat, Instaakilll Pesticide manufactures household and professional pest control formulations. Our featured range includes transparent cockroach gel tubes and syringes, gel drops, chocolate gel, fresh lime repellent spray and anti-cockroach chalk.</p>
      <p class="prose-text">Retailers, wholesalers and distributors can request pack information, current commercial terms and itemised quotations directly from our sales team.</p>
    </div>
    <div class="company-links">
      <a href="{{ route('wholesale') }}"><x-icon name="carton"/>Wholesale & distribution <x-icon name="arrow"/></a>
      <a href="{{ route('retailers') }}"><x-icon name="shop"/>Retail product supply <x-icon name="arrow"/></a>
      <a href="{{ route('insights') }}"><x-icon name="shield"/>Pest control buying guide <x-icon name="arrow"/></a>
    </div>
  </div>
</section>

<section class="section tint" id="range">
  <div class="container">
    <div class="heading">
      <div><p class="eyebrow">Our range</p><h2>Featured products</h2></div>
      <a class="action" href="{{ route('products') }}">View all products <x-icon name="arrow"/></a>
    </div>
    <x-featured :items="array_slice($products, 0, 3, true)"/>
  </div>
</section>

<x-trade/>

<section class="section container" id="demos">
  <p class="eyebrow">Watch in English or Hindi</p>
  <h2>Pest control product demonstrations</h2>
  <div class="cards">
    @foreach($products as $id => $item)
      @isset($item['reel'])
        <a class="reel" data-demo="{{ $item['reel'] }}" data-for="{{ $id }}" href="{{ asset('assets/reels/'.$item['reel'].'-en.mp4') }}">
          <img loading="lazy" src="{{ asset("assets/posters/$id.jpeg") }}" width="899" height="1599" alt="{{ $item['page_name'] }} product poster">
          <span class="circle"><x-icon name="play"/></span>
          <strong>{{ $item['name'] }}</strong>
        </a>
      @endisset
    @endforeach
  </div>
</section>

<dialog id="player" class="media" aria-label="Product demo">
  <button data-close aria-label="Close demo" class="circle close"><x-icon name="close"/></button>
  <div class="languages">
    <button data-language="en" aria-pressed="true">English</button>
    <button data-language="hi" aria-pressed="false" lang="hi">हिन्दी</button>
  </div>
  <video controls playsinline preload="none"></video>
  <button data-quote class="button">Get pricing <x-icon name="arrow"/></button>
</dialog>
@endsection

@push('scripts')
<script type="module" src="{{ asset('assets/js/showcase.js') }}?v=3"></script>
@endpush
