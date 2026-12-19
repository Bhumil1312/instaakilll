@props(['product', 'pests' => 'Other'])
<article class="product" data-pests="{{ $pests }}{{ $product->activeOffers->isNotEmpty() ? ',Current offers' : '' }}">
  <div class="product-info">
    <small>{{ implode(' / ', $product->pack_sizes ?? []) ?: 'Ask for pack sizes' }}</small>
    <h3><a class="detail-link" href="{{ route('catalogue.product', [$product->id, $product->slug]) }}">{{ $product->name }}</a></h3>
    @foreach($product->activeOffers as $offer)
      <strong class="offer">{{ $offer->label }} @if($offer->discount_percent) · {{ $offer->discount_percent }}% off @endif</strong>
    @endforeach
    <p>{{ $product->actives }}</p>
    <p>{{ $product->use_cases }}</p>
    <a class="action" href="{{ route('catalogue.product', [$product->id, $product->slug]) }}">Product details <x-icon name="arrow"/></a>
    <button class="action" data-quote="catalogue-{{ $product->id }}">Get trade quote <x-icon name="arrow"/></button>
  </div>
</article>
