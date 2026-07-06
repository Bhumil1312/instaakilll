import { renderHeader, renderFooter, renderStickyCtas } from './components/layout.js';

function detectActivePage() {
  const path = window.location.pathname;
  if (path.endsWith('about.html')) return 'about';
  if (path.endsWith('products.html')) return 'products';
  if (path.endsWith('contact.html')) return 'contact';
  return 'home';
}

function initNavToggle() {
  const navMenu = document.querySelector('.nav-menu');
  const toggle = document.querySelector('[data-nav-toggle]');
  const header = document.querySelector('header');
  if (!navMenu || !toggle || !header) return;

  toggle.addEventListener('click', () => {
    const isOpen = navMenu.classList.toggle('is-open');
    toggle.classList.toggle('is-open', isOpen);
    header.classList.toggle('nav-open', isOpen);
  });
}

function initScrolledHeader() {
  const header = document.querySelector('header');
  if (!header) return;

  const onScroll = () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

function initTiltCards() {
  const cards = document.querySelectorAll('[data-tilt]');
  const maxTilt = 6;

  cards.forEach((card) => {
    card.addEventListener('pointermove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const px = x / rect.width - 0.5;
      const py = y / rect.height - 0.5;
      const rx = -py * maxTilt;
      const ry = px * maxTilt;

      card.style.setProperty('--tilt-x', `${rx}deg`);
      card.style.setProperty('--tilt-y', `${ry}deg`);
      card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
      card.classList.add('is-tilting');
    });

    card.addEventListener('pointerleave', () => {
      card.style.setProperty('--tilt-x', '0deg');
      card.style.setProperty('--tilt-y', '0deg');
      card.style.transform = '';
      card.classList.remove('is-tilting');
    });
  });
}

function initScrollReveal() {
  const revealElements = document.querySelectorAll('.section, .usp-card, .vm-card, .product-card, .blog-card, .contact-card, .catalog-strip, .hero-copy, .hero-scene, .page-hero, .customers-row');

  if (!revealElements.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('reveal-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: '0px 0px -40px 0px',
    }
  );

  revealElements.forEach((el, index) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = `opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1) ${index * 0.02}s, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1) ${index * 0.02}s`;
    observer.observe(el);
  });

  // Add reveal-visible style handler
  const style = document.createElement('style');
  style.textContent = `
    .reveal-visible {
      opacity: 1 !important;
      transform: translateY(0) !important;
    }
  `;
  document.head.appendChild(style);
}

function initSmoothCountUp() {
  const metaValues = document.querySelectorAll('.hero-meta-value');
  metaValues.forEach((el) => {
    const text = el.textContent;
    const match = text.match(/(\d+)/);
    if (match) {
      const target = parseInt(match[0], 10);
      const prefix = text.substring(0, text.indexOf(match[0]));
      const suffix = text.substring(text.indexOf(match[0]) + match[0].length);
      let current = 0;
      const duration = 1500;
      const start = performance.now();

      function animate(now) {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        current = Math.round(eased * target);
        el.textContent = prefix + current + suffix;
        if (progress < 1) requestAnimationFrame(animate);
      }

      requestAnimationFrame(animate);
    }
  });
}

function initParticles() {
  const hero = document.querySelector('.hero');
  if (!hero) return;

  const canvas = document.createElement('canvas');
  canvas.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;';
  hero.prepend(canvas);

  const ctx = canvas.getContext('2d');
  let particles = [];
  let animId;

  function resize() {
    canvas.width = hero.offsetWidth;
    canvas.height = hero.offsetHeight;
  }

  function createParticle() {
    return {
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      vx: (Math.random() - 0.5) * 0.3,
      vy: (Math.random() - 0.5) * 0.3,
      size: Math.random() * 1.5 + 0.5,
      opacity: Math.random() * 0.3 + 0.1,
      life: Math.random() * 200 + 100,
    };
  }

  function init() {
    resize();
    particles = Array.from({ length: 40 }, createParticle);
  }

  function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach((p, i) => {
      p.x += p.vx;
      p.y += p.vy;
      p.life--;

      if (p.life <= 0 || p.x < 0 || p.x > canvas.width || p.y < 0 || p.y > canvas.height) {
        particles[i] = createParticle();
      }

      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(58, 125, 52, ${p.opacity})`;
      ctx.fill();
    });

    // Draw connections between close particles
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 120) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(58, 125, 52, ${0.08 * (1 - dist / 120)})`;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }
    }

    animId = requestAnimationFrame(draw);
  }

  init();
  draw();

  window.addEventListener('resize', () => {
    resize();
  });
}

