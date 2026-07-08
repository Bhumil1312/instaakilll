@extends('layouts.app')

@section('title', 'Contact Instaakilll | Pesticide manufacturer')
@section('description', 'Reach Instaakilll for product enquiries, distribution opportunities or technical support. Call, email or send a message via the contact form.')
@section('og_title', 'Contact Instaakilll | Pesticide Manufacturer Enquiries')
@section('og_description', 'Reach Instaakilll for product enquiries, distribution opportunities or technical support. Call, email or send a message via the contact form.')
@section('twitter_title', 'Contact Instaakilll | Pesticide Manufacturer Enquiries')
@section('twitter_description', 'Reach Instaakilll for product enquiries, distribution opportunities or technical support. Call, email or send a message via the contact form.')

@section('content')

@php
  $phone_number = config('contact.phone');
  $whatsapp_number = config('contact.whatsapp');
  $phone_numeric = config('contact.phone_numeric');
@endphp

<section class="page-hero">
  <div class="container hero-split">
    <div class="hero-content">
      <p class="breadcrumb">Home · Contact us</p>
      <h1 class="page-hero-title">Let's build a <br/><span class="hero-highlight">Safer Partnership</span></h1>
      <p class="hero-subtitle">Reach out for product inquiries, distribution opportunities, or technical support. We typically respond within 24 hours.</p>
    </div>
    <div class="hero-image-box">
      <div class="contact-illustration">
        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.1; color: var(--primary);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-info-cards">
      <div class="info-card">
        <div class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <div class="info-content">
          <span class="info-label">Call</span>
          <a href="tel:{{ $phone_numeric }}" class="info-value">{{ $phone_number }}</a>
        </div>
      </div>
      <div class="info-card">
        <div class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </div>
        <div class="info-content">
          <span class="info-label">WhatsApp</span>
          <a href="https://wa.me/{{ $whatsapp_number }}" class="info-value" target="_blank" rel="noopener noreferrer">{{ $whatsapp_number }}</a>
        </div>
      </div>
      <div class="info-card">
        <div class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
        </div>
        <div class="info-content">
          <span class="info-label">Email Support</span>
          <a href="mailto:{{ config('contact.email') }}" class="info-value">{{ config('contact.email') }}</a>
        </div>
      </div>
      <div class="info-card">
        <div class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div class="info-content">
          <span class="info-label">Our Facility</span>
          <span class="info-value">{{ config('contact.address') }}</span>
        </div>
      </div>
      <div class="info-card">
        <div class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="info-content">
          <span class="info-label">Business Hours</span>
          <span class="info-value">{{ config('contact.hours') }}</span>
        </div>
      </div>
    </div>

    <div class="form-container">
      <form id="contact-form" class="contact-modern-form">
        <div class="form-header">
          <h2 class="form-title">Send a message</h2>
          <p class="form-subtitle">Fill the details below to start a conversation.</p>
        </div>
        
        <div class="field-grid">
          <div class="field">
            <label for="name">Your Name</label>
            <input id="name" name="name" placeholder="Enter your name" required />
          </div>
          <div class="field">
            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" placeholder="Enter your email" />
          </div>
        </div>

        <div class="field-grid">
          <div class="field">
            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" placeholder="Enter your phone number" required />
          </div>
          <div class="field">
            <label for="topic">Inquiry Topic</label>
            <select id="topic" name="topic">
              <option value="Product inquiry">Product inquiry</option>
              <option value="Distribution">Distribution</option>
              <option value="Technical support">Technical support</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="4" required placeholder="How can we help you?"></textarea>
        </div>

        <div class="form-footer">
          <p class="form-note">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Redirects to WhatsApp for faster response.
          </p>
          <button type="submit" class="btn-primary">
            <span>Send Message</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </button>
        </div>
      </form>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <iframe
      class="map"
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d511563.74146538397!2d72.99370664817131!3d21.166300859149565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be0435cad0a0581%3A0x49aba9c9087c024b!2sGopin%20Industrial%20Park!5e1!3m2!1sen!2sin!4v1783322109947!5m2!1sen!2sin">
    </iframe>
  </div>
</section>
@endsection

@push('scripts')
<script type="module">
  import { mountLayout } from "{{ asset('assets/js/main.js') }}";
  mountLayout('contact');

  const form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const lines = [
        'New contact form from Instaakilll website',
        '',
        `Name: ${data.get('name')}`,
        `Phone: ${data.get('phone')}`,
        `Email: ${data.get('email') || '-'}`,
        `Topic: ${data.get('topic')}`,
        '',
        data.get('message') || '',
      ];
      const text = encodeURIComponent(lines.join('\n'));
      const url = `https://wa.me/{{ config('contact.whatsapp') }}?text=${text}`;
      window.open(url, '_blank');
      form.reset();
    });
  }
</script>
@endpush
