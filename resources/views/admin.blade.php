<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow" />
  <title>Instaakilll Admin | Nature-inspired Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..700&family=Space+Grotesk:wght@500..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>

<!-- LOGIN -->
<div id="login-screen">
  <div class="login-card">
    <div class="login-logo-box"><i data-lucide="shield-check" style="width:32px;height:32px"></i></div>
    <div class="login-title">Admin Hub</div>
    <div class="login-sub">Welcome back to the Instaakilll portal.</div>
    <div id="login-error" style="background:var(--error);color:white;padding:0.75rem;border-radius:var(--r-sm);margin-bottom:1.5rem;display:none;font-weight:600;font-size:0.85rem">Invalid credentials. Please try again.</div>
    <form id="login-form" style="display:flex;flex-direction:column;gap:1.25rem">
      <div class="field" style="text-align:left"><label>Admin Username</label><input type="text" id="login-user" placeholder="admin" autocomplete="username"></div>
      <div class="field" style="text-align:left"><label>Access Password</label><input type="password" id="login-pass" placeholder="••••••••" autocomplete="current-password"></div>
      <button type="submit" class="btn btn-primary" style="justify-content:center;margin-top:1rem;padding:1rem">Authenticate Access</button>
    </form>
    <p style="font-size:11px;color:var(--muted);margin-top:2rem">Protected by nature-conscious security protocols.</p>
  </div>
</div>

