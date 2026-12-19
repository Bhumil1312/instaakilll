<div class="container footer">
  <div>
    <x-brand/>
    <p>Manufactured by Instaakilll Pesticide</p>
    <p>{{ config('contact.address') }}</p>
  </div>
  <div>
    <h3>Explore</h3>
    <a href="{{ route('products') }}">Product catalogue</a>
    <a href="{{ route('home') }}#demos">Product demos</a>
    <a href="{{ route('about') }}">About Instaakilll</a>
    <a href="{{ route('insights') }}">Buying guide</a>
  </div>
  <div>
    <h3>Trade enquiries</h3>
    <a href="{{ route('wholesale') }}">Wholesale & distribution</a>
    <a href="{{ route('retailers') }}">Retailer supply</a>
    <a href="{{ route('contact') }}">Contact us</a>
  </div>
  <div>
    <h3>Talk to our team</h3>
    <a href="tel:+{{ config('contact.phone_numeric') }}">{{ config('contact.phone') }}</a>
    <a href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }}</a>
    <a target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ config('contact.whatsapp') }}?text={{ rawurlencode(config('contact.wa_text')) }}">WhatsApp sales <x-icon name="external"/></a>
    <p>{{ config('contact.hours') }}</p>
  </div>
</div>
<div class="container footer-base">
  <span>© {{ date('Y') }} Instaakilll Pesticide</span>
  <span>Always read the product label and follow its directions.</span>
</div>
