@extends('layouts.app')
@php
  $wholesale = $type === 'wholesale';
  $buyer = $wholesale ? 'Wholesaler' : 'Retailer';
  $heading = $wholesale ? 'Pesticide manufacturer for wholesalers and distributors in India' : 'Pest control products for retailers in India';
@endphp
@section('title', $wholesale ? 'Wholesale Pesticide Manufacturer & Supplier India | Instaakilll' : 'Pesticide Supplier for Retailers in India | Instaakilll')
@section('description', $wholesale ? 'Source cockroach gels, sprays and chalk from Instaakilll Pesticide. Request bulk carton pricing and distribution terms directly from our Gujarat team.' : 'Stock Instaakilll transparent cockroach gel, syringe, spray and chalk in your retail shop. Request pack sizes, retailer rates and current offers.')
<x-catalogue-options :products="$catalogueProducts"/>

@section('content')
<section class="page-hero">
  <div class="container">
    <x-breadcrumbs :crumbs="$crumbs"/>
    <div class="detail-hero">
      <div>
        <p class="eyebrow">{{ $wholesale ? 'Wholesale & distribution' : 'Retail supply' }}</p>
        <h1>{{ $heading }}</h1>
        <p class="lead">Instaakilll Pesticide is a household and professional pest control product manufacturer in Gujarat. {{ $wholesale ? 'Connect directly with our sales team to discuss bulk requirements, distribution and carton rates.' : 'Build a product range for your shop with clear gel tubes, syringes, repellent spray and chalk.' }}</p>
        <div class="detail-actions">
          <a class="button" data-quote data-buyer="{{ $buyer }}" href="{{ route('contact') }}">{{ $wholesale ? 'Request wholesale quotation' : 'Request retailer quotation' }} <x-icon name="arrow"/></a>
          <a class="action" href="tel:+{{ config('contact.phone_numeric') }}">Call sales <x-icon name="arrow"/></a>
        </div>
      </div>
      <div class="trade-lineup lineup">
        <x-pack product="trans-gel"/><x-pack product="trans-in"/><x-pack product="spray"/>
      </div>
    </div>
  </div>
</section>

<section class="section container">
  <p class="eyebrow">Plan your order</p>
  <h2>{{ $wholesale ? 'Wholesale purchasing and distribution' : 'Choose products for your shop' }}</h2>
  <div class="usp-grid">
    @if($wholesale)
      <article class="usp-card"><h3>Bulk product mix</h3><p>Request a quotation covering different pack sizes and product formats. Specify the number of cartons or packs for each line item.</p></article>
      <article class="usp-card"><h3>Distribution enquiries</h3><p>Tell us your sales region, estimated demand and business type. Discuss territory, recurring supply, minimum quantities and available commercial terms with our team.</p></article>
      <article class="usp-card"><h3>Stock and dispatch</h3><p>Ask about lead times, carton configurations, batch information and the freight options for your delivery location.</p></article>
    @else
      <article class="usp-card"><h3>Choose retail packs</h3><p>Compare transparent and chocolate cockroach gels in 20 g, 40 g and 80 g tubes. Ask for pack options for the syringe, dropper, spray and chalk.</p></article>
      <article class="usp-card"><h3>Product information</h3><p>Use our product sheets and Hindi or English demonstrations to learn about the different formats. Confirm the current product label and documentation for your customers.</p></article>
      <article class="usp-card"><h3>First order and replenishment</h3><p>Request retailer rates, the minimum order per product, current offers and expected availability before finalising your shop assortment.</p></article>
    @endif
  </div>
</section>

<section class="section tint">
  <div class="container">
    <div class="heading"><h2>Featured products for your business</h2><a href="{{ route('products') }}" class="action">Full catalogue <x-icon name="arrow"/></a></div>
    <x-featured :items="array_slice(config('showcase.products'), 0, 3, true)"/>
  </div>
</section>

<section class="section container product-explainer">
  <div>
    <h2>Frequently asked questions</h2>
    <div class="buyer-questions">
      @if($wholesale)
        <details open><summary>Where is Instaakilll located?</summary><p>Our manufacturing business is based at {{ config('contact.address') }}.</p></details>
        <details><summary>How can I become a distributor?</summary><p>Contact our team with your business name, city, intended territory and products of interest. Distribution arrangements are discussed directly.</p></details>
        <details><summary>Can I request rates for several products together?</summary><p>Yes. Add each product, pack size and quantity to the quotation form and send the request to Instaakilll through WhatsApp.</p></details>
        <details><summary>What is your wholesale minimum order?</summary><p>Minimum order quantities, carton rates, lead times and delivery availability are confirmed in the manufacturer quotation.</p></details>
      @else
        <details open><summary>Can retailers buy directly from Instaakilll?</summary><p>Retailers can send a product quotation request directly to the Instaakilll sales team. Available pack sizes, rates and ordering terms are confirmed with the team.</p></details>
        <details><summary>Which cockroach gel formats can I stock?</summary><p>Explore transparent gel, chocolate gel, precision tubes and syringes, and transparent gel drops. Check the individual product pages for pack information.</p></details>
        <details><summary>How can I check current retailer offers?</summary><p>Browse the <a href="{{ route('products') }}">product catalogue</a> for active offers and request current trade rates and availability for your selected quantities.</p></details>
        <details><summary>Can I order from my city?</summary><p>Share your delivery city when you request a quotation so our team can confirm supply and freight options.</p></details>
      @endif
    </div>
  </div>
  <aside class="buyer-box">
    <h2>Talk to our sales team</h2>
    <p>{{ config('contact.address') }}</p>
    <p>{{ config('contact.hours') }}</p>
    <a class="button" href="{{ route('contact') }}" data-quote data-buyer="{{ $buyer }}">Prepare a quotation request <x-icon name="arrow"/></a>
    <a class="action" href="tel:+{{ config('contact.phone_numeric') }}">{{ config('contact.phone') }}</a>
    <a class="action" href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }}</a>
    <a class="action" href="{{ route($wholesale ? 'retailers' : 'wholesale') }}">{{ $wholesale ? 'Retailer enquiries' : 'Wholesale & distributor enquiries' }} <x-icon name="arrow"/></a>
  </aside>
</section>
@endsection