<!-- Sidebar overlay for mobile -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<!-- MAIN SHELL -->
<div class="shell" id="app-shell" style="display:none">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="sidebar-logo-mark"><i data-lucide="leaf"></i></div>
      <div>
        <div class="sidebar-logo-text">Instaakilll</div>
        <div class="sidebar-logo-sub">Central Command</div>
      </div>
    </div>
    <button class="sidebar-collapse-btn" id="sidebar-collapse-btn" title="Collapse sidebar"><i data-lucide="chevron-left" style="width:14px"></i></button>
    <nav class="sidebar-nav">
      <div class="sidebar-section-label">General</div>
      <button class="nav-item active" data-view="dashboard"><i data-lucide="layout-grid" class="icon"></i><span>Dashboard</span></button>
      <div class="sidebar-section-label">Inventory</div>
      <button class="nav-item" data-view="categories"><i data-lucide="layers" class="icon"></i><span>Categories</span></button>
      <button class="nav-item" data-view="products"><i data-lucide="package" class="icon"></i><span>Products</span></button>
      <div class="sidebar-section-label">Promotion</div>
      <button class="nav-item" data-view="offers"><i data-lucide="sparkles" class="icon"></i><span>Offers & Deals</span></button>
      <div class="sidebar-section-label">Service</div>
      <button class="nav-item" data-view="inquiries"><i data-lucide="message-circle" class="icon"></i><span>Inquiries</span></button>
    </nav>
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar">AD</div>
        <div style="flex:1">
          <div style="font-weight:700;color:var(--accent-light);font-size:13px">Lead Admin</div>
          <div style="font-size:11px;color:rgba(255,255,255,0.4)">{{ config('contact.email_admin') }}</div>
        </div>
        <button id="logout-btn" style="color:var(--error);opacity:0.6;transition:0.2s" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6"><i data-lucide="power" style="width:18px"></i></button>
      </div>
    </div>
  </aside>

  <div style="display:flex;flex-direction:column;min-width:0">
    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="hamburger-btn" id="hamburger-btn" aria-label="Toggle sidebar"><i data-lucide="menu" style="width:20px"></i></button>
        <span class="topbar-title" id="topbar-title">Dashboard Overview</span>
      </div>
      <div class="topbar-right">
        <div class="search-bar">
          <i data-lucide="search" class="search-icon"></i>
          <input type="text" id="global-search" placeholder="Search products...">
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost btn-sm"><i data-lucide="external-link" style="width:14px"></i><span class="live-site-label">Live Site</span></a>
      </div>
    </header>

    <!-- Main -->
    <main class="main">

      <!-- ─── DASHBOARD ─── -->
      <div class="view active" id="view-dashboard">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:2.5rem">
          <div>
            <h2 style="font-family:var(--font-heading);font-size:2.2rem;color:var(--primary-dark)">Welcome, Admin 🌿</h2>
            <p style="color:var(--text-secondary)">Your nature-backed catalog is flourishing. Here's the latest stats.</p>
          </div>
          <button class="btn btn-primary" onclick="openView('products');setTimeout(openAddProduct,100)"><i data-lucide="plus-circle"></i>New Product</button>
        </div>
        
        <div class="kpi-grid" id="kpi-grid"></div>

        <div class="chart-grid">
          <div class="chart-card">
            <span class="card-title">Products per Segment</span>
            <div class="chart-wrap"><canvas id="cat-chart"></canvas></div>
          </div>
          <div class="chart-card">
            <span class="card-title">Offer Status</span>
            <div class="chart-wrap"><canvas id="offer-chart"></canvas></div>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:2rem">
          <div class="card">
            <div class="card-header"><span class="card-title">Category Distribution</span></div>
            <div class="card-body" id="dash-cat-list"></div>
          </div>
          <div class="card">
            <div class="card-header"><span class="card-title">Active Promotions</span></div>
            <div class="card-body" id="dash-offers-list"></div>
          </div>
        </div>
      </div>

      <!-- ─── CATEGORIES ─── -->
      <div class="view" id="view-categories">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem">
          <div><h2 style="font-family:var(--font-heading);font-size:1.8rem;color:var(--primary-dark)">Pest Segments</h2><p style="color:var(--text-secondary)">Manage your core product taxonomies.</p></div>
          <button class="btn btn-primary" onclick="openModal('add-category-modal')"><i data-lucide="plus"></i>Add Category</button>
        </div>
        <div class="card">
          <div class="card-header"><span class="card-title" id="cat-count-label">Loading...</span></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Category Identity</th><th>System Slug</th><th>Description</th><th>SKU Count</th><th>Actions</th></tr></thead>
              <tbody id="categories-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ─── PRODUCTS ─── -->
      <div class="view" id="view-products">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem">
          <div><h2 style="font-family:var(--font-heading);font-size:1.8rem;color:var(--primary-dark)">Product Formulations</h2><p style="color:var(--text-secondary)">Manage specifications, actives and packaging.</p></div>
          <button class="btn btn-primary" onclick="openAddProduct()"><i data-lucide="plus"></i>New Formulation</button>
        </div>
        <div class="card">
          <div class="card-header">
            <div style="display:flex;gap:1rem">
              <select id="filter-category" onchange="renderProducts()" style="width:220px;padding:0.5rem 1rem"></select>
              <select id="filter-offer" onchange="renderProducts()" style="width:180px;padding:0.5rem 1rem">
                <option value="">All Stock</option>
                <option value="offer">Active Deals</option>
                <option value="no-offer">Standard Price</option>
              </select>
            </div>
            <span class="card-title" id="products-count-label"></span>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Product Name</th><th>Segment</th><th>Pack Variations</th><th>Active Ingredients</th><th>Promotion</th><th>Actions</th></tr></thead>
              <tbody id="products-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ─── OFFERS ─── -->
      <div class="view" id="view-offers">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem">
          <div><h2 style="font-family:var(--font-heading);font-size:1.8rem;color:var(--primary-dark)">Marketing Campaigns</h2><p style="color:var(--text-secondary)">Drive growth with targeted product offers.</p></div>
          <button class="btn btn-primary" onclick="openModal('add-offer-modal')"><i data-lucide="plus"></i>Create Offer</button>
        </div>
        <div class="card">
          <div class="card-header"><span class="card-title" id="offers-count-label"></span></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Target Product</th><th>Campaign Label</th><th>Benefit</th><th>Validity</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody id="offers-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ─── INQUIRIES ─── -->
      <div class="view" id="view-inquiries">
        <div style="margin-bottom:2rem">
          <h2 style="font-family:var(--font-heading);font-size:1.8rem;color:var(--primary-dark)">Customer Outreach</h2>
          <p style="color:var(--text-secondary)">Direct inquiries from your ecosystem.</p>
        </div>
        <div style="display:flex;gap:1rem;margin-bottom:1.5rem">
          <button class="btn btn-ghost btn-sm active" data-inq-tab="all" onclick="filterInquiries('all',this)">All Inquiries</button>
          <button class="btn btn-ghost btn-sm" data-inq-tab="pending" onclick="filterInquiries('pending',this)">Unresolved</button>
          <button class="btn btn-ghost btn-sm" data-inq-tab="resolved" onclick="filterInquiries('resolved',this)">Fulfilled</button>
        </div>
        <div class="card">
          <div class="table-wrap">
            <table>
              <thead><tr><th>Requester</th><th>Requested Stock</th><th>Pack</th><th>Volume</th><th>Timestamp</th><th>Resolution</th><th>Operations</th></tr></thead>
              <tbody id="inquiries-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- ── MODALS ── -->

<!-- Add / Edit Category -->
<div class="modal-backdrop" id="add-category-modal">
  <div class="modal">
    <div class="modal-head">
      <span class="modal-title" id="cat-modal-title">Define New Segment</span>
      <button onclick="closeModal('add-category-modal')"><i data-lucide="x" style="color:var(--muted)"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-grid" style="grid-template-columns:1fr">
        <input type="hidden" id="edit-cat-id">
        <div class="field"><label>Segment Name</label><input type="text" id="cat-name" placeholder="e.g. Biological Control"></div>
        <div class="field"><label>Core Description</label><textarea id="cat-desc" placeholder="Describe the segment's purpose..."></textarea></div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" onclick="closeModal('add-category-modal')">Discard</button>
      <button class="btn btn-primary" onclick="saveCategory()">Save Segment</button>
    </div>
  </div>
</div>

