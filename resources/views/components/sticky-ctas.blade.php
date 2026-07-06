@php
  $phone_number = config('contact.phone');
  $whatsapp_number = config('contact.whatsapp');
  $phone_numeric = config('contact.phone_numeric');
  $wa_text = urlencode(config('contact.wa_text'));
@endphp

<div class="sticky-ctas">
  <a href="tel:{{ $phone_numeric }}" class="sticky-pill">
    <span>Call</span>
  </a>
  <a href="https://wa.me/{{ $whatsapp_number }}?text={{ $wa_text }}" class="sticky-pill sticky-pill--whatsapp" target="_blank" rel="noopener noreferrer">
    <span>WhatsApp</span>
  </a>
</div>
