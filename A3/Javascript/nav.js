// Dynamically load navigation bar
window.addEventListener('DOMContentLoaded', function() {
  var navPlaceholder = document.getElementById('nav-placeholder');
  if (navPlaceholder) {
    fetch('/HTML/navbar.html')
      .then(res => res.text())
      .then(html => {
        navPlaceholder.innerHTML = html;
        // Hamburger toggle logic
        const toggle = document.querySelector('.nav-toggle');
        const nav = document.querySelector('.nav');
        if (toggle && nav) {
          toggle.addEventListener('click', () => {
            nav.classList.toggle('open');
            const expanded = nav.classList.contains('open');
            toggle.setAttribute('aria-expanded', expanded);
          });
        }
      });
  }
});
