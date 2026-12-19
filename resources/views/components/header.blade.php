@props(['active'])
<div class="container nav">
  <x-brand/>
  <nav id="menu" aria-label="Main">
    <a href="{{ route('home') }}" @if($active === 'home') aria-current="page" @endif>Home</a>
    <div class="menu-products">
      <a href="{{ route('products') }}" @if($active === 'products') aria-current="page" @endif>Products</a>
      <button type="button" aria-controls="product-links" aria-expanded="false" aria-label="Product menu"><x-icon name="down"/></button>
      <div id="product-links" hidden>
        <a href="{{ route('products') }}">All products</a>
        <a href="{{ route('featured.show', 'transparent-cockroach-gel') }}">Transparent cockroach gel</a>
        <a href="{{ route('featured.show', 'transparent-cockroach-gel-syringe') }}">Transparent gel syringe</a>
        <a href="{{ route('home') }}#pests">Find by pest</a>
        <a href="{{ route('home') }}#demos">Product demos</a>
      </div>
    </div>
    <a href="{{ route('wholesale') }}" @if($active === 'trade') aria-current="page" @endif>For Business</a>
    <a href="{{ route('about') }}" @if($active === 'about') aria-current="page" @endif>About Us</a>
    <a href="{{ route('contact') }}" @if($active === 'contact') aria-current="page" @endif>Contact</a>
  </nav>
  <a class="button" href="{{ route('contact') }}" data-quote><x-icon name="whatsapp"/>Enquire now</a>
  <button class="menu-toggle" aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
    <x-icon name="menu"/><x-icon name="close"/>
  </button>
</div>