<!-- Add / Edit Product -->
<div class="modal-backdrop" id="add-product-modal">
  <div class="modal" style="max-width:720px">
    <div class="modal-head">
      <span class="modal-title" id="prod-modal-title">Formulate Product</span>
      <button onclick="closeModal('add-product-modal')"><i data-lucide="x" style="color:var(--muted)"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <input type="hidden" id="edit-prod-id">
        <div class="field span-2"><label>Commercial Name</label><input type="text" id="prod-name" placeholder="e.g. Instaakilll GreenShield Pro"></div>
        <div class="field"><label>Assigned Segment</label><select id="prod-category"></select></div>
        <div class="field"><label>Active Formulations</label><input type="text" id="prod-actives" placeholder="e.g. Organic Pyrethrins 0.5%"></div>
        <div class="field span-2"><label>Application Use-Cases</label><input type="text" id="prod-usecases" placeholder="e.g. Greenhouse and residential perimeter spray"></div>
        <div class="field span-2">
          <label>Packaging Variations</label>
          <div id="pack-sizes-display" style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.75rem"></div>
          <div style="display:flex;gap:0.5rem">
            <input type="text" id="pack-size-input" placeholder="Add variation (e.g. 500ml)" onkeydown="if(event.key==='Enter'){event.preventDefault();addPackSize()}">
            <button class="btn btn-ghost" onclick="addPackSize()" style="padding:0 1rem"><i data-lucide="plus"></i></button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" onclick="closeModal('add-product-modal')">Discard</button>
      <button class="btn btn-primary" onclick="saveProduct()">Authorize Stock</button>
    </div>
  </div>
</div>

<!-- Add / Edit Offer -->
<div class="modal-backdrop" id="add-offer-modal">
  <div class="modal">
    <div class="modal-head">
      <span class="modal-title" id="offer-modal-title">Initialize Promotion</span>
      <button onclick="closeModal('add-offer-modal')"><i data-lucide="x" style="color:var(--muted)"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <input type="hidden" id="edit-offer-id">
        <div class="field span-2"><label>Target Stock Item</label><select id="offer-product"></select></div>
        <div class="field"><label>Campaign Label</label><input type="text" id="offer-label" placeholder="e.g. Seasonal Harvest Sale"></div>
        <div class="field"><label>Benefit %</label><input type="number" id="offer-discount" placeholder="0" min="0" max="100"></div>
        <div class="field"><label>Launch Date</label><input type="date" id="offer-start"></div>
        <div class="field"><label>Expiry Date</label><input type="date" id="offer-end"></div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" onclick="closeModal('add-offer-modal')">Discard</button>
      <button class="btn btn-primary" onclick="saveOffer()">Launch Campaign</button>
    </div>
  </div>
</div>

<!-- Confirm dialog -->
<div class="modal-backdrop" id="confirm-modal">
  <div class="modal" style="max-width:400px;text-align:center">
    <div class="modal-body" style="padding:3rem 2rem">
      <div style="width:64px;height:64px;background:var(--error);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;box-shadow:0 10px 20px rgba(239, 68, 68, 0.2)"><i data-lucide="trash-2"></i></div>
      <h3 style="font-family:var(--font-heading);font-size:1.5rem;margin-bottom:0.5rem" id="confirm-title">Decommission Item?</h3>
      <p style="color:var(--text-secondary);font-size:0.9rem" id="confirm-msg">This will permanently remove the record from the ecosystem.</p>
    </div>
    <div class="modal-foot" style="justify-content:center">
      <button class="btn btn-ghost" onclick="closeModal('confirm-modal')">Retain Item</button>
      <button class="btn btn-primary" id="confirm-ok-btn" style="background:var(--error);box-shadow:0 8px 16px rgba(239, 68, 68, 0.2)">Confirm Deletion</button>
    </div>
  </div>
</div>

<div id="toast-container"></div>

<script>
const API_BASE = '/api';

let token = sessionStorage.getItem('ik_admin_token') || null;

/* ────────────── AUTH ────────────── */
document.getElementById('login-form').addEventListener('submit', async e => {
  e.preventDefault();
  const u = document.getElementById('login-user').value.trim();
  const p = document.getElementById('login-pass').value.trim();

  try {
    const res = await fetch(API_BASE + '/admin/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username: u, password: p }),
    });
    if (!res.ok) {
      document.getElementById('login-error').style.display = 'block';
      return;
    }
    const data = await res.json();
    token = data.token;
    sessionStorage.setItem('ik_admin_token', token);
    document.getElementById('login-screen').style.display = 'none';
    document.getElementById('app-shell').style.display = 'grid';
    lucide.createIcons();
    await loadAll();
    renderAll();
    toast('Access authenticated. Welcome to Command.');
  } catch {
    document.getElementById('login-error').style.display = 'block';
  }
});

document.getElementById('logout-btn').addEventListener('click', () => {
  token = null;
  sessionStorage.removeItem('ik_admin_token');
  document.getElementById('login-screen').style.display = 'flex';
  document.getElementById('app-shell').style.display = 'none';
  toast('Session terminated safely.', 'info');
});

/* ────────────── API HELPERS ────────────── */
function authHeaders() {
  return {
    'Content-Type': 'application/json',
    'Authorization': 'Bearer ' + token,
  };
}

async function apiGet(url) {
  const res = await fetch(API_BASE + url, { headers: authHeaders() });
  if (!res.ok) { toast('Failed to load data', 'error'); return []; }
  return res.json();
}

async function apiPost(url, body) {
  const res = await fetch(API_BASE + url, {
    method: 'POST',
    headers: authHeaders(),
    body: JSON.stringify(body),
  });
  if (!res.ok) { const err = await res.json().catch(() => ({})); toast(err.message || 'Operation failed', 'error'); return null; }
  return res.json();
}

