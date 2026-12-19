import { openQuote } from './quotation.js';

const menu = document.querySelector('#menu');
const toggle = document.querySelector('.menu-toggle');
const categories = document.querySelector('.menu-products');
const products = categories.querySelector('button');

function setMenu(button, opened) {
  button.setAttribute('aria-expanded', opened);
  if (button === toggle) menu.classList.toggle('open', opened);
  else document.querySelector('#product-links').hidden = !opened;
}
for (const button of [toggle, products]) {
  button.addEventListener('click', () => setMenu(button, button.getAttribute('aria-expanded') !== 'true'));
}
function dismissMenus(event) {
  if (!categories.contains(event.target) || event.target.closest('a')) setMenu(products, false);
  if ((!menu.contains(event.target) && !toggle.contains(event.target)) || event.target.closest('a'))
    setMenu(toggle, false);
}
document.addEventListener('click', dismissMenus);
document.addEventListener('focusin', dismissMenus);
document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  for (const button of [products, toggle]) {
    if (button.getAttribute('aria-expanded') === 'true') {
      setMenu(button, false);
      button.focus();
      break;
    }
  }
});

const poster = document.querySelector('#poster');
document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-quote], [data-poster], [data-close]');
  if (!button) {
    if (event.target.matches('dialog')) {
      const box = event.target.getBoundingClientRect();
      if (
        event.clientX < box.left ||
        event.clientX > box.right ||
        event.clientY < box.top ||
        event.clientY > box.bottom
      ) {
        event.target.close();
      }
    }
    return;
  }
  event.preventDefault();
  button.closest('dialog')?.close();
  if (button.hasAttribute('data-poster')) {
    const image = poster.querySelector('img');
    image.src = button.href;
    const id = button.dataset.poster;
    image.alt =
      button.getAttribute('aria-label') || button.closest('.pitch').querySelector('h2').innerText + ' poster';
    poster.querySelector('[data-quote]').dataset.quote = id;
    poster.showModal();
  } else if (button.hasAttribute('data-quote')) {
    openQuote(button.dataset.quote, button.dataset.buyer);
  }
});

const filters = [...document.querySelectorAll('[data-filter]')];
if (filters.length) {
  function filterCatalogue() {
    const pest = new URL(location.href).searchParams.get('pest');
    const active = filters.find((button) => button.dataset.filter === pest) || filters[0];
    filters.forEach((button) => button.setAttribute('aria-pressed', button === active));
    let count = 0;
    for (const card of document.querySelectorAll('[data-pests]')) {
      card.hidden = active !== filters[0] && !card.dataset.pests.split(',').includes(pest);
      if (!card.hidden) count++;
    }
    document.querySelectorAll('.collection').forEach((group) => {
      group.hidden = !group.querySelector('[data-pests]:not([hidden])');
    });
    document.querySelector('#results').textContent =
      count + (count === 1 ? ' product found' : ' products found');
    document.querySelector('#no-results').hidden = count > 0;
  }
  filters.forEach((button) =>
    button.addEventListener('click', () => {
      const url = new URL(location.href);
      url.hash = '';
      if (button === filters[0]) url.searchParams.delete('pest');
      else url.searchParams.set('pest', button.dataset.filter);
      history.pushState(null, '', url);
      filterCatalogue();
    })
  );
  window.addEventListener('popstate', filterCatalogue);
  filterCatalogue();
}
