<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Instaakilll | Safer, targeted pest control')</title>
  <meta name="description" content="@yield('description', 'Instaakilll manufactures research-backed cockroach, mosquito and public health pesticides with modern chemistry, reliable quality and responsive service.')" />
  @yield('meta_robots')
  <link rel="canonical" href="{{ url()->current() }}" />
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.svg') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
  @stack('styles')
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Instaakilll" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:title" content="@yield('og_title', 'Instaakilll | Safer, targeted pest control')" />
  <meta property="og:description" content="@yield('og_description', 'Instaakilll manufactures research-backed cockroach, mosquito and public health pesticides with modern chemistry, reliable quality and responsive service.')" />
  <meta property="og:image" content="@yield('og_image', asset('assets/images/Instaakilll-logo.jpeg'))" />
  <meta property="og:locale" content="en_IN" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="@yield('twitter_title', 'Instaakilll | Safer, targeted pest control')" />
  <meta name="twitter:description" content="@yield('twitter_description', 'Instaakilll manufactures research-backed cockroach, mosquito and public health pesticides with modern chemistry, reliable quality and responsive service.')" />
  <meta name="twitter:image" content="@yield('twitter_image', asset('assets/images/Instaakilll-logo.jpeg'))" />

  <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Organization",
  "name": "Instaakilll Pesticide",
  "alternateName": ["Insta Kill", "Instakil", "Instaakil", "Instaakilll"],
  "url": "https://instaakilll.in/",
  "logo": "{{ asset('assets/images/Logo-without-BG.svg') }}",
  "description": "Manufacturer of research-backed cockroach, mosquito, termite and public health pesticides for professional pest control operators and institutions.",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "Gopin Industrial Park, Segva-Sevni Road",
    "addressLocality": "Gujarat",
    "addressCountry": "IN"
  },
  "contactPoint": [
    {
      "@@type": "ContactPoint",
      "telephone": "+91-92745-94339",
      "contactType": "sales",
      "availableLanguage": ["English", "Hindi"]
    }
  ],
  "sameAs": [
  ]
}
  </script>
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
