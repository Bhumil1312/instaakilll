import { mountLayout } from './main.js';

const WHATSAPP_NUMBER = '919033134339';

const SERVER_PRODUCTS = window.IK_PRODUCTS || [];
const SERVER_CATEGORIES = window.IK_CATEGORIES || [];
const SERVER_OFFERS = window.IK_OFFERS || [];

const DEFAULT_CATEGORIES = [
  {id:'cockroach-control',name:'Cockroach control pesticides',short:'Targeted gel and spray formulations for cockroach infestation.'},
  {id:'mosquito-control',name:'Mosquito control pesticides',short:'Indoor and outdoor solutions for adult and larval stages.'},
  {id:'termite-control',name:'Termite control pesticides',short:'Soil and wood treatments for long-lasting termite defence.'},
  {id:'household-insect',name:'Household insect control',short:'Ready-to-use sprays for common crawling and flying insects.'},
  {id:'public-health',name:'Public health vector control',short:'Formulations aligned to municipal and institutional programs.'},
];

const DEFAULT_PRODUCTS = [
  {id:'cr-gel-40',catId:'cockroach-control',name:'Instaakilll CR Gel',packSizes:['15 g'],actives:'Advanced bait matrix with modern molecules',useCases:'Kitchens, restaurants, hospitality, residential'},
  {id:'cr-spray-40',catId:'cockroach-control',name:'Instaakilll CR 40',packSizes:['40 ml','100 ml'],actives:'Contact knock-down plus long residual',useCases:'Cracks, crevices, drains and damp areas'},
  {id:'cr-insta',catId:'cockroach-control',name:'Instaakilll Cockroach Spray',packSizes:['250 ml','500 ml'],actives:'Fast knock-down household spray',useCases:'Apartments, homes and small shops'},
  {id:'ms-liquid-40',catId:'mosquito-control',name:'Instaakilll MS 40 EC',packSizes:['40 ml','500 ml','1 L'],actives:'Synthetic pyrethroid blend',useCases:'Fogging, ULV and residual spray'},
  {id:'ms-larvicide',catId:'mosquito-control',name:'Instaakilll Larvex',packSizes:['100 ml','250 ml'],actives:'Larvicidal formulation',useCases:'Stagnant water bodies, drains, breeding hotspots'},
  {id:'ms-insta',catId:'mosquito-control',name:'Instaakilll Mosquito Spray',packSizes:['250 ml'],actives:'Ready-to-use flying insect spray',useCases:'Bedrooms, balconies and verandas'},
  {id:'tm-soil',catId:'termite-control',name:'Instaakilll TermiGuard',packSizes:['1 L'],actives:'Non-repellent chemistry',useCases:'Pre- and post-construction soil treatment'},
  {id:'tm-wood',catId:'termite-control',name:'Instaakilll WoodGuard',packSizes:['500 ml','1 L'],actives:'Wood preservative for doors, frames and furniture',useCases:'Wooden fixtures in homes and offices'},
  {id:'hh-all',catId:'household-insect',name:'Instaakilll All-in-One',packSizes:['250 ml','500 ml'],actives:'Fast knock-down multi-insect formulation',useCases:'Cockroaches, ants and other crawling insects'},
  {id:'hh-flying',catId:'household-insect',name:'Instaakilll Flying Insect',packSizes:['250 ml'],actives:'Aerosol for flies and mosquitoes',useCases:'Living rooms, shops and reception areas'},
  {id:'ph-space',catId:'public-health',name:'Instaakilll VectorPro',packSizes:['1 L'],actives:'Space spray concentrate',useCases:'Corporations, municipalities, hospitals and campuses'},
  {id:'ph-larv',catId:'public-health',name:'Instaakilll PH Larvicide',packSizes:['500 ml','1 L'],actives:'Larvicide for breeding sites',useCases:'Drains, tanks, construction sites'},
];

const DEFAULT_OFFERS = [
  {id:'off-1',productId:'ms-liquid-40',label:'Monsoon Special',discount:15,start:'2025-06-01',end:'2026-08-31'},
];

