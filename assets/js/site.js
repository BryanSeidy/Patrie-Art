// PATRIE ART — interactions légères, amélioration progressive (aucune dépendance).
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('js');

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = !!(navigator.connection && navigator.connection.saveData);

  /* Menu mobile */
  var btn = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu-principal');
  if (btn && nav) {
    function setMenu(open) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      nav.classList.toggle('is-open', open);
    }
    btn.addEventListener('click', function () { setMenu(btn.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); btn.focus(); }
    });
  }

  var err = document.getElementById('form-errors');
  if (err) err.focus();

  /* En-tête : ombre après défilement */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScrollHeader = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();
  }

  /* Révélations au défilement */
  var revealEls = document.querySelectorAll('.reveal');
  if (!reduced && 'IntersectionObserver' in window && revealEls.length) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); ro.unobserve(en.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(function (el) { ro.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* Compteurs animés : la valeur réelle reste dans le HTML (SEO, sans JS) */
  var counters = document.querySelectorAll('[data-count]');
  function formatCount(n, suffix) {
    return n.toLocaleString('fr-FR').replace(/ /g, ' ') + suffix;
  }
  function animateCount(el) {
    var target = parseInt(el.getAttribute('data-count') || '0', 10);
    var suffix = el.getAttribute('data-suffix') || '';
    if (!target || reduced) return;
    var dur = 1300, t0 = null;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min(1, (ts - t0) / dur);
      el.textContent = formatCount(Math.round(target * (1 - Math.pow(1 - p, 3))), suffix);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if (counters.length && 'IntersectionObserver' in window) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { animateCount(en.target); co.unobserve(en.target); }
      });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { co.observe(el); });
  }

  /* Parallaxe douce sur les photographies (désactivée si mouvement réduit) */
  var parallaxEls = document.querySelectorAll('[data-parallax]');
  if (!reduced && parallaxEls.length) {
    var ticking = false;
    function updateParallax() {
      ticking = false;
      var vh = window.innerHeight;
      parallaxEls.forEach(function (el) {
        var img = el.querySelector('img');
        if (!img) return;
        var r = el.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        var offset = (r.top + r.height / 2 - vh / 2) * parseFloat(el.getAttribute('data-parallax')) * 3;
        offset = Math.max(-28, Math.min(28, offset));
        img.style.transform = 'translateY(' + offset.toFixed(1) + 'px) scale(1.12)';
      });
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; requestAnimationFrame(updateParallax); }
    }, { passive: true });
    window.addEventListener('resize', updateParallax);
    updateParallax();
  }

  /* Filet de sécurité : si l'observateur ne répond pas (onglet en arrière-plan
     prolongé, moteur limité), on révèle ce qui est déjà dans la fenêtre. */
  setTimeout(function () {
    var vh = window.innerHeight || 800;
    revealEls.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < vh * 1.1 && r.bottom > 0) el.classList.add('is-visible');
    });
    var v = document.querySelector('.hero-video[data-src]:not([src])');
    if (v && !reduced && !saveData) {
      var vr = v.getBoundingClientRect();
      if (vr.top < vh && vr.bottom > 0) {
        v.src = v.getAttribute('data-src'); v.load();
        var p = v.play(); if (p && p.catch) p.catch(function () {});
      }
    }
  }, 2600);

  /* Vidéo d'ambiance : chargée seulement quand le héros est visible,
     jamais si l'utilisateur a demandé un mouvement réduit ou éco-données. */
  var video = document.querySelector('.hero-video[data-src]');
  if (video) {
    if (reduced || saveData || !('IntersectionObserver' in window)) {
      video.remove();
    } else {
      var vo = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            if (!video.getAttribute('src')) { video.src = video.getAttribute('data-src'); video.load(); }
            var p = video.play();
            if (p && p.catch) p.catch(function () { /* lecture auto refusée : l'affiche reste */ });
          } else {
            video.pause();
          }
        });
      }, { threshold: 0.12, rootMargin: '120px 0px' });
      vo.observe(video);
      video.addEventListener('playing', function () { video.classList.add('is-playing'); });
    }
  }

  /* Visionneuse accessible : focus piégé, flèches, Échap, balayage */
  var lb = document.getElementById('visionneuse');
  var groups = document.querySelectorAll('[data-lightbox-group]');
  if (lb && groups.length) {
    var lbImg = lb.querySelector('.lb-img');
    var lbCap = lb.querySelector('.lb-caption');
    var btnClose = lb.querySelector('.lb-close');
    var btnPrev = lb.querySelector('.lb-prev');
    var btnNext = lb.querySelector('.lb-next');
    var current = [], index = 0, lastFocus = null;

    function show(i) {
      index = (i + current.length) % current.length;
      var item = current[index];
      lbImg.src = item.getAttribute('data-full');
      lbImg.alt = (item.querySelector('img') || {}).alt || '';
      lbCap.textContent = item.getAttribute('data-caption') || '';
    }
    function open(items, start, trigger) {
      current = items; lastFocus = trigger || document.activeElement;
      lb.hidden = false; document.body.style.overflow = 'hidden';
      show(start); btnClose.focus();
    }
    function close() {
      lb.hidden = true; document.body.style.overflow = '';
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    groups.forEach(function (group) {
      var items = Array.prototype.slice.call(group.querySelectorAll('[data-full]'));
      items.forEach(function (item, i) {
        item.addEventListener('click', function () { open(items, i, item); });
      });
    });
    btnClose.addEventListener('click', close);
    btnPrev.addEventListener('click', function () { show(index - 1); });
    btnNext.addEventListener('click', function () { show(index + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      else if (e.key === 'ArrowLeft') show(index - 1);
      else if (e.key === 'ArrowRight') show(index + 1);
      else if (e.key === 'Tab') {
        var focusables = [btnClose, btnPrev, btnNext];
        var first = focusables[0], last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    var touchX = null;
    lb.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (touchX === null) return;
      var dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 48) show(index + (dx < 0 ? 1 : -1));
      touchX = null;
    }, { passive: true });
  }
})();
