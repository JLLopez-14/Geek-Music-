/**
 * Geek Music - interações da Home (menu mobile e carrossel)
 */
(function () {
  'use strict';

  function initMenu() {
    var toggle = document.getElementById('menu-toggle');
    var nav = document.getElementById('site-nav');
    if (!toggle || !nav) return;

    function openMenu() {
      toggle.setAttribute('aria-expanded', 'true');
      toggle.setAttribute('aria-label', 'Fechar menu');
      nav.classList.add('is-open');
      document.body.classList.add('menu-open');
    }

    function closeMenu() {
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Abrir menu');
      nav.classList.remove('is-open');
      document.body.classList.remove('menu-open');
    }

    function isOpen() {
      return toggle.getAttribute('aria-expanded') === 'true';
    }

    toggle.addEventListener('click', function () {
      if (isOpen()) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    nav.addEventListener('click', function (event) {
      var link = event.target.closest('a');
      if (link) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && isOpen()) {
        closeMenu();
        toggle.focus();
      }
    });

    document.addEventListener('click', function (event) {
      if (!isOpen()) return;
      if (toggle.contains(event.target) || nav.contains(event.target)) return;
      closeMenu();
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 980 && isOpen()) {
        closeMenu();
      }
    });
  }

  function initCarousel() {
    var carousel = document.querySelector('[data-carousel]');
    if (!carousel) return;

    var viewport = carousel.querySelector('[data-carousel-viewport]');
    var track = carousel.querySelector('[data-carousel-track]');
    var slides = carousel.querySelectorAll('[data-carousel-slide]');
    var prevBtn = carousel.querySelector('[data-carousel-prev]');
    var nextBtn = carousel.querySelector('[data-carousel-next]');
    var indicatorsWrap = carousel.querySelector('[data-carousel-indicators]');
    var status = carousel.querySelector('[data-carousel-status]');

    if (!viewport || !track || !slides.length) return;

    var currentIndex = 0;
    var indicators = [];

    function getSlideWidth() {
      return viewport.clientWidth;
    }

    function goTo(index, behavior) {
      var max = slides.length - 1;
      var nextIndex = Math.max(0, Math.min(index, max));
      currentIndex = nextIndex;
      viewport.scrollTo({
        left: nextIndex * getSlideWidth(),
        behavior: behavior || 'smooth'
      });
      updateUi();
    }

    function updateUi() {
      if (prevBtn) prevBtn.disabled = currentIndex === 0;
      if (nextBtn) nextBtn.disabled = currentIndex === slides.length - 1;

      indicators.forEach(function (btn, i) {
        var isActive = i === currentIndex;
        btn.classList.toggle('is-active', isActive);
        if (isActive) {
          btn.setAttribute('aria-current', 'true');
        } else {
          btn.removeAttribute('aria-current');
        }
      });

      if (status) {
        status.textContent = 'Destaque ' + (currentIndex + 1) + ' de ' + slides.length;
      }
    }

    function syncFromScroll() {
      var width = getSlideWidth();
      if (!width) return;
      var index = Math.round(viewport.scrollLeft / width);
      var max = slides.length - 1;
      index = Math.max(0, Math.min(index, max));
      if (index !== currentIndex) {
        currentIndex = index;
        updateUi();
      }
    }

    if (indicatorsWrap && slides.length > 1) {
      slides.forEach(function (_, i) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'carousel-indicator' + (i === 0 ? ' is-active' : '');
        btn.setAttribute('aria-label', 'Ir para destaque ' + (i + 1) + ' de ' + slides.length);
        btn.addEventListener('click', function () {
          goTo(i);
        });
        indicatorsWrap.appendChild(btn);
        indicators.push(btn);
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(currentIndex - 1);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(currentIndex + 1);
      });
    }

    var scrollTimer;
    viewport.addEventListener('scroll', function () {
      window.clearTimeout(scrollTimer);
      scrollTimer = window.setTimeout(syncFromScroll, 60);
    }, { passive: true });

    window.addEventListener('resize', function () {
      viewport.scrollLeft = currentIndex * getSlideWidth();
    });

    // Se houver apenas 1 slide, esconder controles
    if (slides.length <= 1) {
      if (prevBtn) prevBtn.hidden = true;
      if (nextBtn) nextBtn.hidden = true;
      if (indicatorsWrap) indicatorsWrap.hidden = true;
    }

    updateUi();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMenu();
    initCarousel();
  });
})();
