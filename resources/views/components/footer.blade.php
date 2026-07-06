@php
  $phone_number = config('contact.phone');
  $whatsapp_number = config('contact.whatsapp');
  $phone_numeric = config('contact.phone_numeric');
@endphp

<div class="container footer-grid">
  <div>
    <div class="footer-logo">
      <div>
        <img src="{{ asset('assets/images/Instaakilll-Name.svg') }}" alt="Instaakilll Logo" class="footer-logo-name">
        <p class="footer-logo-tagline">Manufactured by Instaakilll Pesticide</p>
      </div>
    </div>
    <p class="footer-text">Modern, research-backed pesticide formulations designed for safer, targeted and residue-conscious pest control.</p>
  </div>
  <div>
    <h3 class="footer-heading">Quick links</h3>
    <ul class="footer-links">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('about') }}">About us</a></li>
      <li><a href="{{ route('products') }}">Products</a></li>
      <li><a href="{{ route('contact') }}">Contact</a></li>
    </ul>
  </div>
  <div>
    <h3 class="footer-heading">Contact</h3>
    <ul class="footer-links">
      <li><a href="tel:{{ $phone_numeric }}">{{ $phone_number }}</a></li>
      <li><a href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }}</a></li>
      <li><span>{{ config('contact.hours') }}</span></li>
    </ul>
  </div>
  <div>
    <h3 class="footer-heading">Follow</h3>
    <ul class="footer-links">
      <li><a href="#" target="_blank" rel="noopener noreferrer">Instagram</a></li>
      <li><a href="#" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
    </ul>
  </div>
</div>
<div class="footer-bottom">
  <div class="container footer-bottom-inner">
    <p>© {{ date('Y') }} Instaakilll &amp; Instaakilll Pesticide. All rights reserved.</p>
    <p>Site by Instaakilll <a href="https://admin.instaakilll.in" target="_blank" style="color: inherit; text-decoration: none; opacity: 0.5;">·</a> digital team.</p>
  </div>
</div>
