const dialog = document.querySelector('#quote');
const form = dialog.querySelector('form');
const lines = form.querySelector('.order-lines');
const review = dialog.querySelector('.review');
const assembling = dialog.querySelector('.assembling');
const heading = dialog.querySelector('h2');
const lineTemplate = lines.firstElementChild.cloneNode(true);
const recipient = form.dataset.whatsapp;
let timer;
let reference;

function updateLine(line) {
  const picker = line.querySelector('[name=product]');
  const sizes = picker.selectedOptions[0].dataset.sizes?.split('|').filter(Boolean) || [];
  const pack = line.querySelector('[name=size]');
  pack.replaceChildren(new Option('All sizes', ''), ...sizes.map((s) => new Option(s, s)));
  pack.disabled = !sizes.length;
  line.querySelector('[name=quantity]').disabled = !picker.value;
  line.querySelector('[name=unit]').disabled = !picker.value;
}

function itemLine(id) {
  const line = lineTemplate.cloneNode(true);
  const select = line.querySelector('[name=product]');
  select.value = id;
  if (select.selectedIndex < 0) select.selectedIndex = 0;
  updateLine(line);
  return line;
}

function show(view) {
  form.hidden = view !== 'edit';
  assembling.hidden = view !== 'prepare';
  review.hidden = view !== 'review';
  dialog.scrollTop = 0;
  if (dialog.open && assembling.hidden) heading.focus({ preventScroll: true });
}

export function openQuote(product, buyer) {
  const now = new Date();
  const date = now.toLocaleDateString('en-IN', {
    timeZone: 'Asia/Kolkata',
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });
  // A customer reference for matching the printed request to the message.
  // Only the buyer sending the WhatsApp message initiates the enquiry.
  reference = 'RFQ-' + Date.now().toString(36).toUpperCase();
  dialog.querySelector('[data-reference]').textContent = reference;
  dialog.querySelector('time').textContent = date;
  lines.replaceChildren(itemLine(product));
  if (buyer) form.elements.buyer.value = buyer;
  show('edit');
  dialog.showModal();
}

form.querySelector('.add-item').addEventListener('click', () => {
  const first = lines.querySelector('[name=product]');
  if (!first.value) {
    first.focus();
    first.setCustomValidity('Choose a product before adding the next one.');
    first.reportValidity();
    first.setCustomValidity('');
    return;
  }
  first.required = true;
  const row = itemLine('');
  row.querySelector('[name=product]').options[0].text = 'Choose a product';
  row.querySelector('[name=product]').required = true;
  lines.append(row);
  row.querySelector('select').focus();
});

lines.addEventListener('change', (e) => {
  if (e.target.name === 'product') updateLine(e.target.closest('.order-line'));
});
lines.addEventListener('click', (e) => {
  const remove = e.target.closest('.remove-item');
  if (!remove || lines.childElementCount === 1) return;
  remove.parentElement.remove();
  if (lines.childElementCount === 1) {
    const select = lines.querySelector('[name=product]');
    select.required = false;
    select.options[0].text = 'Full range / help me choose';
  }
  lines.lastElementChild.querySelector('select').focus();
});

function readItem(row) {
  const value = (field) => row.querySelector('[name=' + field + ']').value;
  const option = row.querySelector('[name=product]').selectedOptions[0];
  const amount = Number(value('quantity'));
  const unit = value('unit').toLowerCase();
  return {
    id: option.value,
    name: option.textContent.trim(),
    offer: option.dataset.offer,
    pack: value('size') || 'All sizes',
    quantity: option.value ? amount + ' ' + (amount === 1 ? unit.slice(0, -1) : unit) : 'To discuss',
  };
}

function prepare() {
  const data = new FormData(form);
  const field = (key) => data.get(key).trim();
  const buyer = field('buyer');
  const items = [...lines.children].map(readItem);
  const request = {
    Wholesaler: 'Please quote carton rates, volume discounts and delivery options.',
    Retailer: 'Please quote retailer prices, minimum order quantities and current offers.',
    Other: 'Please confirm available sizes, prices and delivery options.',
  }[buyer];

  review.querySelector('[data-customer]').textContent = field('name');
  review.querySelector('[data-business]').textContent = [buyer, field('business')]
    .filter(Boolean)
    .join(' · ');
  review.querySelector('[data-delivery]').textContent = 'Delivery to ' + field('city');
  const table = review.querySelector('tbody');
  table.replaceChildren();
  const packs = dialog.querySelector('#quote-packs').content;
  for (const [number, item] of items.entries()) {
    const row = table.insertRow();
    const title = row.insertCell();
    title.textContent = item.name;
    const thumbnail = packs.querySelector('[data-id="' + item.id + '"]')?.cloneNode(true);
    if (thumbnail) {
      const clip = thumbnail.querySelector('clipPath');
      clip.id = 'review-pack-' + number;
      thumbnail.querySelector('image').setAttribute('clip-path', 'url(#' + clip.id + ')');
      title.prepend(thumbnail);
    }
    if (item.offer) {
      const promo = document.createElement('small');
      promo.textContent = item.offer;
      title.append(promo);
    }
    row.insertCell().textContent = item.pack;
    row.insertCell().textContent = item.quantity;
  }
  review.querySelector('.quote-notes').textContent = field('notes');
  review.querySelector('.quote-terms').textContent = request;
  const message = [
    '*Instaakilll · Quotation request*',
    reference + ' · ' + dialog.querySelector('time').textContent,
    'Buyer: ' + buyer,
    'Name: ' + field('name'),
    field('business') && 'Business: ' + field('business'),
    'Delivery city: ' + field('city'),
    ...items.map((item, i) =>
      ['\n' + (i + 1) + '. ' + item.name, item.pack + ' · ' + item.quantity, item.offer]
        .filter(Boolean)
        .join('\n')
    ),
    '\n' + request,
    field('notes'),
  ]
    .filter(Boolean)
    .join('\n');
  review.querySelector('[data-send]').href =
    'https://wa.me/' + recipient + '?text=' + encodeURIComponent(message);
}

form.addEventListener('submit', (e) => {
  e.preventDefault();
  prepare();
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
    show('review');
  } else {
    show('prepare');
    timer = setTimeout(() => show('review'), 1060);
  }
});
dialog.addEventListener('close', () => clearTimeout(timer));
review.querySelector('[data-edit]').addEventListener('click', () => show('edit'));
review.querySelector('[data-print]').addEventListener('click', () => window.print());
