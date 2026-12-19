@props(['items'])
<div class="cards">
  @foreach($items as $id => $item)
    <article class="product" data-pests="{{ implode(',', $item['pests'] ?? ['Cockroaches']) }}">
      <a class="product-art" href="{{ asset("assets/posters/$id.jpeg") }}" data-poster="{{ $id }}" aria-label="View {{ $item['name'] }} {{ $item['format'] }} poster">
        <x-pack :product="$id"/>
        <span class="circle"><x-icon name="zoom"/></span>
      </a>
      <div class="product-info">
        <small>{{ $item['format'] }} @isset($item['sizes']) · {{ implode(' / ', $item['sizes']) }} @endisset</small>
        <h3><a class="detail-link" href="{{ route('featured.show', $item['slug']) }}">{{ $item['page_name'] }}</a></h3>
        <p>{{ $item['description'] }}</p>
        <a class="action" href="{{ route('featured.show', $item['slug']) }}">Product details <x-icon name="arrow"/></a>
        <button data-quote="{{ $id }}" class="action">Get trade quote <x-icon name="arrow"/></button>
      </div>
    </article>
  @endforeach
</div>
<x-poster-dialog/>