function loadCategories() {
  const stored = localStorage.getItem('ik_categories');
  if (stored) return JSON.parse(stored);
  if (SERVER_CATEGORIES.length) return SERVER_CATEGORIES;
  return DEFAULT_CATEGORIES;
}

function loadProducts() {
  const stored = localStorage.getItem('ik_products');
  if (stored) return JSON.parse(stored);
  if (SERVER_PRODUCTS.length) return SERVER_PRODUCTS;
  return DEFAULT_PRODUCTS;
}

function loadOffers() {
  const stored = localStorage.getItem('ik_offers');
  if (stored) return JSON.parse(stored);
  if (SERVER_OFFERS.length) return SERVER_OFFERS;
  return DEFAULT_OFFERS;
}

const storedCategories = loadCategories();
const storedProducts = loadProducts();
const storedOffers = loadOffers();

function isOfferActive(o) {
  const today = new Date(); today.setHours(0, 0, 0, 0);
  const end = o.end ? new Date(o.end) : null;
  return !end || end >= today;
}

const CATEGORIES = storedCategories.map(cat => ({
  ...cat,
  products: storedProducts.filter(p => p.catId === cat.id)
}));

const CATEGORY_ICONS = {
  'cockroach-control': '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="M2 12h2"/><path d="m4.93 19.07 1.41-1.41"/><path d="M12 22v-2"/><path d="m17.66 19.07-1.41-1.41"/><path d="M22 12h-2"/><path d="m17.66 4.93-1.41 1.41"/><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/></svg>',
  'mosquito-control': '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2v20"/><path d="M9.5 2v20"/><path d="M2 9.5h20"/><path d="M2 14.5h20"/></svg>',
  'termite-control': '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v10"/><path d="M16 7l-4 4-4-4"/><path d="M4 21h16"/></svg>',
  'household-insect': '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
  'public-health': '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>'
};

function createProductCard(category, product) {
  const sizes = product.packSizes.join(', ');
  const icon = CATEGORY_ICONS[category.id] || CATEGORY_ICONS['household-insect'];

  const activeOffers = storedOffers.filter(o => o.productId === product.id && isOfferActive(o));
  const offerBadge = activeOffers.length > 0
    ? `<div class="offer-pill" style="position: absolute; top: 1rem; right: 1rem; background: #f97316; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 800; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); z-index: 2;">${activeOffers[0].label}</div>`
    : '';

  return `
    <article class="product-card" data-tilt data-product-id="${product.id}" data-category-id="${category.id}" style="position: relative;">
      ${offerBadge}
      <div class="product-header">
        <div class="product-icon-box">${icon}</div>
        <div class="product-badge">${category.name.split(' ')[0]}</div>
      </div>
      <h3 class="product-title">${product.name}</h3>
      <p class="product-description">${product.actives}</p>

      <div class="product-details-grid">
        <div class="detail-item">
          <span class="detail-label">Packs</span>
          <span class="detail-value">${sizes}</span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Best for</span>
          <span class="detail-value">${product.useCases.split(',')[0]}</span>
        </div>
      </div>

      <button type="button" class="product-action-btn" data-order-button data-product-id="${product.id}">
        <span>Inquire Now</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
      </button>
    </article>
  `;
}

function renderCatalog(container) {
  const frag = document.createDocumentFragment();

  CATEGORIES.forEach((cat) => {
    const section = document.createElement('section');
    section.className = 'section';
    section.id = cat.id;
    section.innerHTML = `
      <div class="container">
        <div class="section-header">
          <div>
            <p class="section-eyebrow">${cat.name}</p>
            <h2 class="section-title">${cat.short}</h2>
          </div>
        </div>
        <div class="products-grid" data-products-grid>
          ${cat.products.map((p) => createProductCard(cat, p)).join('')}
        </div>
      </div>
    `;
    frag.appendChild(section);
  });

  container.appendChild(frag);
}

