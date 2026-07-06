@props(['active' => 'home'])

<div class="container nav">
  <a href="{{ route('home') }}" class="nav-logo" aria-label="Instaakilll home">
    <span class="nav-logo-mark">
      <img src="{{ asset('assets/images/Logo-without-BG.svg') }}" alt="Instaakilll logo" loading="lazy" />
    </span>
    <span class="nav-logo-carousel">
      <span class="nav-logo-carousel-track">
        <span class="nav-logo-text">
          <img src="{{ asset('assets/images/Instaakilll-Name.svg') }}" alt="Instaakilll text" loading="lazy" />
        </span>
        <span class="nav-logo-carousel-item">
          <span class="nav-logo-carousel-item-line">Manufactured by</span>
          <span class="nav-logo-carousel-item-line">Instaakilll Pesticide</span>
        </span>
      </span>
    </span>
  </a>
  <button class="nav-toggle" type="button" aria-label="Toggle navigation" data-nav-toggle>
    <span></span><span></span><span></span>
  </button>
  <nav class="nav-menu">
    <a href="{{ route('home') }}" class="nav-link {{ $active === 'home' ? 'nav-link--active' : '' }}">Home</a>
    <a href="{{ route('about') }}" class="nav-link {{ $active === 'about' ? 'nav-link--active' : '' }}">About us</a>
    <a href="{{ route('products') }}" class="nav-link {{ $active === 'products' ? 'nav-link--active' : '' }}">Products</a>
    <a href="{{ route('contact') }}" class="nav-link {{ $active === 'contact' ? 'nav-link--active' : '' }}">Contact</a>
  </nav>
</div>