function initHeroCarousel() {
  const root = document.querySelector('[data-hero-carousel]');
  if (!root) return;

  const dotsContainer = document.querySelector('.hero-dots');
  if (!dotsContainer) return;

  // Load from localStorage for dynamic updates
  const storedProducts = JSON.parse(localStorage.getItem('ik_products')) || [];

  const defaultSlides = [
    {
      theme: 'roach',
      product: 'Instaakilll CR 40',
      pest: 'Cockroach control · kitchen, drains, cracks & crevices',
      pack: '40 ml, 100 ml',
      use: 'Professional & residential gel / spray programs',
      tags: ['Fast knock-down', 'Low odour', 'Stain-conscious'],
      ctaHref: 'products.html#cockroach-control',
      ctaLabel: 'View cockroach products',
    },
    {
      theme: 'mosquito',
      product: 'Instaakilll MOS concentrate',
      pest: 'Mosquito control · indoor & outdoor surfaces',
      pack: '500 ml, 1 L',
      use: 'ULV and hand sprayer applications',
      tags: ['Residual film', 'Vector-control ready', 'Flexible dilution'],
      ctaHref: 'products.html#mosquito-control',
      ctaLabel: 'View mosquito products',
    },
    {
      theme: 'lizard',
      product: 'Instaakilll LZ barrier',
      pest: 'Lizard control · wall and ceiling perimeter',
      pack: '250 ml, 500 ml',
      use: 'Perimeter band treatment',
      tags: ['Repellent zone', 'Non-staining', 'Easy re-coating'],
      ctaHref: 'products.html#household-insect',
      ctaLabel: 'View household insect products',
    },
    {
      theme: 'crawling',
      product: 'Instaakilll MAX floor spray',
      pest: 'Ants & crawling insects · floors & skirting',
      pack: '500 ml trigger, 1 L refill',
      use: 'Routine maintenance spray',
      tags: ['Everyday use', 'Fresh fragrance', 'Fast drying'],
      ctaHref: 'products.html#household-insect',
      ctaLabel: 'View crawling insect products',
    },
    {
      theme: 'vector',
      product: 'Instaakilll PH public health line',
      pest: 'Vector control · municipal & institutional programs',
      pack: 'Bulk packs',
      use: 'Fogging & large-area treatment',
      tags: ['Program based', 'Technical support', 'Documentation ready'],
      ctaHref: 'products.html#public-health',
      ctaLabel: 'View public health range',
    },
  ];

  // If we have stored products, incorporate the newest ones
  let slides = [...defaultSlides];
  if (storedProducts.length > 0) {
    const newProducts = [...storedProducts].reverse().slice(0, 3);
    const mappedNew = newProducts.map((p, i) => ({
      theme: ['roach', 'mosquito', 'vector'][i % 3],
      product: p.name,
      pest: p.useCases || 'Professional grade formulation',
      pack: p.packSizes.join(', '),
      use: p.actives,
      tags: ['New Formulation', 'Authorized SKU'],
      ctaHref: `products.html#${p.catId}`,
      ctaLabel: 'View in catalog',
    }));
    slides = [...mappedNew, ...defaultSlides].slice(0, 5);
  }

  // Inject initial cards
  root.innerHTML = slides.map((slide, i) => `
    <article class="spotlight-illustration" data-card-theme="${slide.theme}" data-index="${i}">
      <div class="spotlight-content">
        <p class="spotlight-eyebrow">Targeted Solutions</p>
        <h3 class="spotlight-title">${slide.product}</h3>
        <p class="spotlight-pest">${slide.pest}</p>
        <ul class="spotlight-tags">
          ${slide.tags.map(tag => `<li>${tag}</li>`).join('')}
        </ul>
        <div class="spotlight-meta">
          <span class="spotlight-pack">${slide.pack}</span>
          <span class="spotlight-use">${slide.use}</span>
        </div>
        <a href="${slide.ctaHref}" class="spotlight-cta">${slide.ctaLabel}</a>
      </div>
    </article>
  `).join('');

  // Inject dots
  dotsContainer.innerHTML = slides.map((_, i) => `
    <button class="dot ${i === 0 ? 'is-active' : ''}" data-hero-dot="${i}" aria-label="Go to slide ${i + 1}"></button>
  `).join('');

  const cards = root.querySelectorAll('.spotlight-illustration');
  const dots = dotsContainer.querySelectorAll('.dot');
  let current = 0;
  let timer;

  function update() {
    cards.forEach((card, i) => {
      card.classList.remove('card-active', 'card-prev', 'card-next', 'card-hidden');
      
      const diff = (i - current + slides.length) % slides.length;
      
      if (diff === 0) {
        card.classList.add('card-active');
        root.setAttribute('data-theme', slides[i].theme);
      } else if (diff === 1 || (current === slides.length - 1 && i === 0)) {
        card.classList.add('card-next');
      } else if (diff === slides.length - 1 || (current === 0 && i === slides.length - 1)) {
        card.classList.add('card-prev');
      } else {
        card.classList.add('card-hidden');
      }
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
    });
  }

  function next() {
    current = (current + 1) % slides.length;
    update();
  }

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      clearInterval(timer);
      current = i;
      update();
      timer = setInterval(next, 6000);
    });
  });

  update();
  timer = setInterval(next, 6000);
}

