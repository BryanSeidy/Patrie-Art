// Menu mobile : amélioration progressive (le menu reste lisible sans JavaScript).
(function () {
  var btn = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu-principal');
  if (!btn || !nav) return;
  document.documentElement.classList.add('js');
  function set(open) {
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    nav.classList.toggle('is-open', open);
  }
  btn.addEventListener('click', function () { set(btn.getAttribute('aria-expanded') !== 'true'); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { set(false); btn.focus(); } });
  var err = document.getElementById('form-errors');
  if (err) err.focus();
})();
