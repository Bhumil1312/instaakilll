@extends('layouts.app')

@section('title', 'Products | Instaakilll pesticide formulations')
@section('description', 'Explore Instaakilll pesticide products across cockroach, mosquito, termite, household insect and public health categories.')
@section('og_title', 'Products | Instaakilll Pesticide Formulations for Cockroach, Mosquito & Termite')
@section('og_description', 'Browse Instaakilll pesticide products across cockroach, mosquito, termite, household insect and public health categories. Get formulations trusted by pest control professionals.')
@section('twitter_title', 'Products | Instaakilll Pesticide Formulations for Cockroach, Mosquito & Termite')
@section('twitter_description', 'Browse Instaakilll pesticide products across cockroach, mosquito, termite, household insect and public health categories. Get formulations trusted by pest control professionals.')

@php
  $categories = \App\Models\Category::with(['products' => fn($q) => $q->orderBy('sort_order'), 'products.activeOffers'])
    ->orderBy('sort_order')
    ->get();

  $categoryIcons = [
    'cockroach-control' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="M2 12h2"/><path d="m4.93 19.07 1.41-1.41"/><path d="M12 22v-2"/><path d="m17.66 19.07-1.41-1.41"/><path d="M22 12h-2"/><path d="m17.66 4.93-1.41 1.41"/><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/></svg>',
    'mosquito-control' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2v20"/><path d="M9.5 2v20"/><path d="M2 9.5h20"/><path d="M2 14.5h20"/></svg>',
    'termite-control' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v10"/><path d="M16 7l-4 4-4-4"/><path d="M4 21h16"/></svg>',
    'household-insect' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'public-health' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
  ];
@endphp

@section('content')
<section class="page-hero">
  <div class="container">
    <p class="breadcrumb">Home · Products</p>
    <h1 class="page-hero-title">Pesticide product portfolio</h1>
    <p class="hero-subtitle">Catalog view of our current formulations. Tap any card to see details and send an inquiry on WhatsApp.</p>
  </div>
</section>

<section class="section">
  <div class="container" id="products-root">
    @foreach ($categories as $cat)
      @php $icon = $categoryIcons[$cat->slug] ?? ''; @endphp
      <section class="section" id="{{ $cat->slug }}">
        <div class="container">
          <div class="section-header">
            <div>
              <p class="section-eyebrow">{{ $cat->name }}</p>
              <h2 class="section-title">{{ $cat->short }}</h2>
            </div>
          </div>
          <div class="products-grid" data-products-grid>
            @foreach ($cat->products as $product)
              @php
                $sizes = implode(', ', $product->pack_sizes ?? []);
                $firstUse = $product->use_cases ? explode(',', $product->use_cases)[0] : '';
                $activeOffer = $product->activeOffers->first();
              @endphp
              <article class="product-card" data-tilt data-product-id="{{ $product->slug }}" data-category-id="{{ $cat->slug }}" style="position: relative;">
                @if ($activeOffer)
                  <div class="offer-pill" style="position: absolute; top: 1rem; right: 1rem; background: #f97316; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 800; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); z-index: 2;">{{ $activeOffer->label }}</div>
                @endif
                <div class="product-header">
                  <div class="product-icon-box">{!! $icon !!}</div>
                  <div class="product-badge">{{ explode(' ', $cat->name)[0] }}</div>
                </div>
                <h3 class="product-title">{{ $product->name }}</h3>
                <p class="product-description">{{ $product->actives }}</p>
                <div class="product-details-grid">
                  <div class="detail-item">
                    <span class="detail-label">Packs</span>
                    <span class="detail-value">{{ $sizes }}</span>
                  </div>
                  <div class="detail-item">
                    <span class="detail-label">Best for</span>
                    <span class="detail-value">{{ $firstUse }}</span>
                  </div>
                </div>
                <button type="button" class="product-action-btn" data-order-button data-product-id="{{ $product->slug }}">
                  <span>Inquire Now</span>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
              </article>
            @endforeach
          </div>
        </div>
      </section>
    @endforeach
  </div>
</section>

<div class="modal-backdrop">
  <div class="modal">
    <div class="modal-body"></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  window.IK_PRODUCTS = @json($categories->flatMap->products->map(fn($p) => [
    'id' => $p->slug,
    'catId' => $p->category->slug,
    'name' => $p->name,
    'packSizes' => $p->pack_sizes ?? [],
    'actives' => $p->actives,
    'useCases' => $p->use_cases,
  ]));
  window.IK_CATEGORIES = @json($categories->map(fn($c) => [
    'id' => $c->slug,
    'name' => $c->name,
    'short' => $c->short,
  ]));
  window.IK_OFFERS = @json(\App\Models\Offer::where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()))->get()->map(fn($o) => [
    'id' => 'off-' . $o->id,
    'productId' => $o->product->slug,
    'label' => $o->label,
    'discount' => $o->discount_percent,
    'end' => $o->end_date?->format('Y-m-d'),
  ]));
</script>
<script type="module" src="{{ asset('assets/js/products.js') }}"></script>
<script type="module">
  import { mountLayout } from "{{ asset('assets/js/main.js') }}";
  mountLayout('products');
</script>
@endpush
