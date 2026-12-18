/******/ (() => { // webpackBootstrap
/*!*****************************!*\
  !*** ./assets/js/slider.js ***!
  \*****************************/
/**
 * RentNest front-page slider.
 * Full-screen snap scrolling, parallax layers, auto-slide with pause, up/down arrows, slide navigator.
 * Progressive enhancement: without this script the page is a normal long scroll.
 */
(function () {
  'use strict';

  const slider = document.querySelector('.fr-slider');
  if (!slider) {
    return;
  }
  const slides = Array.prototype.slice.call(slider.querySelectorAll('.fr-slide'));
  if (slides.length < 2) {
    return;
  }
  const cfg = Object.assign({
    autoplay: 6,
    parallax: 0.5,
    i18n: {}
  }, window.rentnestSlider || {});
  const t = Object.assign({
    slides: 'Slides',
    previous: 'Previous floor',
    next: 'Next floor',
    pause: 'Pause auto-slide',
    play: 'Play auto-slide',
    auto: 'Auto',
    paused: 'Paused',
    home: 'Home',
    contact: 'Contact',
    position: 'Slide %1$s of %2$s'
  }, cfg.i18n);
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  // Phones: slides scroll normally and the controls are hidden (theme.css), so auto-slide stays off there.
  const small = window.matchMedia('(max-width: 781px), (max-height: 600px), (max-width: 960px) and (max-height: 800px)'); // Keep in sync with theme.css.
  const pad = n => (n < 10 ? '0' : '') + n;
  document.documentElement.classList.add('fr-snap');

  // Labels for the navigator.
  slides.forEach(slide => {
    const backdrop = slide.querySelector('[data-fr-slide-label]');
    if (backdrop) {
      slide.dataset.short = backdrop.dataset.frSlideLabel;
      slide.dataset.name = backdrop.dataset.frSlideName;
    } else if (slide.classList.contains('fr-slide--contact')) {
      slide.dataset.short = t.contact;
      slide.dataset.name = t.contact;
    } else {
      slide.dataset.short = t.home;
      slide.dataset.name = t.home;
    }
    slide.style.setProperty('--fr-k', reduceMotion.matches ? 0 : cfg.parallax);
  });

  /* ---------- Controls markup ---------- */
  const icon = d => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' + d + '"/></svg>';
  const pauseIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="5" y="4" width="5" height="16" rx="1"/><rect x="14" y="4" width="5" height="16" rx="1"/></svg>';
  const playIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12-7.5a1 1 0 0 0 0-1.72l-12-7.5A1 1 0 0 0 7 4.5z"/></svg>';
  const controls = document.createElement('div');
  controls.className = 'fr-controls';
  const dots = document.createElement('nav');
  dots.className = 'fr-dots';
  dots.setAttribute('aria-label', t.slides);
  slides.forEach((slide, i) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.textContent = slide.dataset.short;
    b.setAttribute('aria-label', slide.dataset.name);
    b.addEventListener('click', () => goTo(i, true));
    dots.appendChild(b);
  });
  const counter = document.createElement('div');
  counter.className = 'fr-counter';
  counter.innerHTML = '<span class="fr-counter__now" aria-hidden="true">01</span>' + '<span class="fr-counter__total" aria-hidden="true">/ ' + pad(slides.length) + '</span>' + '<span class="fr-progress" aria-hidden="true"><span></span></span>' + '<button type="button" class="fr-round fr-round--sm fr-play"></button>' + '<span class="fr-counter__state" aria-hidden="true"></span>' + '<span class="screen-reader-text" aria-live="polite"></span>';
  const arrows = document.createElement('div');
  arrows.className = 'fr-arrows';
  arrows.innerHTML = '<button type="button" class="fr-round fr-prev">' + icon('M12 19V5M5 12l7-7 7 7') + '</button>' + '<button type="button" class="fr-round fr-next">' + icon('M12 5v14M5 12l7 7 7-7') + '</button>';
  controls.append(dots, counter, arrows);
  document.body.appendChild(controls);
  const nowEl = counter.querySelector('.fr-counter__now');
  const barEl = counter.querySelector('.fr-progress span');
  const playBtn = counter.querySelector('.fr-play');
  const stateEl = counter.querySelector('.fr-counter__state');
  const liveEl = counter.querySelector('[aria-live]');
  const prevBtn = arrows.querySelector('.fr-prev');
  const nextBtn = arrows.querySelector('.fr-next');
  prevBtn.setAttribute('aria-label', t.previous);
  nextBtn.setAttribute('aria-label', t.next);

  /* ---------- State ---------- */
  let active = 0;
  let playing = cfg.autoplay > 0 && !reduceMotion.matches && !small.matches;
  let progress = 0;
  let hoverPause = false;
  let focusPause = false;
  let last = 0;
  let frame = 0;
  function render() {
    nowEl.textContent = pad(active + 1);
    Array.prototype.forEach.call(dots.children, (b, i) => b.setAttribute('aria-current', i === active ? 'true' : 'false'));
    prevBtn.disabled = active === 0;
    nextBtn.disabled = active === slides.length - 1;
    playBtn.innerHTML = playing ? pauseIcon : playIcon;
    playBtn.setAttribute('aria-label', playing ? t.pause : t.play);
    stateEl.textContent = playing ? t.auto : t.paused;
    document.body.classList.toggle('fr-on-light', slides[active].classList.contains('fr-slide--light'));
    loop();
  }
  function goTo(i, user) {
    const index = Math.max(0, Math.min(slides.length - 1, i));
    slides[index].scrollIntoView({
      behavior: reduceMotion.matches ? 'auto' : 'smooth',
      block: 'start'
    });
    progress = 0;
    if (user) {
      liveEl.textContent = t.position.replace('%1$s', index + 1).replace('%2$s', slides.length) + ': ' + slides[index].dataset.name;
    }
  }
  prevBtn.addEventListener('click', () => goTo(active - 1, true));
  nextBtn.addEventListener('click', () => goTo(active + 1, true));
  playBtn.addEventListener('click', () => {
    playing = !playing;
    progress = 0;
    // Playing again from the last slide starts the walk from the top.
    if (playing && active === slides.length - 1) {
      goTo(0, true);
      active = 0;
    }
    render();
  });

  /* ---------- Active slide ---------- */
  const io = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const i = slides.indexOf(entry.target);
        if (i !== active) {
          active = i;
          progress = 0;
          render();
        }
      }
    });
  }, {
    threshold: 0.55
  });
  slides.forEach(s => io.observe(s));

  /* ---------- Parallax ---------- */
  let ticking = false;
  function parallax() {
    ticking = false;
    const h = window.innerHeight;
    slides.forEach(slide => {
      const rect = slide.getBoundingClientRect();
      if (rect.bottom < -h || rect.top > 2 * h) {
        return;
      }
      const d = -rect.top;
      const fade = reduceMotion.matches ? 1 : Math.max(0, 1 - Math.abs(d) / (h * 0.7));
      slide.style.setProperty('--fr-d', d.toFixed(1));
      slide.style.setProperty('--fr-fade', fade.toFixed(3));
    });
  }
  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(parallax);
    }
  }, {
    passive: true
  });
  window.addEventListener('resize', parallax);
  parallax();

  /* ---------- Auto-slide ---------- */
  function menuOpen() {
    return !!document.querySelector('.wp-block-navigation__responsive-container.is-menu-open');
  }
  // The animation frame loop only runs while auto-slide is on; render() starts it.
  function loop() {
    if (!frame && playing && cfg.autoplay > 0) {
      last = performance.now();
      frame = window.requestAnimationFrame(tick);
    }
  }
  function tick(now) {
    frame = 0;
    const prev = last;
    last = now;
    if (!playing) {
      barEl.style.width = '0%';
      return;
    }
    // Auto-slide walks up the house once and stops on the last slide instead of jumping back to the top.
    if (active === slides.length - 1) {
      playing = false;
      progress = 0;
      barEl.style.width = '0%';
      render();
      return;
    }
    if (!(hoverPause || focusPause || document.hidden || menuOpen())) {
      progress += Math.min(now - prev, 100) / (cfg.autoplay * 1000);
      if (progress >= 1) {
        progress = 0;
        goTo(active + 1, false);
      }
    }
    barEl.style.width = (progress * 100).toFixed(1) + '%';
    frame = window.requestAnimationFrame(tick);
  }
  if (cfg.autoplay <= 0) {
    playBtn.hidden = true;
    counter.querySelector('.fr-progress').hidden = true;
  }

  // Keyboard focus anywhere inside a slide (links, buttons, form fields) pauses the timer.
  slider.addEventListener('focusin', () => {
    focusPause = true;
  });
  slider.addEventListener('focusout', e => {
    focusPause = !!(e.relatedTarget && slider.contains(e.relatedTarget));
  });

  // Hovering the slide's text and buttons pauses the timer; the controls never do.
  slider.addEventListener('pointerover', e => {
    hoverPause = !!e.target.closest('.fr-slide__main, .fr-slide__aside, .fr-house__text, .fr-stack');
  });
  slider.addEventListener('pointerleave', () => {
    hoverPause = false;
  });
  // Any booking click stops auto-slide so it never moves the page away mid-action.
  slider.addEventListener('click', e => {
    if (e.target.closest('.fr-btn, .fr-stack__floor')) {
      playing = false;
      render();
    }
  });
  small.addEventListener('change', () => {
    if (small.matches) {
      playing = false;
      render();
    }
  });
  reduceMotion.addEventListener('change', () => {
    slides.forEach(s => s.style.setProperty('--fr-k', reduceMotion.matches ? 0 : cfg.parallax));
    if (reduceMotion.matches) {
      playing = false;
    }
    render();
  });
  render();
})();
/******/ })()
;
//# sourceMappingURL=slider.js.map