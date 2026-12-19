@props(['products'])
@push('catalogue-options')
  @foreach($products as $product)
    <option value="catalogue-{{ $product->id }}" data-sizes="{{ implode('|', $product->pack_sizes ?? []) }}" data-offer="{{ $product->activeOffers->pluck('label')->join(', ') }}">{{ $product->name }}</option>
  @endforeach
@endpush
