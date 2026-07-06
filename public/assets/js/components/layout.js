// Change this constant according to your contact details. Make sure to include country code for WhatsApp number and format phone number as you want it to appear on the site.
const WHATSAPP_NUMBER = '919999999999';
const PHONE_NUMBER = '+91 99999 99999';
const EMAIL = 'hello@instaakilll.in';
const HOURS = 'Mon–Sat · 10:00 am – 6:00 pm';
const WA_TEXT = 'Hi Instaakilll / Instaakilll, I would like to know more about your pesticides.';

export function renderHeader(active) {
  return `
    <div class="container nav">
      <a href="index.html" class="nav-logo" aria-label="Instaakilll home">
        <span class="nav-logo-mark">
          <img src="assets/images/Logo-without-BG.svg" alt="Instaakilll logo" loading="lazy" />
        </span>
        <span class="nav-logo-carousel">
          <span class="nav-logo-carousel-track">
            <span class="nav-logo-text">
              <img src="assets/images/Instaakilll-Name.svg" alt="Instaakilll text" loading="lazy" />
            </span>
            <span class="nav-logo-carousel-item">
              <span class="nav-logo-carousel-item-line">Manufactured by</span>
              <span class="nav-logo-carousel-item-line">Instaakilll Pesticide</span>
            </span>
          </span>
        </span>
      </a>
      <button class="nav-toggle" type="button" aria-label="Toggle navigation" data-nav-toggle>
        <span></span><span></span><span></span>
      </button>
      <nav class="nav-menu">
        <a href="index.html" style="text-decoration: none;" class="nav-link ${active === 'home' ? 'nav-link--active' : ''}">Home</a>
        <a href="about.html" style="text-decoration: none;" class="nav-link ${active === 'about' ? 'nav-link--active' : ''}">About us</a>
        <a href="products.html" style="text-decoration: none;" class="nav-link ${active === 'products' ? 'nav-link--active' : ''}">Products</a>
        <a href="contact.html" style="text-decoration: none;" class="nav-link ${active === 'contact' ? 'nav-link--active' : ''}">Contact</a>
      </nav>
    </div>
  `;
}

export function renderFooter() {
  return `
    <div class="container footer-grid">
      <div>
        <div class="footer-logo">
          
          <div>
            <p class="footer-logo-name">Instaakilll</p>
            <p class="footer-logo-tagline">Manufacturer of Instaakilll formulations</p>
          </div>
        </div>
        <p class="footer-text">Modern, research-backed pesticide formulations designed for safer, targeted and residue-conscious pest control.</p>
      </div>
      <div>
        <h3 class="footer-heading">Quick links</h3>
        <ul class="footer-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About us</a></li>
          <li><a href="products.html">Products</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </div>
      <div>
        <h3 class="footer-heading">Contact</h3>
        <ul class="footer-links">
          <li><a href="tel:${PHONE_NUMBER.replace(/\s+/g, '')}">${PHONE_NUMBER}</a></li>
          <li><a href="mailto:${EMAIL}">${EMAIL}</a></li>
          <li><span>${HOURS}</span></li>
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
        <p>© ${new Date().getFullYear()} Instaakilll &amp; Instaakilll. All rights reserved.</p>
        <p>Site by Instaakilll <a href="admin.html" style="color: inherit; text-decoration: none; opacity: 0.5;">·</a> digital team.</p>
      </div>
    </div>
  `;
}

export function renderStickyCtas() {
  const waText = encodeURIComponent(WA_TEXT);
  return `
    <div class="sticky-ctas">
      <a href="tel:${PHONE_NUMBER.replace(/\s+/g, '')}" class="sticky-pill">
        <span>Call</span>
      </a>
      <a href="https://wa.me/${WHATSAPP_NUMBER}?text=${waText}" class="sticky-pill sticky-pill--whatsapp" target="_blank" rel="noopener noreferrer">
        <span>WhatsApp</span>
      </a>
    </div>
  `;
}