async function apiPut(url, body) {
  const res = await fetch(API_BASE + url, {
    method: 'PUT',
    headers: authHeaders(),
    body: JSON.stringify(body),
  });
  if (!res.ok) { const err = await res.json().catch(() => ({})); toast(err.message || 'Update failed', 'error'); return null; }
  return res.json();
}

async function apiDelete(url) {
  const res = await fetch(API_BASE + url, { method: 'DELETE', headers: authHeaders() });
  if (!res.ok) { toast('Delete failed', 'error'); return false; }
  return true;
}

/* ────────────── DATA STORE ────────────── */
let categories = [];
let products = [];
let offers = [];
let inquiries = JSON.parse(localStorage.getItem('ik_inquiries')) || [];

async function loadAll() {
  const [catData, prodData, offerData] = await Promise.all([
    apiGet('/admin/categories'),
    apiGet('/admin/products'),
    apiGet('/admin/offers'),
  ]);
  categories = catData;
  products = prodData;
  offers = offerData;
}

function getCat(id) { return categories.find(c => String(c.id) === String(id)); }
function getProd(id) { return products.find(p => String(p.id) === String(id)); }
function getOffer(id) { return offers.find(o => String(o.id) === String(id)); }
function isOfferActive(o) {
  const today = new Date(); today.setHours(0, 0, 0, 0);
  const end = o.end_date ? new Date(o.end_date) : null;
  return !end || end >= today;
}
function prodOffersMap() {
  const m = {};
  offers.forEach(o => { if (!m[o.product_id]) m[o.product_id] = []; m[o.product_id].push(o); });
  return m;
}

let currentPackSizes = [];
let editingProductId = null;
let editingCatId = null;
let editingOfferId = null;
let deletePendingFn = null;
let chartInstances = {};

/* ── DOM refs ── */
const sidebar = document.getElementById('sidebar');
const shell = document.getElementById('app-shell');
const overlay = document.getElementById('sidebar-overlay');
const hamburger = document.getElementById('hamburger-btn');
const collapseBtn = document.getElementById('sidebar-collapse-btn');

/* ────────────── HELPERS ────────────── */
function slugify(s) { return s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); }

/* ────────────── VIEWS ────────────── */
function openView(name) {
  document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
  document.getElementById('view-' + name).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n => {
    n.classList.toggle('active', n.dataset.view === name);
  });
  const titles = { dashboard: 'Dashboard Overview', categories: 'Pest Segments', products: 'Formulation Catalog', offers: 'Campaign Management', inquiries: 'Customer Outreach' };
  document.getElementById('topbar-title').textContent = titles[name] || name;
  if (name === 'dashboard') renderDashboard();
  if (name === 'categories') renderCategories();
  if (name === 'products') renderProducts();
  if (name === 'offers') renderOffers();
  if (name === 'inquiries') renderInquiries('all');
}
document.querySelectorAll('.nav-item[data-view]').forEach(btn => {
  btn.addEventListener('click', () => {
    openView(btn.dataset.view);
    if (window.innerWidth <= 1024) {
      sidebar.classList.remove('open');
      overlay.classList.remove('active');
    }
  });
});

/* ────────────── MODALS ────────────── */
function openModal(id) { document.getElementById(id).classList.add('open'); lucide.createIcons(); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-backdrop').forEach(b => {
  b.addEventListener('click', e => { if (e.target === b) b.classList.remove('open'); });
});

/* ────────────── TOAST ────────────── */
function toast(msg, type = 'success') {
  const c = document.getElementById('toast-container');
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle' : (type === 'error' ? 'alert-octagon' : 'info')}" style="width:18px"></i><span>${msg}</span>`;
  c.appendChild(t);
  lucide.createIcons();
  setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateX(30px)'; setTimeout(() => t.remove(), 400); }, 3000);
}

/* ────────────── CONFIRM ────────────── */
function confirmDelete(title, msg, fn) {
  document.getElementById('confirm-title').textContent = title;
  document.getElementById('confirm-msg').textContent = msg;
  deletePendingFn = fn;
  openModal('confirm-modal');
}
document.getElementById('confirm-ok-btn').addEventListener('click', () => {
  if (deletePendingFn) { deletePendingFn(); deletePendingFn = null; }
  closeModal('confirm-modal');
});

