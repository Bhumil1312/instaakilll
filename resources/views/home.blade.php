@extends('layouts.app')

@section('title', 'Instaakilll | Safer, targeted pest control')
@section('description', 'Instaakilll manufactures research-backed cockroach, mosquito, termite and household pesticides in India. Trusted by pest control professionals for reliable formulations.')
@section('og_title', 'Instaakilll | Cockroach, Mosquito & Termite Pesticide Manufacturer India')
@section('og_description', 'Instaakilll manufactures research-backed cockroach, mosquito, termite and household pesticides in India. Browse our product range for professional pest control.')
@section('twitter_title', 'Instaakilll | Cockroach, Mosquito & Termite Pesticide Manufacturer India')
@section('twitter_description', 'Instaakilll manufactures research-backed cockroach, mosquito, termite and household pesticides in India. Browse our product range for professional pest control.')

@section('content')
<section class="hero hero-immersive" data-hero>
  <!-- Modern SVG Background Animation -->
  <div class="hero-modern-bg">
    <svg viewBox="0 0 1000 1000" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <filter id="goo">
          <feGaussianBlur in="SourceGraphic" stdDeviation="15" result="blur" />
          <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -8" result="goo" />
        </filter>
      </defs>
      <g filter="url(#goo)">
        <circle class="blob blob-1" cx="50%" cy="50%" r="200" fill="#3a7d34" opacity="0.1" />
        <circle class="blob blob-2" cx="60%" cy="40%" r="150" fill="#4a8c3f" opacity="0.08" />
        <circle class="blob blob-3" cx="40%" cy="60%" r="180" fill="#2d8c6e" opacity="0.06" />
      </g>
    </svg>
  </div>

  <div class="hero-aura">
    <div class="hero-orbit hero-orbit--outer"></div>
    <div class="hero-orbit hero-orbit--inner"></div>
  </div>

  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="hero-eyebrow">Trusted pesticide manufacturer in India</p>
      <h1 class="hero-title">
        Pest control solutions for
        <span class="hero-highlight">cockroach, mosquito &amp; termite</span>
      </h1>
      <p class="hero-subtitle">
        From cockroach gels and mosquito control concentrates to termite defence and household insect sprays, Instaakilll formulations are built for reliable knock-down and
        controlled residual action in homes, housing societies and institutions.
      </p>

      <div class="hero-metadata">
        <div class="hero-meta-item">
          <span class="hero-meta-label">Experience</span>
          <span class="hero-meta-value">Since 2021</span>
        </div>
        <div class="hero-meta-item">
          <span class="hero-meta-label">Manufacturing</span>
          <span class="hero-meta-value">Modern licensed facility</span>
        </div>
        <div class="hero-meta-item">
          <span class="hero-meta-label">Segments</span>
          <span class="hero-meta-value">Household &amp; public health</span>
        </div>
      </div>

      <div class="hero-actions">
        <a href="{{ route('products') }}" class="btn-primary">Browse products</a>
        <a href="{{ asset('assets/catalog/Instaakilll-catalog.pdf') }}" class="btn-secondary" download>
          <span>Download catalog</span>
        </a>
      </div>

      <p class="hero-note">PDF catalog with pack sizes, actives and application guidance.</p>
    </div>

    <aside class="hero-scene">
      <div class="hero-carousel-3d" data-hero-carousel>
        <!-- 3D Carousel cards injected by JS -->
      </div>
      <div class="hero-dots">
        <!-- Inject dots via JS -->
      </div>
    </aside>
  </div>
</section>

