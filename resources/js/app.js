import { createElement } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob('./Pages/**/*.jsx', { eager: true });
    return pages['./Pages/' + name + '.jsx'];
  },
  setup({ el, App, props }) {
    createRoot(el).render(createElement(App, props));
  },
});

const root = document.documentElement;
const toggle = document.getElementById('theme-toggle');
if (toggle) {
  const syncPressed = () => {
    toggle.setAttribute('aria-pressed', String(root.classList.contains('dark')));
  };
  syncPressed();
  toggle.addEventListener('click', () => {
    const isDark = root.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    syncPressed();
  });
}