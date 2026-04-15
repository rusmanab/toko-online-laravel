import $ from 'jquery';
import 'bootstrap';
import axios from 'axios';

// Declare global types untuk window
declare global {
  interface Window {
    $: typeof $;
    axios: typeof axios;
  }
}

window.$ = $;
window.axios = axios;

// Default axios header
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF token setup
const csrfToken = document
  .querySelector<HTMLMetaElement>('meta[name="csrf-token"]')
  ?.getAttribute('content');

if (csrfToken) {
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': csrfToken },
  });
} else {
  console.warn('CSRF token meta tag tidak ditemukan.');
}

// Dynamic page module loader
type ModulLoader = () => Promise<{ default: () => void }>;

const modulMap: Record<string, ModulLoader> = {
  product: () => import('./pages/product/main'),
  categories: () => import('./pages/category/main'),
  brand: () => import('./pages/brand/main'),
  featuredprod: () => import('./pages/featuredproduct/main'),
  coupon: () => import('./pages/coupon/main'),
  slider: () => import('./pages/slider/main'),
  bannerpromo: () => import('./pages/bannerpromo/main'),
  
};

document.addEventListener('DOMContentLoaded', async () => {
  const page = document.body.dataset.page;
  if (!page) return;

  const [modul] = page.split('-');
  console.log(`Page: ${page}`);

  const loader = modulMap[modul];
  if (!loader) return;

  const mod = await loader();
  if (typeof mod.default === 'function') {
    mod.default();
  }
});