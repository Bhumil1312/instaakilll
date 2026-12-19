@props(['name'])
<svg {{ $attributes->class('icon') }} aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
@switch($name)
  @case('replay') <path d="M3 10a9 9 0 1 1 1 7M3 4v6h6"/> @break
  @case('plus') <path d="M12 5v14M5 12h14"/> @break
  @case('check') <path d="m4 12 5 5L20 6"/> @break
  @case('print') <path d="M6 8V3h12v5M6 17H3V8h18v9h-3M6 14h12v7H6zM17 11h1"/> @break
  @case('arrow') <path d="M4 12h16m-7-7 7 7-7 7"/> @break
  @case('next') <path d="m9 5 7 7-7 7"/> @break
  @case('external') <path d="M5 19 19 5M6 5h13v13"/> @break
  @case('down') <path d="m6 9 6 6 6-6"/> @break
  @case('play') <path fill="currentColor" d="M7 4.8 19 12 7 19.2Z"/> @break
  @case('pause') <path stroke-width="3.5" d="M8 5v14m8-14v14"/> @break
  @case('close') <path d="M5 5l14 14M5 19 19 5"/> @break
  @case('menu') <path d="M3 6h18M3 12h18M3 18h18"/> @break
  @case('whatsapp')
    <path d="M3.6 17.2a10 10 0 1 1 3.2 3.3L2 22l1.6-4.8Z"/>
    <path stroke="none" fill="currentColor" d="M9 6.7c-.6-.7-1.8-.2-2.3.6-1.8 3 .9 6.5 3.4 8.3 2.2 1.6 5.1 2.7 6.8.7.6-.8.5-1.8 0-2.1l-2.4-1.1c-.6-.3-1.2 1.3-1.8 1.3-1.4-.4-3.2-2.2-3.5-3.3 0-.4 1.2-1.2 1-1.8Z"/>
    @break
  @case('shield') <path d="M12 2c3 2 6 3 9 3v6c0 5-4.5 9.3-9 11-4.5-1.7-9-6-9-11V5c3 0 6-1 9-3Z"/><path d="m8 12 3 3 5-6"/> @break
  @case('carton') <path d="m12 2 9 5v10l-9 5-9-5V7l9-5ZM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5"/> @break
  @case('shop') <path d="M4 12v9h16v-9M9 21v-6h6v6M2 8l2-5h16l2 5v1a3.33 3.33 0 0 1-6.67 0 3.33 3.33 0 0 1-6.66 0A3.33 3.33 0 0 1 2 9Z"/> @break
  @case('zoom') <path d="M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5"/> @break
@endswitch
</svg>