/* ────────────── DASHBOARD ────────────── */
function renderDashboard() {
  const kpiGrid = document.getElementById('kpi-grid');
  const activeOffers = offers.filter(isOfferActive);
  kpiGrid.innerHTML = `
    <div class="kpi-card"><div class="kpi-label">Ecosystem Segments</div><div class="kpi-value">${categories.length}</div><div class="kpi-note"><i data-lucide="layers" style="width:12px"></i>Active Taxonomies</div></div>
    <div class="kpi-card"><div class="kpi-label">Authorized SKUs</div><div class="kpi-value">${products.length}</div><div class="kpi-note"><i data-lucide="package" style="width:12px"></i>Formulated Stock</div></div>
    <div class="kpi-card"><div class="kpi-label">Market Campaigns</div><div class="kpi-value">${activeOffers.length}</div><div class="kpi-note"><i data-lucide="sparkles" style="width:12px"></i>Running Deals</div></div>
    <div class="kpi-card"><div class="kpi-label">Customer Queries</div><div class="kpi-value">${inquiries.length}</div><div class="kpi-note"><span class="kpi-dot" style="background:var(--warning)"></span>${inquiries.filter(i => i.status === 'pending').length} Unattended</div></div>
  `;
  const catList = document.getElementById('dash-cat-list');
  catList.innerHTML = categories.map(c => {
    const count = products.filter(p => String(p.category_id) === String(c.id)).length;
    return `<div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 0;border-bottom:1px solid var(--divider)">
      <span style="font-weight:600;color:var(--primary-dark)">${c.name}</span>
      <span class="badge badge-muted">${count} items</span>
    </div>`;
  }).join('') || '<div class="empty"><p>No segments formulated yet.</p></div>';
  const offerList = document.getElementById('dash-offers-list');
  offerList.innerHTML = activeOffers.length ? activeOffers.map(o => {
    const prod = getProd(o.product_id);
    return `<div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 0;border-bottom:1px solid var(--divider)">
      <span style="font-size:13px">${prod ? prod.name : 'Unknown SKU'}</span>
      <span class="badge badge-orange">${o.label}</span>
    </div>`;
  }).join('') : '<p style="text-align:center;color:var(--muted);padding:2rem">No campaigns active today.</p>';
  lucide.createIcons();
}

/* ────────────── CATEGORIES ────────────── */
function renderCategories() {
  const tbody = document.getElementById('categories-tbody');
  document.getElementById('cat-count-label').textContent = `${categories.length} segments identified`;
  tbody.innerHTML = categories.map(c => {
    const count = products.filter(p => String(p.category_id) === String(c.id)).length;
    return `<tr>
      <td style="font-weight:700;color:var(--primary-dark)">${c.name}</td>
      <td><code style="font-size:11px;background:var(--primary-hi);color:var(--primary);padding:0.25rem 0.5rem;border-radius:6px">${c.slug}</code></td>
      <td style="max-width:300px;white-space:normal;color:var(--text-secondary);font-size:0.85rem">${c.short || '—'}</td>
      <td><span class="badge badge-muted">${count} Stock Items</span></td>
      <td><div class="row-actions">
        <button class="btn btn-ghost btn-sm btn-icon" onclick="editCategory('${c.id}')"><i data-lucide="edit-3" style="width:14px"></i></button>
        <button class="btn btn-ghost btn-sm btn-icon" onclick="deleteCategoryConfirm('${c.id}')" style="color:var(--error);background:var(--error-hi)"><i data-lucide="trash-2" style="width:14px"></i></button>
      </div></td>
    </tr>`;
  }).join('') || `<tr><td colspan="5"><div style="text-align:center;padding:4rem;color:var(--muted)">No ecosystem segments found.</div></td></tr>`;
  lucide.createIcons();
}
function editCategory(id) {
  const c = getCat(id);
  if (!c) return;
  editingCatId = id;
  document.getElementById('cat-modal-title').textContent = 'Modify Segment';
  document.getElementById('edit-cat-id').value = id;
  document.getElementById('cat-name').value = c.name;
  document.getElementById('cat-desc').value = c.short || '';
  openModal('add-category-modal');
}
async function saveCategory() {
  const name = document.getElementById('cat-name').value.trim();
  const short = document.getElementById('cat-desc').value.trim();
  if (!name) { toast('Identification required.', 'error'); return; }
  if (editingCatId) {
    const result = await apiPut('/admin/categories/' + editingCatId, { name, short });
    if (!result) return;
    Object.assign(getCat(editingCatId), result);
    toast('Segment record updated.');
  } else {
    const result = await apiPost('/admin/categories', { name, short });
    if (!result) return;
    categories.push(result);
    toast('New segment initialized.');
  }
  editingCatId = null;
  closeModal('add-category-modal');
  renderCategories(); renderDashboard(); populateCategorySelects();
}
function deleteCategoryConfirm(id) {
  const c = getCat(id);
  const count = products.filter(p => String(p.category_id) === String(id)).length;
  confirmDelete('Decommission Segment?', `"${c.name}" and its ${count} dependent SKUs will be removed.`, async () => {
    const ok = await apiDelete('/admin/categories/' + id);
    if (!ok) return;
    products = products.filter(p => String(p.category_id) !== String(id));
    categories = categories.filter(c => String(c.id) !== String(id));
    toast('Segment and related stock purged.');
    renderCategories(); renderDashboard(); populateCategorySelects();
  });
}

/* ────────────── PACK SIZES ────────────── */
function renderPackSizes() {
  const el = document.getElementById('pack-sizes-display');
  el.innerHTML = currentPackSizes.map((s, i) => `
    <span class="pack-tag">${s}<button onclick="removePackSize(${i})" tabindex="-1" style="color:var(--primary);opacity:0.6;margin-left:0.25rem"><i data-lucide="x-circle" style="width:14px"></i></button></span>
  `).join('');
  lucide.createIcons();
}
function addPackSize() {
  const inp = document.getElementById('pack-size-input');
  const v = inp.value.trim();
  if (!v) return;
  if (!currentPackSizes.includes(v)) { currentPackSizes.push(v); renderPackSizes(); }
  inp.value = '';
}
function removePackSize(i) { currentPackSizes.splice(i, 1); renderPackSizes(); }