<section class="section" aria-labelledby="why-heading">
  <div class="container">
    <div class="section-header">
      <div>
        <p class="section-eyebrow">Why Instaakilll</p>
        <h2 class="section-title" id="why-heading">Why pest control companies choose us</h2>
        <p class="section-description">
          Focused on performance, safety and responsive support for pest management professionals and institutions.
        </p>
      </div>
    </div>
    <div class="usp-grid">
      <article class="usp-card" data-tilt>
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v12"/><path d="M18 3v12"/><path d="M3 15h18"/><path d="M3 21h18"/><path d="M6 15l-1.5 6"/><path d="M18 15l1.5 6"/><path d="M10 3v5"/><path d="M14 3v5"/><path d="M9 8h6"/></svg>
        </div>
        <h3 class="usp-title">Formulation-first approach</h3>
        <p class="usp-text">Products are developed with modern chemistry, stability testing and real-world trials before they reach your customers.</p>
      </article>
      <article class="usp-card" data-tilt>
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.1 3.9A2 2 0 0 0 7.4 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/><path d="M12 10v4"/><path d="M10 12h4"/></svg>
        </div>
        <h3 class="usp-title">Consistent manufacturing</h3>
        <p class="usp-text">Licensed facility with controlled batches, clear labelling and batch traceability for every pack and carton.</p>
      </article>
      <article class="usp-card" data-tilt>
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
        </div>
        <h3 class="usp-title">Technical support</h3>
        <p class="usp-text">Application guidance, dosage support and on-site training options to help teams deliver predictable results.</p>
      </article>
    </div>
  </div>
</section>

<section class="section section--light-bg" aria-labelledby="customers-heading">
  <div class="container">
    <div class="customers-card-container">
      <div class="customers-copy">
        <p class="section-eyebrow">Impact</p>
        <h2 class="section-title" id="customers-heading">Built for professional pest controllers</h2>
        <p class="section-description">
          Instaakilll serves pest control operators, facility managers and institutional buyers who need reliable, compliant pesticides.
        </p>
      </div>
      <div class="customers-list" aria-label="Customer types">
        <div class="customer-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          <span>Pest control companies</span>
        </div>
        <div class="customer-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          <span>Housing societies</span>
        </div>
        <div class="customer-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a3 3 0 0 1 3 3 3 3 0 0 1-3 3h-1.5L14 19l-2.5-5H6a3 3 0 0 1-3-3 3 3 0 0 1 3-3h12Z"/></svg>
          <span>Hotels & restaurants</span>
        </div>
        <div class="customer-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          <span>Hospitals & clinics</span>
        </div>
        <div class="customer-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 20v-4l-3-3V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6l-3 3v4a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2Z"/></svg>
          <span>Municipal bodies</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="vm-heading">
  <div class="container">
    <div class="section-header">
      <div>
        <p class="section-eyebrow">Direction</p>
        <h2 class="section-title" id="vm-heading">Vision & mission</h2>
        <p class="section-description">Balancing effective pest control with responsible chemistry and transparent communication.</p>
      </div>
    </div>
    <div class="vm-grid">
      <article class="vm-card" data-tilt>
        <div class="vm-side-label">Vision</div>
        <div class="vm-content">
          <div class="vm-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </div>
          <h3 class="vm-title">Cleaner, safer spaces with smarter pest control</h3>
          <p class="vm-text">To be the preferred partner for pesticide solutions that combine efficacy, safety and ease of use for professionals and homeowners.</p>
        </div>
      </article>
      <article class="vm-card" data-tilt>
        <div class="vm-side-label">Mission</div>
        <div class="vm-content">
          <div class="vm-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <h3 class="vm-title">Deliver reliable formulations and honest guidance</h3>
          <p class="vm-text">We focus on robust formulations, clear labelling, transparent documentation and responsive support that help our customers grow their service business.</p>
        </div>
      </article>
    </div>
    <div class="catalog-strip">
      <div class="catalog-strip-icon">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
      </div>
      <div class="catalog-strip-copy">
        <h4 class="catalog-strip-title">Download Product Catalog</h4>
        <p class="catalog-strip-text">Get a quick overview of all SKUs, pack sizes and application areas.</p>
      </div>
      <a href="{{ asset('assets/catalog/Instaakilll-catalog.pdf') }}" class="btn-primary" download>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        <span>Download PDF</span>
      </a>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script type="module">
  import { mountLayout } from "{{ asset('assets/js/main.js') }}";
  mountLayout('home');
</script>
@endpush
