@extends('layouts.app')

@section('title', 'Insights | Materials & best practices in pesticides')
@section('description', 'Educational content from Instaakilll on pesticide actives, formulation choices and safe application best practices.')
@section('og_title', 'Insights | Pesticide Materials & Best Practices')
@section('og_description', 'Educational content from Instaakilll on pesticide actives, formulation choices and safe application best practices for pest control professionals.')
@section('twitter_title', 'Insights | Pesticide Materials & Best Practices')
@section('twitter_description', 'Educational content from Instaakilll on pesticide actives, formulation choices and safe application best practices for pest control professionals.')

@section('content')
<section class="page-hero">
  <div class="container">
    <p class="breadcrumb">Home · Insights</p>
    <h1 class="page-hero-title">Insights &amp; education</h1>
    <p class="hero-subtitle">Short explainers to help customers understand why we choose specific materials, formats and application methods.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="blog-grid">
      <article class="blog-card" data-tilt>
        <p class="blog-tag">Formulation science</p>
        <h2 class="blog-title">Why water-based formulations matter</h2>
        <p class="blog-meta">Reading time · 4 minutes · For pest control teams</p>
        <p class="usp-text">Water-based formulations can reduce odour, improve user comfort and support safer application in sensitive environments like homes and hospitals.</p>
      </article>
      <article class="blog-card" data-tilt>
        <p class="blog-tag">Materials</p>
        <h2 class="blog-title">Choosing the right active ingredient</h2>
        <p class="blog-meta">Reading time · 5 minutes · For buyers</p>
        <p class="usp-text">Different pests and environments require different chemistries. We focus on a balanced portfolio that prioritises efficacy and responsible use.</p>
      </article>
      <article class="blog-card" data-tilt>
        <p class="blog-tag">Application</p>
        <h2 class="blog-title">Getting consistent results from sprays</h2>
        <p class="blog-meta">Reading time · 3 minutes · For technicians</p>
        <p class="usp-text">Coverage, droplet size, equipment maintenance and correct dilution all influence final results more than just product choice.</p>
      </article>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script type="module">
  import { mountLayout } from "{{ asset('assets/js/main.js') }}";
  mountLayout('insights');
</script>
@endpush