/* ────────────── PRODUCTS ────────────── */
function populateCategorySelects() {
  const catFilter = document.getElementById('filter-category');
  const prodCat = document.getElementById('prod-category');
  const offerProd = document.getElementById('offer-product');
  const val = catFilter.value;
  catFilter.innerHTML = '<option value="">All Segments</option>' + categories.map(c => `<option value="${c.id}"${String(c.id) === val ? ' selected' : ''}>${c.name}</option>`).join('');
  prodCat.innerHTML = categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
  offerProd.innerHTML = products.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
}
function renderProducts() {
  const catFilter = document.getElementById('filter-category').value;
  const offerFilter = document.getElementById('filter-offer').value;
  const om = prodOffersMap();
  let list = products;
  if (catFilter) list = list.filter(p => String(p.category_id) === String(catFilter));
  if (offerFilter === 'offer') list = list.filter(p => om[p.id] && om[p.id].some(isOfferActive));
  if (offerFilter === 'no-offer') list = list.filter(p => !om[p.id] || !om[p.id].some(isOfferActive));
  document.getElementById('products-count-label').textContent = `${list.length} Formulations Active`;
  const tbody = document.getElementById('products-tbody');
  tbody.innerHTML = list.map(p => {
    const cat = getCat(p.category_id);
    const activeOff = om[p.id]?.filter(isOfferActive) || [];
    const offerCell = activeOff.length ? activeOff.map(o => `<span class="badge badge-orange">${o.label}</span>`).join(' ') : '<span style="color:var(--faint);font-size:11px">STANDARD PRICE</span>';
    const sizes = p.pack_sizes ? (Array.isArray(p.pack_sizes) ? p.pack_sizes.join(' · ') : p.pack_sizes) : '';
    return `<tr>
      <td style="font-weight:700;color:var(--primary-dark)">${p.name}</td>
      <td><span class="badge badge-muted">${cat ? cat.name : 'Unknown'}</span></td>
      <td style="font-size:0.85rem;color:var(--text-secondary)">${sizes}</td>
      <td style="max-width:200px;white-space:normal;font-size:0.85rem;color:var(--muted)">${p.actives || ''}</td>
      <td>${offerCell}</td>
      <td><div class="row-actions">
        <button class="btn btn-ghost btn-sm btn-icon" onclick="editProduct('${p.id}')"><i data-lucide="edit-3" style="width:14px"></i></button>
        <button class="btn btn-ghost btn-sm btn-icon" onclick="deleteProductConfirm('${p.id}')" style="color:var(--error);background:var(--error-hi)"><i data-lucide="trash-2" style="width:14px"></i></button>
      </div></td>
    </tr>`;
  }).join('') || `<tr><td colspan="6" style="text-align:center;padding:4rem;color:var(--muted)">No formulations detected in this segment.</td></tr>`;
  lucide.createIcons();
}
function openAddProduct() {
  editingProductId = null;
  currentPackSizes = [];
  document.getElementById('prod-modal-title').textContent = 'New Formulation';
  document.getElementById('edit-prod-id').value = '';
  document.getElementById('prod-name').value = '';
  document.getElementById('prod-actives').value = '';
  document.getElementById('prod-usecases').value = '';
  renderPackSizes();
  populateCategorySelects();
  openModal('add-product-modal');
}
function editProduct(id) {
  const p = getProd(id);
  if (!p) return;
  editingProductId = id;
  currentPackSizes = p.pack_sizes ? [...p.pack_sizes] : [];
  document.getElementById('prod-modal-title').textContent = 'Refine Formulation';
  document.getElementById('edit-prod-id').value = id;
  document.getElementById('prod-name').value = p.name;
  document.getElementById('prod-actives').value = p.actives || '';
  document.getElementById('prod-usecases').value = p.use_cases || '';
  populateCategorySelects();
  document.getElementById('prod-category').value = p.category_id;
  renderPackSizes();
  openModal('add-product-modal');
}
async function saveProduct() {
  const name = document.getElementById('prod-name').value.trim();
  const category_id = document.getElementById('prod-category').value;
  const actives = document.getElementById('prod-actives').value.trim();
  const use_cases = document.getElementById('prod-usecases').value.trim();
  if (!name || !category_id) { toast('Incomplete data.', 'error'); return; }
  if (currentPackSizes.length === 0) { toast('Define at least one pack size.', 'error'); return; }
  const body = { name, category_id, actives, use_cases, pack_sizes: [...currentPackSizes] };
  if (editingProductId) {
    const result = await apiPut('/admin/products/' + editingProductId, body);
    if (!result) return;
    Object.assign(getProd(editingProductId), result);
    toast('Formulation specifications updated.');
  } else {
    const result = await apiPost('/admin/products', body);
    if (!result) return;
    products.push(result);
    toast('New SKU authorized and added.');
  }
  editingProductId = null;
  closeModal('add-product-modal');
  renderProducts(); renderDashboard(); populateCategorySelects();
}
function deleteProductConfirm(id) {
  const p = getProd(id);
  confirmDelete('Decommission Stock SKU?', `"${p.name}" will be removed from catalog.`, async () => {
    const ok = await apiDelete('/admin/products/' + id);
    if (!ok) return;
    products = products.filter(pr => String(pr.id) !== String(id));
    offers = offers.filter(o => String(o.product_id) !== String(id));
    toast('Product record purged.');
    renderProducts(); renderDashboard(); populateCategorySelects();
  });
}

