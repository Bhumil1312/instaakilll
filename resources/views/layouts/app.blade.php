<!doctype html>
<html lang="en-IN">
<head>
  @php
    $pageTitle = trim($__env->yieldContent('title', 'Instaakilll | Household Pest Control Manufacturer India'));
    $pageDescription = trim($__env->yieldContent('description', config('seo.description')));
    $canonical = \App\Support\Seo::url(request()->getPathInfo() === '/' ? '/' : rtrim(request()->getPathInfo(), '/'));
    $socialImage = \App\Support\Seo::url($item['image'] ?? 'assets/images/Instaakilll-logo.jpeg');
    $schema = \App\Support\Seo::graph($canonical, $pageTitle, $pageDescription, $socialImage, $crumbs ?? [], $mainEntity ?? null, $pageType ?? 'WebPage');
  @endphp
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDescription }}" />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <link rel="canonical" href="{{ $canonical }}" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}" />
  <link rel="preload" as="font" href="{{ asset('assets/fonts/dm-sans.woff2') }}" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v=4">
  @stack('styles')
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Instaakilll" />
  <meta property="og:url" content="{{ $canonical }}" />
  <meta property="og:title" content="{{ $pageTitle }}" />
  <meta property="og:description" content="{{ $pageDescription }}" />
  <meta property="og:image" content="{{ $socialImage }}" />
  <meta property="og:locale" content="en_IN" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $pageTitle }}" />
  <meta name="twitter:description" content="{{ $pageDescription }}" />
  <meta name="twitter:image" content="{{ $socialImage }}" />
  <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
</head>

<body>
  <a class="skip" href="#main">Skip to content</a>
  <header id="site-header"><x-header :active="$active" /></header>
  <main id="main">@yield('content')</main>
  <footer id="site-footer"><x-footer /></footer>
  <x-enquiry />
  <script src="{{ asset('assets/js/main.js') }}?v=4" type="module"></script>
  @stack('scripts')
</body>
</html>
