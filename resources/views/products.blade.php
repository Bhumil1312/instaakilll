@extends('layouts.app')

@section('title', 'Products | Instaakilll pesticide formulations')
@section('description', 'Explore Instaakilll pesticide products across cockroach, mosquito, termite, household insect and public health categories.')

@section('content')
<section class="page-hero">
  <div class="container">
    <p class="breadcrumb">Home · Products</p>
    <h1 class="page-hero-title">Pesticide product portfolio</h1>
    <p class="hero-subtitle">Catalog view of our current formulations. Tap any card to see details and send an inquiry on WhatsApp.</p>
  </div>
</section>

<section class="section">
  <div class="container" id="products-root"></div>
</section>

<div class="modal-backdrop">
  <div class="modal">
    <div class="modal-body"></div>
  </div>
</div>
@endsection

@push('scripts')
<script type="module" src="{{ asset('assets/js/products.js') }}"></script>
<script type="module">
  import { mountLayout } from "{{ asset('assets/js/main.js') }}";
  mountLayout('products');
</script>
@endpush