/* ────────────── OFFERS ────────────── */
function renderOffers() {
  const tbody = document.getElementById('offers-tbody');
  document.getElementById('offers-count-label').textContent = `${offers.length} active campaigns`;
  tbody.innerHTML = offers.map(o => {
    const prod = getProd(o.product_id);
    const active = isOfferActive(o);
    return `<tr>
      <td style="font-weight:700;color:var(--primary-dark)">${prod ? prod.name : 'Unknown SKU'}</td>
      <td><span class="badge badge-orange">${o.label}</span></td>
      <td><strong style="color:var(--primary)">${o.discount_percent}% Benefit</strong></td>
      <td style="font-size:0.85rem;color:var(--muted)">Until ${o.end_date || 'Infinity'}</td>
      <td>${active ? `<span class="badge badge-green">LIVE</span>` : `<span class="badge badge-muted">CONCLUDED</span>`}</td>
      <td><div class="row-actions">
        <button class="btn btn-ghost btn-sm btn-icon" onclick="editOffer('${o.id}')"><i data-lucide="edit-3" style="width:14px"></i></button>
        <button class="btn btn-ghost btn-sm btn-icon" onclick="deleteOfferConfirm('${o.id}')" style="color:var(--error);background:var(--error-hi)"><i data-lucide="trash-2" style="width:14px"></i></button>
      </div></td>
    </tr>`;
  }).join('') || `<tr><td colspan="6" style="text-align:center;padding:4rem;color:var(--muted)">No marketing campaigns currently active.</td></tr>`;
  lucide.createIcons();
}
function editOffer(id) {
  const o = getOffer(id);
  if (!o) return;
  editingOfferId = id;
  populateCategorySelects();
  document.getElementById('offer-modal-title').textContent = 'Modify Campaign';
  document.getElementById('offer-product').value = o.product_id;
  document.getElementById('offer-label').value = o.label;
  document.getElementById('offer-discount').value = o.discount_percent || '';
  document.getElementById('offer-start').value = o.start_date || '';
  document.getElementById('offer-end').value = o.end_date || '';
  openModal('add-offer-modal');
}
async function saveOffer() {
  const product_id = document.getElementById('offer-product').value;
  const label = document.getElementById('offer-label').value.trim();
  const discount_percent = parseInt(document.getElementById('offer-discount').value) || 0;
  const start_date = document.getElementById('offer-start').value || null;
  const end_date = document.getElementById('offer-end').value || null;
  if (!product_id || !label) { toast('Campaign identity required.', 'error'); return; }
  const body = { product_id, label, discount_percent, start_date, end_date };
  if (editingOfferId) {
    const result = await apiPut('/admin/offers/' + editingOfferId, body);
    if (!result) return;
    Object.assign(getOffer(editingOfferId), result);
    toast('Campaign parameters updated.');
  } else {
    const result = await apiPost('/admin/offers', body);
    if (!result) return;
    offers.push(result);
    toast('Campaign launched successfully.');
  }
  editingOfferId = null;
  closeModal('add-offer-modal');
  renderOffers(); renderProducts(); renderDashboard();
}
function deleteOfferConfirm(id) {
  const o = getOffer(id);
  confirmDelete('Terminate Campaign?', `"${o.label}" will be withdrawn immediately.`, async () => {
    const ok = await apiDelete('/admin/offers/' + id);
    if (!ok) return;
    offers = offers.filter(of => String(of.id) !== String(id));
    toast('Campaign withdrawn.');
    renderOffers(); renderDashboard();
  });
}

