// PATRIE ART — interactions légères, amélioration progressive (aucune dépendance).
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('js');

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = !!(navigator.connection && navigator.connection.saveData);

  /* Menu mobile : ouverture animée depuis le bouton, fermeture plus rapide,
     verrouillage du défilement de fond, focus restauré au bouton. */
  var btn = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu-principal');
  if (btn && nav) {
    var closeTimer = null;
    function setMenu(open) {
      if (open) {
        if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
        nav.classList.remove('is-closing');
        nav.classList.add('is-open');
        document.body.classList.add('menu-open');
        btn.setAttribute('aria-expanded', 'true');
        btn.setAttribute('aria-label', 'Fermer le menu');
        var first = nav.querySelector('a');
        if (first) first.focus();
      } else {
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Ouvrir le menu');
        document.body.classList.remove('menu-open');
        if (reduced) {
          nav.classList.remove('is-open');
        } else {
          nav.classList.add('is-closing');
          closeTimer = setTimeout(function () {
            nav.classList.remove('is-open', 'is-closing');
            closeTimer = null;
          }, 190);
        }
      }
    }
    btn.addEventListener('click', function () { setMenu(btn.getAttribute('aria-expanded') !== 'true'); });
    nav.addEventListener('click', function (e) {
      if (e.target.closest && e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); btn.focus(); }
    });
  }

  /* Transitions entre pages (View Transitions natives, progressive) :
     fondu léger, aucun SPA, repli naturel si non supporté / reduced-motion. */
  if (!reduced && document.startViewTransition) {
    document.addEventListener('click', function (e) {
      var a = e.target.closest ? e.target.closest('a') : null;
      if (!a) return;
      var href = a.getAttribute('href') || '';
      if (a.target === '_blank' || a.hasAttribute('download')) return;
      if (href.charAt(0) === '#') return;
      if (/^(mailto:|tel:|https?:\/\/)/i.test(href) && a.host && a.host !== location.host) return;
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      e.preventDefault();
      var go = function () { location.href = a.href; };
      if (document.startViewTransition) {
        var t = document.startViewTransition(go);
        if (t && t.finished && t.finished.catch) t.finished.catch(function () {});
      } else {
        go();
      }
    });
  }

  /* Bouton « Retour en haut » : visible seulement sur les pages longues */
  var toTop = document.getElementById('retour-haut');
  if (toTop) {
    var onScrollTop = function () {
      var long = document.documentElement.scrollHeight > window.innerHeight * 1.6;
      var past = window.scrollY > 600;
      if (long && past) { toTop.hidden = false; toTop.classList.add('is-visible'); }
      else { toTop.classList.remove('is-visible'); if (!past) toTop.hidden = true; }
    };
    window.addEventListener('scroll', onScrollTop, { passive: true });
    onScrollTop();
    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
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

  /* Aucune parallaxe continue en V1 (décision du porteur, 29 déc. 2026) :
     l'immersion passe par les révélations, la vidéo différée et les
     séquences narratives du lot 5. */

  /* Filet de sécurité : si l'observateur ne répond pas (onglet en arrière-plan
     prolongé, moteur limité), on révèle ce qui est déjà dans la fenêtre. */
  setTimeout(function () {
    var vh = window.innerHeight || 800;
    revealEls.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < vh * 1.1 && r.bottom > 0) el.classList.add('is-visible');
    });
    document.querySelectorAll('.full-scene, .section').forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < vh * 1.15 && r.bottom > 0) el.classList.add('is-visible');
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
