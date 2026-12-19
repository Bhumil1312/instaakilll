@extends('layouts.app')
@section('title', $category->name.' Manufacturer & Supplier India | Instaakilll')
@section('description', ($category->short ?: $category->name). ' Explore Instaakilll products and request bulk or retail quotations directly from our Gujarat team.')
<x-catalogue-options :products="$catalogueProducts"/>

@section('content')
<section class="page-hero">
  <div class="container">
    <x-breadcrumbs :crumbs="$crumbs"/>
    <p class="eyebrow">Instaakilll product catalogue</p>
    <h1>{{ $category->name }}</h1>
    <p class="lead">{{ $category->short }} Compare pack sizes and product information for your retail or wholesale order.</p>
    <a class="button" href="{{ route('wholesale') }}">Wholesale and distributor enquiries <x-icon name="arrow"/></a>
  </div>
</section>
@if($featured)
  <section class="section tint">
    <div class="container">
      <h2>Featured products</h2>
      <x-featured :items="$featured"/>
    </div>
  </section>
@endif
<section class="section container">
  <h2>{{ $category->name }} catalogue</h2>
  <div class="cards">
    @foreach($category->products as $product)
      <x-catalogue-card :product="$product"/>
    @endforeach
  </div>
</section>
<x-trade/>
@endsection
