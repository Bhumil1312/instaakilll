<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Instaakilll | Safer, targeted pest control')</title>
  <meta name="description" content="@yield('description', 'Instaakilll manufactures research-backed cockroach, mosquito and public health pesticides with modern chemistry, reliable quality and responsive service.')" />
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.svg') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
  @stack('styles')
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body>
  <header id="site-header">
    <x-header :active="$active ?? 'home'" />
  </header>

  <main>
    @yield('content')
  </main>

  <footer id="site-footer">
    <x-footer />
  </footer>
  
  <div id="sticky-ctas-root">
    <x-sticky-ctas />
  </div>

  <script src="{{ asset('assets/js/main.js') }}" type="module"></script>
  @stack('scripts')
</body>
</html>