/* ────────────── INQUIRIES ────────────── */
let currentInqTab = 'all';
function renderInquiries(tab) {
  currentInqTab = tab;
  const list = tab === 'all' ? inquiries : inquiries.filter(i => i.status === tab);
  const tbody = document.getElementById('inquiries-tbody');
  tbody.innerHTML = list.map(i => {
    const prod = products.find(p => p.name && i.productId && p.name.toLowerCase().includes(i.productId.toLowerCase()));
    const status = i.status === 'resolved'
      ? `<span class="badge badge-green">FULFILLED</span>`
      : `<span class="badge badge-orange">PENDING</span>`;
    const toggle = i.status === 'pending'
      ? `<button class="btn btn-ghost btn-sm" onclick="resolveInquiry('${i.id}')">Mark Fulfilled</button>`
      : `<button class="btn btn-ghost btn-sm" onclick="reopenInquiry('${i.id}')">Reopen</button>`;
    return `<tr>
      <td><div style="font-weight:700;color:var(--primary-dark)">${i.customer}</div><div style="font-size:11px;color:var(--muted)">${i.phone}</div></td>
      <td style="font-weight:600">${prod ? prod.name : i.productId}</td>
      <td><span class="badge badge-muted">${i.size || '—'}</span></td>
      <td><strong>${i.qty || '—'}</strong></td>
      <td style="font-size:0.85rem;color:var(--muted)">${i.date}</td>
      <td>${status}</td>
      <td>${toggle}</td>
    </tr>`;
  }).join('') || `<tr><td colspan="7" style="text-align:center;padding:4rem;color:var(--muted)">No customer inquiries recorded in this filter.</td></tr>`;
  lucide.createIcons();
}
function filterInquiries(tab, btn) {
  document.querySelectorAll('[data-inq-tab]').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  renderInquiries(tab);
}
function resolveInquiry(id) { inquiries.find(i => i.id === id).status = 'resolved'; localStorage.setItem('ik_inquiries', JSON.stringify(inquiries)); renderInquiries(currentInqTab); renderDashboard(); toast('Query fulfilled.'); }
function reopenInquiry(id) { inquiries.find(i => i.id === id).status = 'pending'; localStorage.setItem('ik_inquiries', JSON.stringify(inquiries)); renderInquiries(currentInqTab); renderDashboard(); toast('Query reopened for attention.'); }

/* ────────────── SIDEBAR TOGGLE ────────────── */
hamburger.addEventListener('click', () => {
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
});

overlay.addEventListener('click', () => {
  sidebar.classList.remove('open');
  overlay.classList.remove('active');
});

collapseBtn.addEventListener('click', () => {
  shell.classList.toggle('sidebar-collapsed');
  const icon = collapseBtn.querySelector('i');
  icon.setAttribute('data-lucide', shell.classList.contains('sidebar-collapsed') ? 'chevron-right' : 'chevron-left');
  lucide.createIcons();
  setTimeout(() => window.dispatchEvent(new Event('resize')), 400);
});

/* ────────────── TABLE SCROLL DETECTION ────────────── */
function checkTableScroll() {
  document.querySelectorAll('.table-wrap').forEach(w => {
    if (w.scrollWidth > w.clientWidth) w.classList.add('can-scroll');
    else w.classList.remove('can-scroll');
  });
}
window.addEventListener('resize', checkTableScroll);

/* ────────────── CHARTS ────────────── */
function destroyCharts() {
  Object.values(chartInstances).forEach(c => { if (c) c.destroy() });
  chartInstances = {};
}

function renderCharts() {
  destroyCharts();
  if (!categories.length && !products.length && !offers.length) return;

  const CHART_COLORS = ['#14b8a6','#0d9488','#0f766e','#115e59','#134e4a','#042f2e','#5eead4','#2dd4bf','#99f6e4'];

  // Category distribution doughnut
  const catCtx = document.getElementById('cat-chart')?.getContext('2d');
  if (catCtx && categories.length) {
    const catLabels = categories.map(c => c.name);
    const catData = categories.map(c => products.filter(p => String(p.category_id) === String(c.id)).length);
    chartInstances.cat = new Chart(catCtx, {
      type: 'doughnut',
      data: {
        labels: catLabels,
        datasets: [{
          data: catData,
          backgroundColor: CHART_COLORS.slice(0, catLabels.length),
          borderWidth: 0,
          hoverOffset: 8,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '65%',
        plugins: {
          legend: {
            position: 'right',
            labels: { font: { family: 'Inter', size: 11 }, padding: 12, usePointStyle: true, pointStyle: 'circle', color: '#475569' }
          }
        },
        animation: { animateRotate: true, duration: 1000 }
      }
    });
  }

  // Offer status chart
  const offerCtx = document.getElementById('offer-chart')?.getContext('2d');
  if (offerCtx) {
    const active = offers.filter(o => {
      const today = new Date(); today.setHours(0,0,0,0);
      const end = o.end_date ? new Date(o.end_date) : null;
      return !end || end >= today;
    }).length;
    const concluded = offers.length - active;
    chartInstances.offer = new Chart(offerCtx, {
      type: 'doughnut',
      data: {
        labels: ['Active Live', 'Concluded'],
        datasets: [{
          data: [active, concluded],
          backgroundColor: ['#14b8a6', '#e2e8f0'],
          borderWidth: 0,
          hoverOffset: 8,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '65%',
        plugins: {
          legend: {
            position: 'right',
            labels: { font: { family: 'Inter', size: 11 }, padding: 12, usePointStyle: true, pointStyle: 'circle', color: '#475569' }
          }
        },
        animation: { animateRotate: true, duration: 1000 }
      }
    });
  }
}

function renderAll() {
  populateCategorySelects();
  renderDashboard();
  renderCharts();
  checkTableScroll();
}

/* ────────────── GLOBAL SEARCH ────────────── */
document.getElementById('global-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase().trim();
  if (!q) return;
  const match = products.find(p => p.name.toLowerCase().includes(q));
  if (match) { openView('products'); renderProducts(); }
});

/* ────────────── INIT ────────────── */
lucide.createIcons();
if (token) {
  document.getElementById('login-screen').style.display = 'none';
  document.getElementById('app-shell').style.display = 'grid';
  loadAll().then(() => { renderAll(); lucide.createIcons(); });
}
</script>
</body>
</html>
