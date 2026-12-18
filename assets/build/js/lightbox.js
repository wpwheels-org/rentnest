/******/ (() => { // webpackBootstrap
/*!*******************************!*\
  !*** ./assets/js/lightbox.js ***!
  \*******************************/
/**
 * RentNest gallery lightbox.
 * Opens the flat gallery in a full-screen <dialog>: previous/next, thumbnails, captions, keyboard,
 * swipe (left/right to browse, down to close) and click-to-zoom with drag to pan.
 * Progressive enhancement: without this script each tile links to the full-size image.
 */
(function () {
  'use strict';

  const galleries = document.querySelectorAll('[data-fr-lightbox]');
  if (!galleries.length || typeof window.HTMLDialogElement !== 'function') {
    return;
  }
  const t = Object.assign({
    dialog: 'Photo gallery',
    close: 'Close gallery',
    previous: 'Previous photo',
    next: 'Next photo',
    zoomIn: 'Zoom in',
    zoomOut: 'Zoom out',
    thumbs: 'All photos',
    photo: 'Photo %s',
    position: 'Photo %1$s of %2$s'
  }, window.rentnestLightbox || {});
  const fmt = (s, ...args) => args.reduce((out, a, i) => out.replace('%' + (i + 1) + '$s', a).replace('%s', a), s);
  const rtl = document.documentElement.dir === 'rtl';
  const icon = d => `<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="${d}" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
  const ICONS = {
    close: 'M6 6l12 12M18 6L6 18',
    prev: 'M15 5l-7 7 7 7',
    next: 'M9 5l7 7-7 7',
    zoom: 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zm9 16l-4-4M8 11h6M11 8v6'
  };

  /* ---- Dialog (built once, shared by every gallery on the page) ---- */
  const dialog = document.createElement('dialog');
  dialog.className = 'fr-lb';
  dialog.setAttribute('aria-label', t.dialog);
  dialog.innerHTML = `
		<div class="fr-lb__bar">
			<p class="fr-lb__count" aria-hidden="true"></p>
			<div class="fr-lb__tools">
				<button type="button" class="fr-lb__btn fr-lb__zoom" aria-pressed="false" aria-label="${t.zoomIn}">${icon(ICONS.zoom)}</button>
				<button type="button" class="fr-lb__btn fr-lb__close" aria-label="${t.close}">${icon(ICONS.close)}</button>
			</div>
		</div>
		<div class="fr-lb__stage">
			<figure class="fr-lb__figure">
				<img class="fr-lb__img" alt="" decoding="async" draggable="false">
				<figcaption class="fr-lb__caption"></figcaption>
			</figure>
			<button type="button" class="fr-lb__btn fr-lb__nav fr-lb__nav--prev" aria-label="${t.previous}">${icon(rtl ? ICONS.next : ICONS.prev)}</button>
			<button type="button" class="fr-lb__btn fr-lb__nav fr-lb__nav--next" aria-label="${t.next}">${icon(rtl ? ICONS.prev : ICONS.next)}</button>
		</div>
		<div class="fr-lb__thumbs" role="group" aria-label="${t.thumbs}"></div>
		<p class="screen-reader-text" aria-live="polite"></p>`;
  document.body.appendChild(dialog);
  const $ = sel => dialog.querySelector(sel);
  const stage = $('.fr-lb__stage');
  const figure = $('.fr-lb__figure');
  const img = $('.fr-lb__img');
  const caption = $('.fr-lb__caption');
  const count = $('.fr-lb__count');
  const live = $('[aria-live]');
  const thumbs = $('.fr-lb__thumbs');
  const zoomBtn = $('.fr-lb__zoom');
  const prevBtn = $('.fr-lb__nav--prev');
  const nextBtn = $('.fr-lb__nav--next');
  let items = [];
  let index = 0;
  let opener = null;
  const zoom = {
    on: false,
    scale: 1,
    x: 0,
    y: 0
  };

  /* ---- Rendering ---- */
  function preload(i) {
    const it = items[(i + items.length) % items.length];
    const pre = new Image();
    pre.sizes = '100vw';
    pre.srcset = it.srcset;
    pre.src = it.src;
  }
  function show(i) {
    index = (i + items.length) % items.length;
    const it = items[index];
    resetZoom();
    stage.classList.add('is-loading');
    img.onload = () => stage.classList.remove('is-loading');
    img.removeAttribute('srcset');
    img.src = it.src;
    img.width = it.w;
    img.height = it.h;
    img.sizes = '100vw';
    if (it.srcset) {
      img.srcset = it.srcset;
    }
    img.alt = it.alt;
    if (img.complete) {
      stage.classList.remove('is-loading');
    }
    caption.textContent = it.caption;
    caption.hidden = !it.caption;
    count.textContent = `${index + 1} / ${items.length}`;
    live.textContent = fmt(t.position, index + 1, items.length) + (it.alt ? ': ' + it.alt : '');
    const single = items.length < 2;
    prevBtn.hidden = single;
    nextBtn.hidden = single;
    thumbs.hidden = single;
    thumbs.querySelectorAll('button').forEach((b, n) => {
      if (n === index) {
        b.setAttribute('aria-current', 'true');
        b.scrollIntoView({
          block: 'nearest',
          inline: 'center'
        });
      } else {
        b.removeAttribute('aria-current');
      }
    });
    if (!single) {
      preload(index + 1);
      preload(index - 1);
    }
  }
  function buildThumbs() {
    thumbs.textContent = '';
    items.forEach((it, n) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'fr-lb__thumb';
      b.setAttribute('aria-label', fmt(t.photo, n + 1) + (it.alt ? ': ' + it.alt : ''));
      const im = document.createElement('img');
      im.src = it.thumb;
      im.alt = '';
      im.loading = 'lazy';
      b.appendChild(im);
      b.addEventListener('click', () => show(n));
      thumbs.appendChild(b);
    });
  }

  /* ---- Zoom and pan ---- */
  function contentSize() {
    // The image box is object-fit: contain; work out the size of the picture inside it.
    const box = img.getBoundingClientRect();
    const w = img.naturalWidth || items[index].w;
    const h = img.naturalHeight || items[index].h;
    const fit = Math.min(box.width / w, box.height / h);
    return {
      w: w * fit,
      h: h * fit,
      box
    };
  }
  function clampPan() {
    const {
      w,
      h
    } = contentSize();
    const maxX = Math.max(0, (w * zoom.scale - stage.clientWidth) / 2);
    const maxY = Math.max(0, (h * zoom.scale - stage.clientHeight) / 2);
    zoom.x = Math.max(-maxX, Math.min(maxX, zoom.x));
    zoom.y = Math.max(-maxY, Math.min(maxY, zoom.y));
  }
  function applyZoom() {
    img.style.transform = zoom.on ? `translate(${zoom.x}px, ${zoom.y}px) scale(${zoom.scale})` : '';
    stage.classList.toggle('is-zoomed', zoom.on);
    zoomBtn.setAttribute('aria-pressed', zoom.on ? 'true' : 'false');
    zoomBtn.setAttribute('aria-label', zoom.on ? t.zoomOut : t.zoomIn);
  }
  function setZoom(on, cx, cy) {
    zoom.on = on;
    if (on) {
      const {
        w,
        box
      } = contentSize();
      // Natural size where the photo is big enough, at least 2× and at most 3×.
      zoom.scale = Math.min(3, Math.max(2, (img.naturalWidth || w) / w));
      const ox = (cx ?? box.left + box.width / 2) - (box.left + box.width / 2);
      const oy = (cy ?? box.top + box.height / 2) - (box.top + box.height / 2);
      zoom.x = -ox * (zoom.scale - 1);
      zoom.y = -oy * (zoom.scale - 1);
      clampPan();
    } else {
      zoom.scale = 1;
      zoom.x = 0;
      zoom.y = 0;
    }
    applyZoom();
  }
  function resetZoom() {
    if (zoom.on) {
      setZoom(false);
    }
  }

  /* ---- Pointer: tap to zoom, drag to pan, swipe to browse or close ---- */
  let drag = null;
  stage.addEventListener('pointerdown', e => {
    if (e.button !== 0 || e.target.closest('button')) {
      return;
    }
    drag = {
      id: e.pointerId,
      target: e.target,
      x: e.clientX,
      y: e.clientY,
      zx: zoom.x,
      zy: zoom.y,
      moved: false
    };
    stage.setPointerCapture(e.pointerId);
  });
  stage.addEventListener('pointermove', e => {
    if (!drag || e.pointerId !== drag.id) {
      return;
    }
    const dx = e.clientX - drag.x;
    const dy = e.clientY - drag.y;
    if (Math.abs(dx) + Math.abs(dy) > 6) {
      drag.moved = true;
    }
    if (zoom.on) {
      zoom.x = drag.zx + dx;
      zoom.y = drag.zy + dy;
      clampPan();
      img.style.transition = 'none';
      applyZoom();
    } else if (drag.moved) {
      figure.style.transition = 'none';
      figure.style.transform = Math.abs(dx) > Math.abs(dy) ? `translateX(${dx}px)` : `translateY(${Math.max(0, dy)}px)`;
      figure.style.opacity = Math.abs(dy) > Math.abs(dx) ? String(Math.max(0.4, 1 - dy / 400)) : '';
    }
  });
  function endDrag(e) {
    if (!drag || e.pointerId !== drag.id) {
      return;
    }
    const dx = e.clientX - drag.x;
    const dy = e.clientY - drag.y;
    // Pointer capture retargets pointerup to the stage, so use where the press started.
    const {
      moved,
      target
    } = drag;
    drag = null;
    img.style.transition = '';
    figure.style.transition = '';
    figure.style.transform = '';
    figure.style.opacity = '';
    if (e.type === 'pointercancel') {
      return;
    }
    if (!moved) {
      if (target === img) {
        setZoom(!zoom.on, e.clientX, e.clientY);
      } else if (!zoom.on && (target === stage || target === figure)) {
        dialog.close(); // Tap on the backdrop around the photo.
      }
      return;
    }
    if (zoom.on || items.length < 1) {
      return;
    }
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) && items.length > 1) {
      show(index + (dx < 0 !== rtl ? 1 : -1));
    } else if (dy > 90 && dy > Math.abs(dx)) {
      dialog.close();
    }
  }
  stage.addEventListener('pointerup', endDrag);
  stage.addEventListener('pointercancel', endDrag);

  /* ---- Buttons and keys ---- */
  prevBtn.addEventListener('click', () => show(index - 1));
  nextBtn.addEventListener('click', () => show(index + 1));
  zoomBtn.addEventListener('click', () => setZoom(!zoom.on));
  $('.fr-lb__close').addEventListener('click', () => dialog.close());
  dialog.addEventListener('keydown', e => {
    const back = rtl ? 'ArrowRight' : 'ArrowLeft';
    const fwd = rtl ? 'ArrowLeft' : 'ArrowRight';
    if (e.key === back && items.length > 1) {
      show(index - 1);
    } else if (e.key === fwd && items.length > 1) {
      show(index + 1);
    } else if (e.key === 'Home') {
      show(0);
    } else if (e.key === 'End') {
      show(items.length - 1);
    } else if (e.key === 'Escape' && zoom.on) {
      setZoom(false); // First Escape zooms out, the next one closes.
    } else {
      return;
    }
    e.preventDefault();
  });
  window.addEventListener('resize', () => {
    if (zoom.on) {
      clampPan();
      applyZoom();
    }
  });
  dialog.addEventListener('close', () => {
    resetZoom();
    document.documentElement.classList.remove('fr-lb-open');
    if (opener) {
      opener.focus({
        preventScroll: true
      });
    }
  });

  /* ---- Open from a gallery tile ---- */
  galleries.forEach(gallery => {
    let list;
    try {
      list = JSON.parse(gallery.getAttribute('data-fr-lightbox'));
    } catch (err) {
      return;
    }
    if (!Array.isArray(list) || !list.length) {
      return;
    }
    const tiles = Array.prototype.slice.call(gallery.querySelectorAll('.fr-gallery__item'));
    gallery.addEventListener('click', e => {
      const tile = e.target.closest('.fr-gallery__item');
      // Let modified clicks (new tab, download) do their normal thing.
      if (!tile || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
        return;
      }
      e.preventDefault();
      opener = tile;
      if (items !== list) {
        items = list;
        buildThumbs();
      }
      document.documentElement.classList.add('fr-lb-open');
      dialog.showModal();
      show(Math.min(tiles.indexOf(tile), items.length - 1));
      $('.fr-lb__close').focus();
    });
  });
})();
/******/ })()
;
//# sourceMappingURL=lightbox.js.map