function initHeroBlobs() {
  const container = document.querySelector('.hero-modern-bg');
  if (!container) return;

  const blobs = container.querySelectorAll('.blob');
  
  window.addEventListener('mousemove', (e) => {
    const { clientX, clientY } = e;
    const x = (clientX / window.innerWidth - 0.5) * 40;
    const y = (clientY / window.innerHeight - 0.5) * 40;

    blobs.forEach((blob, i) => {
      const speed = (i + 1) * 0.5;
      blob.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
    });
  });
}

function initAboutCarousel() {
  const root = document.querySelector('[data-about-carousel]');
  if (!root) return;

  const slides = [
    { label: 'Quality First', icon: '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>' },
    { label: 'Tech Driven', icon: '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>' },
    { label: 'Safety Focus', icon: '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>' },
    { label: 'Reliable Supply', icon: '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polyline points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>' }
  ];

  root.innerHTML = slides.map((slide, i) => `
    <div class="modern-badge" data-index="${i}">
      ${slide.icon}
      <span>${slide.label}</span>
    </div>
  `).join('');

  const badges = root.querySelectorAll('.modern-badge');
  let current = 0;

  function update() {
    badges.forEach((badge, i) => {
      badge.classList.remove('badge-active', 'badge-prev', 'badge-next', 'badge-hidden');
      const diff = (i - current + slides.length) % slides.length;
      if (diff === 0) badge.classList.add('badge-active');
      else if (diff === 1) badge.classList.add('badge-next');
      else if (diff === slides.length - 1) badge.classList.add('badge-prev');
      else badge.classList.add('badge-hidden');
    });
  }

  function next() {
    current = (current + 1) % slides.length;
    update();
  }

  update();
  setInterval(next, 4000);
}

export function mountLayout(activePage) {
  const headerRoot = document.getElementById('site-header');
  const footerRoot = document.getElementById('site-footer');
  const ctaRoot = document.getElementById('sticky-ctas-root');

  const page = activePage || detectActivePage();

  // Only render if empty. In Laravel, Blade will pre-populate these.
  if (headerRoot && !headerRoot.children.length) headerRoot.innerHTML = renderHeader(page);
  if (footerRoot && !footerRoot.children.length) footerRoot.innerHTML = renderFooter();
  if (ctaRoot && !ctaRoot.children.length) ctaRoot.innerHTML = renderStickyCtas();

  initNavToggle();
  initScrolledHeader();
  initTiltCards();
  initHeroCarousel();
  initAboutCarousel();
  initSmoothCountUp();
  initHeroBlobs();

  // Delay scroll reveal to run after DOM render
  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      initScrollReveal();
    });
  });
}

if (document.currentScript && document.currentScript.dataset.autoMount === 'true') {
  mountLayout();
}