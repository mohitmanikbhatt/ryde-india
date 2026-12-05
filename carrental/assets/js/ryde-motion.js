/**
 * Ryde India - Masterpiece Motion Engine
 * Scroll progress, IntersectionObserver reveals, 3D specular card tilt, and count-up KPIs.
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  function initScrollProgressAndNav() {
    var bar = document.getElementById('ryde-scroll-progress');
    if (!bar) {
      bar = document.createElement('div');
      bar.id = 'ryde-scroll-progress';
      document.body.appendChild(bar);
    }
    var nav = document.getElementById('navigation_bar');
    var ticking = false;

    function update() {
      var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
      var docHeight = Math.max(
        document.documentElement.scrollHeight - window.innerHeight,
        1
      );
      var pct = Math.min(100, Math.max(0, (scrollTop / docHeight) * 100));
      bar.style.width = pct.toFixed(2) + '%';

      if (nav) {
        if (scrollTop > 110) {
          nav.classList.add('ryde-nav-scrolled');
        } else {
          nav.classList.remove('ryde-nav-scrolled');
        }
      }
      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(update);
        ticking = true;
      }
    }, { passive: true });
    update();
  }

  function initScrollReveals() {
    var items = document.querySelectorAll('[data-ryde-reveal]');
    if (!items.length) return;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      for (var i = 0; i < items.length; i++) {
        items[i].classList.add('is-visible');
      }
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var delay = el.getAttribute('data-ryde-delay');
          if (delay) {
            el.style.transitionDelay = delay + 'ms';
          }
          el.classList.add('is-visible');
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    for (var j = 0; j < items.length; j++) {
      observer.observe(items[j]);
    }
  }

  function initCountUps() {
    var counters = document.querySelectorAll('[data-ryde-count]');
    if (!counters.length) return;

    function animateCounter(el) {
      var target = parseInt(el.getAttribute('data-ryde-count'), 10);
      var suffix = el.getAttribute('data-ryde-suffix') || '';
      if (isNaN(target)) return;

      if (prefersReduced) {
        el.textContent = target.toLocaleString('en-IN') + suffix;
        return;
      }

      var duration = 1400;
      var startTime = null;

      function step(ts) {
        if (!startTime) startTime = ts;
        var progress = Math.min((ts - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.round(target * eased);
        el.textContent = current.toLocaleString('en-IN') + suffix;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      }
      window.requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      for (var i = 0; i < counters.length; i++) animateCounter(counters[i]);
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.35 });

    for (var j = 0; j < counters.length; j++) {
      observer.observe(counters[j]);
    }
  }

  function initCard3DTilt() {
    if (prefersReduced || !canHover) return;
    var cards = document.querySelectorAll('.ryde-car-card');
    if (!cards.length) return;

    cards.forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var rect = card.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;
        var px = (x / rect.width) - 0.5;
        var py = (y / rect.height) - 0.5;

        card.style.setProperty('--mx', ((x / rect.width) * 100).toFixed(1) + '%');
        card.style.setProperty('--my', ((y / rect.height) * 100).toFixed(1) + '%');
        card.style.transform = 'perspective(1000px) rotateX(' + (-py * 4.5).toFixed(2) + 'deg) rotateY(' + (px * 4.5).toFixed(2) + 'deg) translateY(-6px)';
      });

      card.addEventListener('mouseleave', function () {
        card.style.transform = '';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initScrollProgressAndNav();
    initScrollReveals();
    initCountUps();
    initCard3DTilt();
  });
})();
