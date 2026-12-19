@extends('layouts.app')

@section('title', 'About Instaakilll Pesticide | Manufacturer in Gujarat, India')
@section('description', 'Meet Instaakilll Pesticide, a Gujarat-based household and professional pest control manufacturer. Learn about our manufacturing and trade supply.')

@section('content')
<section class="page-hero">
  <div class="container split">
    <div>
      <p class="eyebrow">About Instaakilll</p>
      <h1>Pesticide manufacturer in Gujarat, India</h1>
      <p class="lead">Since 2021, Instaakilll Pesticide has focused on pest control products for households, pest control professionals, retailers, wholesalers and institutions.</p>
      <a class="button" href="{{ route('products') }}">Explore products <x-icon name="arrow"/></a>
    </div>
    <div class="lineup"><x-pack product="spray"/><x-pack product="trans-gel"/><x-pack product="drop"/></div>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div class="about-card floating-card">
      <p class="eyebrow">Our story</p>
      <h2 class="section-title">From fieldwork to formulation</h2>
      <p class="about-text">Instaakilll started by listening to pest control teams struggling with inconsistent products, unclear labels and limited technical support. Our answer was to build a focused portfolio of formulations that are easy to apply, predictable in performance and backed by responsive documentation.</p>
      <p class="about-text">We combine on-ground feedback with structured R&D, pilot batches and stability testing before scaling any product into full commercial manufacturing.</p>
      <div class="pill-row">
        <span class="pill">Since 2021</span>
        <span class="pill">Specialized Portfolio</span>
        <span class="pill">Modern Packaging</span>
      </div>
    </div>

    <div class="about-strengths">
      <h2 class="section-title">Manufacturing strengths</h2>
      <div class="strength-list">
        <div class="strength-item">
          <div class="strength-check">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <h4 class="strength-title">Licensed facility</h4>
            <p class="strength-desc">Controlled production lines for liquid and gel formulations.</p>
          </div>
        </div>
        <div class="strength-item">
          <div class="strength-check">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <h4 class="strength-title">Standard Procedures</h4>
            <p class="strength-desc">Batching, inline checks and finished goods inspection.</p>
          </div>
        </div>
        <div class="strength-item">
          <div class="strength-check">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <h4 class="strength-title">Batch Traceability</h4>
            <p class="strength-desc">Full documentation to support regulatory and tender requirements.</p>
          </div>
        </div>
        <div class="strength-item">
          <div class="strength-check">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <h4 class="strength-title">Flexible Packing</h4>
            <p class="strength-desc">Options to support both consumer packs and bulk requirements.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section--light-bg">
  <div class="container">
    <div class="section-header centered">
      <p class="section-eyebrow">Our Values</p>
      <h2 class="section-title">What guides our decisions</h2>
      <p class="section-description">Clear principles keep us aligned when developing new products or supporting customers in the field.</p>
    </div>
    
    <div class="usp-grid">
      <article class="usp-card">
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <h3 class="usp-title">Reliability</h3>
        <p class="usp-text">We keep formulations and specs consistent so pest control teams can trust every batch to perform like the last one.</p>
      </article>
      <article class="usp-card">
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3 class="usp-title">Responsibility</h3>
        <p class="usp-text">Safety instructions, dosage guidance and documentation are treated as seriously as the product itself.</p>
      </article>
      <article class="usp-card">
        <div class="usp-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        </div>
        <h3 class="usp-title">Responsiveness</h3>
        <p class="usp-text">We respond quickly to queries, complaints and improvement feedback from the field.</p>
      </article>
    </div>
  </div>
</section>
<x-trade/>
@endsection
