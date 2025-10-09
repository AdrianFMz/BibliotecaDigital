import './bootstrap';
content: ["./resources/**/*.blade.php","./resources/**/*.js"];

document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('menuBtn');
  const mobile = document.getElementById('menuMobile');
  if (btn && mobile) {
    btn.addEventListener('click', () => mobile.classList.toggle('hidden'));
  }
});
