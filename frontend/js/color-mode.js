// Loaded in the head, before the page is drawn, so the wrong mode never flashes.
// First visit: the browser preference. After the first click: the saved choice (logging out does not delete it).
const ColorMode = {
  KEY: 'color_mode',

  get: function () {
    return document.documentElement.getAttribute('data-bs-theme');
  },

  set: function (mode) {
    document.documentElement.setAttribute('data-bs-theme', mode);
  },

  start: function () {
    const saved = localStorage.getItem(ColorMode.KEY);
    const browser = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    ColorMode.set(saved === 'light' || saved === 'dark' ? saved : browser);
  },

  toggle: function () {
    const mode = ColorMode.get() === 'dark' ? 'light' : 'dark';
    localStorage.setItem(ColorMode.KEY, mode);
    ColorMode.set(mode);
  }
};

ColorMode.start();
document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('color-mode').addEventListener('click', ColorMode.toggle);
});
