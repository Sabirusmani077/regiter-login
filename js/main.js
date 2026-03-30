window.addEventListener('load', () => {
  const loader = document.getElementById('loader');
  if (loader) loader.classList.add('hide');
});

document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.getElementById('menuToggle');
  const nav = document.getElementById('mainNav');
  if (menuToggle && nav) {
    menuToggle.addEventListener('click', () => nav.classList.toggle('show'));
  }

  document.querySelectorAll('.auto-dismiss').forEach((el) => {
    setTimeout(() => el.remove(), 3000);
  });
});