function openOrderModal(product, category) {
  const backdrop = document.querySelector('.modal-backdrop');
  const modal = document.querySelector('.modal');
  const content = document.querySelector('.modal-body');
  if (!backdrop || !modal || !content) return;

  const sizeOptions = product.packSizes
    .map((size) => `<option value="${size}">${size}</option>`)
    .join('');

  content.innerHTML = `
    <div class="modal-header">
      <div>
        <p class="breadcrumb" style="margin-bottom: 0.5rem; font-size: 0.7rem;">Product Inquiry</p>
        <h2 class="modal-title">${product.name}</h2>
      </div>
      <button type="button" class="modal-close" aria-label="Close" data-modal-close>×</button>
    </div>
    <form class="modal-form" data-order-form>
      <div class="field">
        <label for="order-name">Your Name</label>
        <input id="order-name" name="name" placeholder="Enter your full name" required />
      </div>

      <div class="field-grid">
        <div class="field">
          <label for="order-phone">WhatsApp Number</label>
          <input id="order-phone" name="phone" placeholder="e.g. 9876543210" required />
        </div>
        <div class="field">
          <label for="order-size">Selected Pack</label>
          <select id="order-size" name="size">
            ${sizeOptions}
          </select>
        </div>
      </div>

      <div class="field">
        <label for="order-usage">Application Area</label>
        <input id="order-usage" name="usage" placeholder="e.g. Society, Kitchen, Hospital" />
      </div>

      <div class="field">
        <label for="order-notes">Additional Details</label>
        <textarea id="order-notes" name="notes" rows="2" placeholder="Any specific pest issues or requirements?"></textarea>
      </div>

      <button type="submit" class="product-action-btn">
        <span>Send Inquiry via WhatsApp</span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
      </button>
      <p class="hero-note" style="text-align: center; margin-top: 0.5rem;">Secure WhatsApp redirection</p>
    </form>
  `;

  backdrop.style.display = 'flex';
  document.body.style.overflow = 'hidden';

  const closeBtn = modal.querySelector('[data-modal-close]');
  const form = modal.querySelector('[data-order-form]');

  const close = () => {
    backdrop.style.display = 'none';
    document.body.style.overflow = '';
  };

  if (closeBtn) closeBtn.onclick = close;

  backdrop.onclick = (e) => {
    if (e.target === backdrop) close();
  };

  document.onkeydown = (e) => {
    if (e.key === 'Escape') close();
  };

  if (form) {
    form.onsubmit = (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const lines = [
        '*Instaakilll Product Inquiry*',
        '----------------------------',
        `*Product:* ${product.name}`,
        `*Category:* ${category.name}`,
        `*Pack Size:* ${data.get('size') || ''}`,
        data.get('usage') ? `*Application Area:* ${data.get('usage')}` : null,
        '',
        `*Name:* ${data.get('name')}`,
        `*WhatsApp:* ${data.get('phone')}`,
        '',
        data.get('notes') ? `*Notes:* ${data.get('notes')}` : null,
      ].filter(Boolean);

      const text = encodeURIComponent(lines.join('\n'));
      const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${text}`;
      window.open(url, '_blank');
      close();
    };
  }
}

function initProductsPage() {
  mountLayout('products');

  const root = document.getElementById('products-root');
  if (!root) return;

  const container = root.querySelector('[data-products-container]');

  const hasLocalStorageData = localStorage.getItem('ik_products') || localStorage.getItem('ik_categories') || localStorage.getItem('ik_offers');

  if (hasLocalStorageData) {
    if (container) {
      container.innerHTML = '';
      renderCatalog(container);
    }
  }

  const backdrop = document.querySelector('.modal-backdrop');
  const modal = document.querySelector('.modal');
  if (backdrop && modal) {
    backdrop.style.display = 'none';
  }

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-order-button]');
    if (!btn) return;

    const id = btn.getAttribute('data-product-id');
    const category = CATEGORIES.find((c) => c.products.some((p) => p.id === id));
    const product = category && category.products.find((p) => p.id === id);
    if (product && category) {
      openOrderModal(product, category);
    }
  });
}

initProductsPage();
