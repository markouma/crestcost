/* Crest Child - site scripts. One block per page section. */
(function () {
  'use strict';

  /* ========================================================================
     MOTION THAT RUNS BY ITSELF waits for the visitor: the hero's sliding logos, the arrow drawn to the form and the call button's pulse
     start at the first mouse move, scroll, key press or touch (<html class="is-live">), not the moment the page opens. A visitor sees
     them within a second as before; a page that is only being loaded and measured stays still once it is drawn.
     ======================================================================== */
  var live = false, liveFns = [];
  function onLive(fn) { if (live) fn(); else liveFns.push(fn); }
  function goLive() {
    if (live) return;
    live = true;
    document.documentElement.classList.add('is-live');
    var fns = liveFns; liveFns = [];
    for (var i = 0; i < fns.length; i++) fns[i]();
  }
  ['pointermove', 'pointerdown', 'keydown', 'touchstart', 'wheel', 'scroll'].forEach(function (type) {
    window.addEventListener(type, goLive, { passive: true, once: true, capture: true });
  });

  /* ========================================================================
     HOME 1. HERO
     ======================================================================== */
  function initHero(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');

    /* 1. True full-bleed width (100vw includes the scrollbar -> would cause horizontal scroll) */
    function fit() { root.style.setProperty('--cw', document.documentElement.clientWidth + 'px'); }
    fit();
    window.addEventListener('resize', fit, { passive: true });

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* 2. Slider: the background photos cross-fade */
    var slides = root.querySelectorAll('.ch-slide');
    var cur = 0, timer = 0, visible = true;
    var stepMs = (parseFloat(getComputedStyle(root).getPropertyValue('--slide-time')) || 8) * 1000;
    var rotate = slides.length > 1 && !reduce;

    /* the other photos load once the page has loaded, so the first one shows sooner */
    function loadRest() {
      for (var b = 0; b < slides.length; b++) {
        var src = slides[b].getAttribute('data-bg');
        if (src) { slides[b].style.backgroundImage = "url('" + src + "')"; slides[b].removeAttribute('data-bg'); }
      }
    }
    onLive(function () { setTimeout(loadRest, 300); });   /* once the visitor has moved; show() fetches them itself if a fade comes first */

    function show(n) {
      loadRest();
      var prev = cur;
      cur = (n + slides.length) % slides.length;

      /* reset the incoming photo, then fade it in over the outgoing one */
      if (cur !== prev) {
        slides[cur].classList.add('is-park');
        slides[cur].classList.remove('is-out', 'is-on');
        void slides[cur].offsetWidth;
        slides[cur].classList.remove('is-park');
      }
      for (var i = 0; i < slides.length; i++) {
        if (i === cur) { slides[i].classList.add('is-on'); slides[i].classList.remove('is-out'); }
        else if (i === prev) { slides[i].classList.remove('is-on'); slides[i].classList.add('is-out'); }
        else { slides[i].classList.add('is-park'); slides[i].classList.remove('is-on', 'is-out'); }
      }
      schedule();
    }
    function schedule() {
      clearTimeout(timer);
      if (rotate && visible) timer = setTimeout(function () { show(cur + 1); }, stepMs);
    }
    if (slides.length) show(0);

    /* pause while the hero is off-screen */
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) schedule(); else clearTimeout(timer);
      }).observe(root);
    }

    /* the arrow from "Kenya" to the form: it starts just after the word, arcs over the gap and
       points at the card's title, measured again when the window or the fonts change */
    var arrow = root.querySelector('.ch-arrow'), key = root.querySelector('.ch-key'), side = root.querySelector('.ch-side');
    if (arrow && key && side) {
      var aim = side.querySelector('.ch-offer__title');
      var line = arrow.querySelector('.ch-arrow__line'), head = arrow.querySelector('.ch-arrow__head');
      var r1 = function (n) { return Math.round(n * 10) / 10; };
      var place = function () {
        if (getComputedStyle(arrow).display === 'none') return;
        var g = arrow.parentNode.getBoundingClientRect(), w = key.parentNode.getBoundingClientRect(),
            s = side.getBoundingClientRect(), t = (aim || side).getBoundingClientRect();
        /* it starts past the headline's longest line, so it never crosses a word above the Teal one */
        var words = key.closest ? key.closest('.ch-head') : null;
        var x0 = Math.max(w.right, words ? words.getBoundingClientRect().right : 0) - g.left + 14, y0 = w.top - g.top + key.offsetHeight * 0.5;
        var x1 = s.left - g.left - 26, y1 = (aim ? t.top + t.height / 2 : s.top + 40) - g.top;
        var d = x1 - x0;
        if (d < 70) { arrow.classList.remove('is-set'); return; }   /* too little room for a clean arrow */
        var c1x = x0 + d * 0.42, c1y = Math.min(y0, y1) - d * 0.3, c2x = x1 - d * 0.36, c2y = y1 - d * 0.14;
        line.setAttribute('d', 'M' + r1(x0) + ' ' + r1(y0) + 'C' + r1(c1x) + ' ' + r1(c1y) + ' ' + r1(c2x) + ' ' + r1(c2y) + ' ' + r1(x1) + ' ' + r1(y1));
        var a = Math.atan2(y1 - c2y, x1 - c2x), L = 12, k = 0.5;
        head.setAttribute('d', 'M' + r1(x1 - L * Math.cos(a - k)) + ' ' + r1(y1 - L * Math.sin(a - k)) + 'L' + r1(x1) + ' ' + r1(y1) +
          'L' + r1(x1 - L * Math.cos(a + k)) + ' ' + r1(y1 - L * Math.sin(a + k)));
        arrow.style.setProperty('--len', Math.ceil(line.getTotalLength ? line.getTotalLength() : 600) + 2);
        /* the gentle nudge after drawing moves the arrow a few pixels the way its head points */
        arrow.style.setProperty('--nx', r1(Math.cos(a) * 6) + 'px');
        arrow.style.setProperty('--ny', r1(Math.sin(a) * 6) + 'px');
        arrow.classList.add('is-set');
      };
      var queued = 0;
      var queue = function () { if (!queued) queued = requestAnimationFrame(function () { queued = 0; place(); }); };
      place();
      window.addEventListener('resize', queue, { passive: true });
      window.addEventListener('load', queue);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(queue);
    }

    /* every button that leads to the form takes the visitor there, ready to type */
    var firstField = root.querySelector('#ch-name');
    if (firstField) {
      Array.prototype.forEach.call(document.querySelectorAll('a[href="#crest-form"]'), function (link) {
        link.addEventListener('click', function () {
          setTimeout(function () {
            if (backBtn && form.classList.contains('is-steps')) { while (!form.classList.contains('is-first')) backBtn.click(); }
            firstField.focus({ preventScroll: true });
          }, 0);
        });
      });
    }

    /* the form in steps, and its upload checks (see initForm) */
    var form = root.querySelector('.ch-form');
    var backBtn = form && form.querySelector('.ch-back');
    initForm(form);

    if (reduce || !finePointer) return;

    /* 3. Pointer parallax on the background photos (mouse only, eased) */
    var bg = root.querySelector('.ch-slides');
    var tx = 0, ty = 0, cx = 0, cy = 0, raf = 0;
    function tick() {
      cx += (tx - cx) * 0.07; cy += (ty - cy) * 0.07;
      bg.style.setProperty('--px', cx.toFixed(2) + 'px');
      bg.style.setProperty('--py', cy.toFixed(2) + 'px');
      raf = (Math.abs(tx - cx) > 0.05 || Math.abs(ty - cy) > 0.05) ? requestAnimationFrame(tick) : 0;
    }
    function kick() { if (!raf) raf = requestAnimationFrame(tick); }
    root.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      var r = root.getBoundingClientRect();
      tx = ((e.clientX - r.left) / r.width - 0.5) * -20;
      ty = ((e.clientY - r.top) / r.height - 0.5) * -14;
      kick();
    });
    root.addEventListener('pointerleave', function () { tx = 0; ty = 0; kick(); });

    /* 4. Magnetic CTA */
    var cta = root.querySelector('.ch-cta');
    if (cta) {
      cta.addEventListener('pointermove', function (e) {
        if (e.pointerType !== 'mouse') return;
        var r = cta.getBoundingClientRect();
        var dx = (e.clientX - (r.left + r.width / 2)) / (r.width / 2);
        var dy = (e.clientY - (r.top + r.height / 2)) / (r.height / 2);
        cta.style.setProperty('--mx', (dx * 6).toFixed(1) + 'px');
        cta.style.setProperty('--my', (dy * 4).toFixed(1) + 'px');
      });
      cta.addEventListener('pointerleave', function () {
        cta.style.setProperty('--mx', '0px');
        cta.style.setProperty('--my', '0px');
      });
    }
  }

  /* ========================================================================
     THE BOOKING FORM (in the hero, and again in "Planning a Project"): one step at a time, and upload checks
     ======================================================================== */
  function initForm(form) {
    if (!form || form.getAttribute('data-crest-ready')) return;
    form.setAttribute('data-crest-ready', '1');
    /* a Contact Form 7 form: its note after sending goes to the top, where the theme's own note sits */
    var cf7 = form.classList.contains('wpcf7-form') ? form.parentNode : null;
    var note = cf7 && form.querySelector('.wpcf7-response-output');
    if (note && form.firstChild) form.insertBefore(note, form.firstChild);
    /* the form in steps: Next checks the step's fields before moving on */
    var steps = form ? form.querySelectorAll('.ch-step') : [];
    var nextBtn = form && form.querySelector('.ch-next');
    var backBtn = form && form.querySelector('.ch-back');
    var sendBtn = form && form.querySelector('.ch-submit');
    if (steps.length > 1 && nextBtn && backBtn && sendBtn) {
      var step = 0;
      var now = form.querySelector('.ch-progress__now');
      var bar = form.querySelector('.ch-progress__bar i');
      var fieldsOf = function (n) { return steps[n].querySelectorAll('input, select, textarea'); };
      var goTo = function (n, focus) {
        step = Math.max(0, Math.min(n, steps.length - 1));
        for (var i = 0; i < steps.length; i++) {
          var on = i === step;
          steps[i].classList.toggle('is-on', on);
          if (on) steps[i].removeAttribute('inert'); else steps[i].setAttribute('inert', '');
        }
        form.classList.toggle('is-first', step === 0);
        form.classList.toggle('is-last', step === steps.length - 1);
        if (now) now.textContent = step + 1;
        if (bar) bar.style.width = ((step + 1) / steps.length * 100) + '%';
        if (focus) { var first = fieldsOf(step)[0]; if (first) first.focus({ preventScroll: true }); }
      };
      /* the first field in step n that is not filled in properly, if any */
      var firstBad = function (n) {
        var f = fieldsOf(n);
        for (var k = 0; k < f.length; k++) if (!f[k].checkValidity()) return f[k];
        return null;
      };
      form.classList.add('is-steps');
      goTo(0, false);
      /* a Contact Form 7 form: back to the first step once it is sent; to the step holding a field the plugin refused */
      if (cf7) {
        cf7.addEventListener('wpcf7mailsent', function () { goTo(0, false); });
        cf7.addEventListener('wpcf7invalid', function () {
          var bad = form.querySelector('.wpcf7-not-valid');
          for (var n = 0; bad && n < steps.length; n++) if (steps[n].contains(bad)) { goTo(n, false); break; }
        });
      }

      nextBtn.addEventListener('click', function () {
        var bad = firstBad(step);
        if (bad) bad.reportValidity(); else goTo(step + 1, true);
      });
      backBtn.addEventListener('click', function () { goTo(step - 1, true); });
      /* Enter in a field moves on a step rather than sending the form early */
      form.addEventListener('keydown', function (e) {
        var t = e.target;
        if (e.key === 'Enter' && t.tagName === 'INPUT' && t.type !== 'file' && step < steps.length - 1) {
          e.preventDefault();
          nextBtn.click();
        }
      });
      /* sending: if an earlier step was changed and is now incomplete, go back to it */
      sendBtn.addEventListener('click', function (e) {
        for (var n = 0; n < steps.length; n++) {
          var bad = firstBad(n);
          if (bad) { e.preventDefault(); goTo(n, false); bad.focus(); bad.reportValidity(); return; }
        }
      });
    }

    /* uploads: check the type, number and total size before sending, so nothing typed is lost to a refused upload */
    var upload = form.querySelector('input[type="file"]');
    if (upload) {
      upload.addEventListener('change', function () {
        var types = (upload.getAttribute('accept') || '').toLowerCase().split(',');
        var maxFiles = +upload.getAttribute('data-max-files') || 0;
        var maxMb = +upload.getAttribute('data-max-mb') || 0;
        var total = 0, bad = '';
        for (var i = 0; i < upload.files.length; i++) {
          var f = upload.files[i];
          total += f.size;
          if (types.indexOf('.' + f.name.split('.').pop().toLowerCase()) < 0) bad = f.name;
        }
        var msg = '';
        if (bad) msg = bad + ' is not a file type we accept.';
        else if (maxFiles && upload.files.length > maxFiles) msg = 'Please choose up to ' + maxFiles + ' files.';
        else if (maxMb && total > maxMb * 1024 * 1024) msg = 'Your files are larger than ' + maxMb + ' MB in total.';
        upload.setCustomValidity(msg);
        if (msg) upload.reportValidity();
      });
    }
  }

  /* ========================================================================
     SITE HEADER
     ======================================================================== */
  function initHeader(header) {
    if (!header || header.getAttribute('data-crest-ready')) return;
    header.setAttribute('data-crest-ready', '1');

    var toggle = header.querySelector('.hd-toggle');
    var nav = header.querySelector('.hd-nav');

    /* scrolled state + scroll gauge */
    var ticking = false;
    function onScroll() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        var y = window.scrollY || window.pageYOffset;
        var max = document.documentElement.scrollHeight - window.innerHeight;
        header.classList.toggle('is-scrolled', y > 10);
        header.style.setProperty('--p', max > 0 ? Math.min(y / max, 1).toFixed(4) : 0);
        ticking = false;
      });
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* phone menu */
    var megas = Array.prototype.slice.call(header.querySelectorAll('.hd-item--mega'));
    function setSub(item, open) {
      item.classList.toggle('is-sub', open);
      item.querySelector('.hd-caret').setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    function setOpen(open) {
      header.classList.toggle('is-open', open);
      document.body.classList.toggle('crest-nav-open', open);
      if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!open) megas.forEach(function (m) { setSub(m, false); });
    }
    /* phone menu: a caret opens its list (one at a time); on desktop the panels open by hover or focus (CSS) */
    megas.forEach(function (item) {
      item.querySelector('.hd-caret').addEventListener('click', function () {
        if (window.innerWidth > 1100) return;
        var open = !item.classList.contains('is-sub');
        megas.forEach(function (m) { setSub(m, m === item && open); });
      });
      /* desktop: hovering one menu closes a panel held open by keyboard focus in the other */
      item.addEventListener('mouseenter', function () {
        var active = document.activeElement;
        if (active && active.closest && active.closest('.hd-item--mega') && !item.contains(active)) active.blur();
      });
    });
    /* Sectors: pointing at (or tabbing to) a group shows its items */
    var tabs = Array.prototype.slice.call(header.querySelectorAll('.hd-sx__tab'));
    var panes = header.querySelectorAll('.hd-sx__pane');
    tabs.forEach(function (tab, n) {
      function pick() {
        for (var k = 0; k < tabs.length; k++) {
          tabs[k].classList.toggle('is-on', k === n);
          panes[k].classList.toggle('is-on', k === n);
        }
      }
      tab.addEventListener('mouseenter', pick);
      tab.addEventListener('focus', pick);
    });
    /* Services and Sectors: their wide dropdowns are centred on the screen, measured from the menu item they hang from */
    var bigs = Array.prototype.slice.call(header.querySelectorAll('.hd-mega--big'));
    function placeBig() {
      var mid = document.documentElement.clientWidth / 2;
      bigs.forEach(function (panel) { panel.style.setProperty('--dd-x', (mid - panel.parentNode.getBoundingClientRect().left) + 'px'); });
    }
    if (bigs.length) {
      placeBig();
      window.addEventListener('resize', placeBig, { passive: true });
      window.addEventListener('load', placeBig);
      bigs.forEach(function (panel) { panel.parentNode.addEventListener('mouseenter', placeBig); panel.parentNode.addEventListener('focusin', placeBig); });
    }
    if (toggle) toggle.addEventListener('click', function () { setOpen(!header.classList.contains('is-open')); });

    if (nav) nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });

    /* Escape closes the phone menu */
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && header.classList.contains('is-open')) { setOpen(false); if (toggle) toggle.focus(); }
      else if (e.key === 'Escape' && document.activeElement && document.activeElement.closest && document.activeElement.closest('.hd-item--mega')) document.activeElement.blur();   /* closes the desktop panel */
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 1100 && header.classList.contains('is-open')) setOpen(false);
    }, { passive: true });
  }

  /* ========================================================================
     LANGUAGE SWITCHER  (header)
     The globe button opens the list. Picking a language stores Google Translate's own "googtrans" cookie and reloads;
     Google's translator is loaded only when that cookie asks for a language other than English, so English
     visitors never load it. Picking English clears the cookie.
     ======================================================================== */
  function initLang(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var btn = root.querySelector('.hd-lang__btn');
    var list = root.querySelector('.hd-lang__list');
    var code = root.querySelector('.hd-lang__code');
    if (!btn || !list) return;

    function current() {
      var m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]*)/);
      var parts = m ? decodeURIComponent(m[1]).split('/') : [];
      return parts[2] || 'en';
    }
    function store(lang) {
      var host = location.hostname, base = host.replace(/^www\./, '');
      var value = lang === 'en' ? '' : '/en/' + lang;
      var end = lang === 'en' ? ';expires=Thu, 01 Jan 1970 00:00:00 GMT' : ';max-age=31536000';
      [';path=/', ';path=/;domain=' + host, ';path=/;domain=.' + base].forEach(function (scope) {
        document.cookie = 'googtrans=' + value + scope + end;
      });
    }

    var lang = current();
    var items = Array.prototype.slice.call(list.querySelectorAll('button[data-lang]'));
    var name = 'English';
    items.forEach(function (item) {
      if (item.getAttribute('data-lang') === lang) { item.setAttribute('aria-current', 'true'); name = item.textContent; }
    });
    if (code) code.textContent = lang.split('-')[0].toUpperCase();
    btn.setAttribute('aria-label', 'Language: ' + name + '. Change language');

    function setOpen(open) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      list.hidden = !open;
    }
    btn.addEventListener('click', function () { setOpen(list.hidden); });
    document.addEventListener('click', function (e) { if (!root.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !list.hidden) { setOpen(false); btn.focus(); } });
    items.forEach(function (item) {
      item.addEventListener('click', function () {
        var pick = item.getAttribute('data-lang');
        setOpen(false);
        if (pick === lang) return;
        store(pick);
        location.reload();
      });
    });

    /* a language other than English was picked: load Google's translator, which reads the cookie and translates the page */
    if (lang !== 'en' && !document.getElementById('crest-gt')) {
      var holder = document.createElement('div');
      holder.id = 'crest-gt';
      document.body.appendChild(holder);
      window.crestTranslateInit = function () {
        if (window.google && google.translate) new google.translate.TranslateElement({ pageLanguage: 'en', autoDisplay: false }, 'crest-gt');
      };
      var s = document.createElement('script');
      s.src = 'https://translate.google.com/translate_a/element.js?cb=crestTranslateInit';
      s.async = true;
      document.body.appendChild(s);
    }
  }

  /* ========================================================================
     SCROLL MOTION  (home page, below the hero)
     Each block appears as it is scrolled to: headings rise and sharpen, paragraphs and cards follow one after
     another, photos settle into their frames. Two key statements light up word by word as they move up the screen.
     Nothing moves with reduced motion, and without this script everything simply shows.
     ======================================================================== */
  var REVEAL = [
    ['.cr-res__head', 'title'], ['.cr-res__lead, .cr-res__note', 'up'], ['.cr-res__grid li', 'card'],
    ['#crest-proof .pf-head', 'title'], ['#crest-proof .pf-logos li, #crest-proof .pf-stat', 'card'],
    ['#crest-intro .in-title', 'title'], ['#crest-intro .in-story__media', 'img'], ['#crest-intro .in-story__copy > p, #crest-intro .in-note > p', 'up'], ['#crest-intro .in-cta', 'card'],
    ['#crest-who .wh-photo', 'img'], ['#crest-who .wh-paras p', 'up'],
    ['#crest-why .wy-title', 'title'], ['#crest-why .wy-qs', 'card'], ['#crest-why .wy-truth, #crest-why .wy-half > *', 'up'],
    ['#crest-how .hw-title', 'title'], ['#crest-how .hw-photo', 'img'],
    ['#crest-how .hw-opening__copy .hw-body, #crest-how .hw-after .hw-body, #crest-how .hw-close-copy .hw-body', 'up'],
    ['.cc-cta--band .cc-cta__copy, .cc-cta--band .cc-cta__actions', 'up'], ['.cc-cta--card .cc-cta__card', 'card'], ['.cc-cta--line', 'card'],
    ['#crest-how .hw-mech', 'card'], ['#crest-how .hw-cta__title, #crest-how .hw-cta__points, #crest-how .hw-cta__actions', 'up'],
    ['#crest-svc .sv-title, #crest-svc .sv-sub', 'title'], ['#crest-svc .sv-phase__head, #crest-svc .sv-card', 'card'],
    ['#crest-reviews .rv-title, #crest-reviews .rv-sub', 'title'], ['#crest-reviews .rv-stage', 'card'],
    ['#crest-ask .ak-title', 'title'], ['#crest-ask .ak-copy p', 'up'], ['#crest-ask .ch-side', 'card'],
    ['#crest-faq .fq-title, #crest-faq-pm .fq-title', 'title'], ['#crest-faq .fq-item, #crest-faq-pm .fq-item', 'up'],
    ['#crest-resources .rs-title, #crest-resources .rs-sub', 'title'], ['#crest-resources .rs-item', 'card'],
    ['#crest-sides .gs-title', 'title'], ['#crest-sides .gs-name, #crest-sides .gs-body > *, #crest-sides .gs-wrong > *', 'up'], ['#crest-sides .gs-get', 'card'],
    ['#crest-guarantee .gt-title, #crest-guarantee .gt-head p', 'title'], ['#crest-guarantee .gt-means, #crest-guarantee .gt-list li, #crest-guarantee .gt-close p', 'up'],
    ['#crest-founder .fd-title', 'title'], ['#crest-founder .fd-lead, #crest-founder .fd-copy p, #crest-founder .fd-close', 'up'],
    ['#crest-win .wn-title, #crest-win .wn-sub', 'title'], ['#crest-win .wn-photo', 'img'], ['#crest-win .wn-copy p, #crest-win .wn-list li', 'up'],
    ['#crest-compare .cp-title, #crest-compare .cp-sub', 'title'], ['#crest-compare .cp-table', 'card'], ['#crest-compare .cp-close', 'up'],
    ['#crest-areas .ar-title, #crest-areas .ar-sub', 'title'], ['#crest-areas .ar-card', 'card'],
    ['#crest-voices .rv-title, #crest-voices .rv-sub', 'title'], ['#crest-voices .rv-stage', 'card'],
    ['#crest-fit .wk-title, #crest-fit .wk-sub', 'title'],
    ['#crest-diff .df-title, #crest-diff .df-sub', 'title'], ['#crest-diff .df-card', 'card'], ['#crest-diff .df-close p', 'up'],
    ['#crest-trust .tr-title', 'title'], ['#crest-trust .tr-card', 'card'],
    ['#crest-abroad .ab-title, #crest-abroad .ab-lead', 'title'], ['#crest-abroad .ab-body p, #crest-abroad .ab-pivot', 'up'], ['#crest-abroad .ab-qs', 'card'], ['#crest-abroad .ab-photo', 'img'],
    ['#crest-wrong .wr-title', 'title'], ['#crest-wrong .wr-half > *, #crest-wrong .wr-mechs__intro, #crest-wrong .wr-close__copy p', 'up'], ['#crest-wrong .wr-mech', 'card'], ['#crest-wrong .wr-photo', 'img'],
    ['#crest-pm .pm-title, #crest-pm .pm-sub', 'title'], ['#crest-pm .pm-phase__head, #crest-pm .pm-card', 'card'],
    ['#crest-say .rv-title, #crest-say .rv-sub, #crest-say-again .rv-title, #crest-say-again .rv-sub', 'title'], ['#crest-say .rv-stage, #crest-say-again .rv-stage', 'card'],
    ['#crest-edge .eg-title, #crest-edge .eg-sub', 'title'], ['#crest-edge .eg-row', 'up'], ['#crest-edge .eg-close__head, #crest-edge .eg-close__copy', 'up'],   /* the Diaspora page */
    ['#crest-consult .cs-title, #crest-consult .cs-sub', 'title'], ['#crest-consult .cs-card, #crest-consult .cs-talk', 'card'], ['#crest-consult .cs-how__item', 'up'],
    ['#crest-consult .dc-intro > *, #crest-consult .dc-get, #crest-consult .dc-fit > *', 'card'], ['#crest-consult .dc-list li', 'up']
  ];
  var SCRUB = '#crest-why .wy-goal, #crest-how .hw-mechs__intro';

  function initReveal() {
    if (!document.getElementById('crest-proof')) return;   /* home page only */
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    /* the older one-block-at-a-time markers give way to the finer list above */
    var old = document.querySelectorAll('main [data-reveal]');
    for (var o = 0; o < old.length; o++) old[o].removeAttribute('data-reveal');

    var pending = [];
    for (var r = 0; r < REVEAL.length; r++) {
      var found = document.querySelectorAll(REVEAL[r][0]);
      for (var f = 0; f < found.length; f++) {
        if (found[f].hasAttribute('data-reveal')) continue;
        found[f].setAttribute('data-reveal', REVEAL[r][1]);
        pending.push(found[f]);
      }
    }
    /* things side by side appear one after another: a short delay by place among their revealed siblings */
    for (var p = 0; p < pending.length; p++) {
      var n = 0, sib = pending[p].previousElementSibling;
      while (sib) { if (sib.hasAttribute('data-reveal')) n++; sib = sib.previousElementSibling; }
      pending[p].style.setProperty('--rv-d', (Math.min(n, 5) * 0.09).toFixed(2) + 's');
    }
    document.documentElement.classList.add('crest-reveal');

    /* key statements: each word starts faint and lights up as the line moves up the screen */
    var scrubs = Array.prototype.slice.call(document.querySelectorAll(SCRUB)), words = [];
    for (var s = 0; s < scrubs.length; s++) {
      var list = [], walker = document.createTreeWalker(scrubs[s], NodeFilter.SHOW_TEXT, null), nodes = [], t;
      while ((t = walker.nextNode())) nodes.push(t);
      for (var k = 0; k < nodes.length; k++) {
        var parts = nodes[k].nodeValue.split(/(\s+)/), frag = document.createDocumentFragment();
        for (var q = 0; q < parts.length; q++) {
          if (!parts[q]) continue;
          if (/^\s+$/.test(parts[q])) { frag.appendChild(document.createTextNode(parts[q])); continue; }
          var w = document.createElement('span');
          w.className = 'crest-w';
          w.textContent = parts[q];
          frag.appendChild(w);
          list.push(w);
        }
        nodes[k].parentNode.replaceChild(frag, nodes[k]);
      }
      words.push(list);
    }

    var ticking = false;
    function check() {
      ticking = false;
      var vh = window.innerHeight || document.documentElement.clientHeight;
      for (var i = pending.length - 1; i >= 0; i--) {
        var box = pending[i].getBoundingClientRect();
        if (box.top < vh * 0.9) {
          if (box.bottom < 0) pending[i].classList.add('rv-now');   /* passed by a jump (refresh or link): no animation */
          pending[i].classList.add('is-in');
          pending.splice(i, 1);
        }
      }
      for (var m = 0; m < scrubs.length; m++) {
        var rc = scrubs[m].getBoundingClientRect();
        var prog = (vh * 0.85 - rc.top) / (vh * 0.45 + rc.height);
        prog = Math.max(0, Math.min(1, prog));
        var lit = prog * words[m].length * 1.2;
        for (var x = 0; x < words[m].length; x++) {
          words[m][x].style.opacity = (0.22 + 0.78 * Math.max(0, Math.min(1, lit - x))).toFixed(3);
        }
      }
    }
    function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(check); } }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    window.addEventListener('load', onScroll);
    check();
  }

  /* ========================================================================
     HOME 3. THE QUESTIONS  (a tick, cross or question mark beside each; the scale fills as they are marked)
     Added by script, so without it the questions simply stay a clean list.
     ======================================================================== */
  function initQuestions(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var top = root.querySelector('.wy-top');
    var sheet = root.querySelector('.wy-qs');
    if (!top || !sheet) return;
    var rows = Array.prototype.slice.call(sheet.children);
    var marks = [
      { name: 'yes', label: 'Yes', icon: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg>' },
      { name: 'no', label: 'No', icon: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polygon points="5,2 12,9 19,2 22,5 15,12 22,19 19,22 12,15 5,22 2,19 9,12 2,5"/></svg>' },
      { name: 'unsure', label: 'Not sure', icon: '<span aria-hidden="true">?</span>' }
    ];
    function refresh() {
      var done = sheet.querySelectorAll('.wy-mark[aria-pressed="true"]').length;
      sheet.style.setProperty('--wy-p', (done / rows.length).toFixed(4));
      top.classList.toggle('is-done', done === rows.length);
    }
    rows.forEach(function (row) {
      var group = document.createElement('span');
      group.className = 'wy-marks';
      group.setAttribute('role', 'group');
      group.setAttribute('aria-label', row.textContent);
      marks.forEach(function (m) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'wy-mark wy-mark--' + m.name;
        b.setAttribute('aria-label', m.label);
        b.setAttribute('aria-pressed', 'false');
        b.innerHTML = m.icon;
        group.appendChild(b);
      });
      group.addEventListener('click', function (e) {
        var b = e.target.closest('.wy-mark');
        if (!b) return;
        var on = b.getAttribute('aria-pressed') !== 'true';
        Array.prototype.forEach.call(group.children, function (x) { x.setAttribute('aria-pressed', x === b && on ? 'true' : 'false'); });
        refresh();
      });
      /* the question's words in their own cell, the marks beside them */
      var words = document.createElement('span');
      while (row.firstChild) words.appendChild(row.firstChild);
      row.appendChild(words);
      row.appendChild(group);
    });
  }

  /* ========================================================================
     HOME 4. THE SILENT BACKGROUND VIDEO behind the four mechanisms (a muted, looping video file; see crest_mechs_video())
     Visitors who ask for reduced motion get it paused on its first frame.
     ======================================================================== */
  function initVideoBg(box) {
    if (!box || box.getAttribute('data-crest-ready')) return;
    box.setAttribute('data-crest-ready', '1');
    var video = box.querySelector('video');
    if (!video) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { video.removeAttribute('autoplay'); video.pause(); }
    else { var p = video.play(); if (p && p.catch) p.catch(function () {}); }
  }

  /* ========================================================================
     HOME 8. WHY CLIENTS TRUST US  (the photos beside the paragraphs fade from one to the next)
     ======================================================================== */
  function initTrustPhotos(box) {
    if (!box || box.getAttribute('data-crest-ready')) return;
    box.setAttribute('data-crest-ready', '1');
    var imgs = box.querySelectorAll('img');
    if (imgs.length < 2) return;
    for (var i = 0; i < imgs.length; i++) imgs[i].loading = 'eager';   /* the next photo is loaded before its turn */
    var cur = 0, visible = true;
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(box);
    setInterval(function () {
      if (!visible || document.hidden) return;
      imgs[cur].classList.remove('is-on');
      cur = (cur + 1) % imgs.length;
      imgs[cur].classList.add('is-on');
    }, 5000);
  }

  /* ========================================================================
     WHO WE WORK WITH  (each row follows the scroll: --in rises from 0 to 1 as it comes up into view,
     --out from 0 to 1 as it leaves at the top; style.css turns these into fade, rise and scale. Reduced motion: still.)
     ======================================================================== */
  function initFitScrub(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var items = root.querySelectorAll('.wk-item');
    if (!items.length) return;
    var ticking = false;
    function clamp(v) { return v < 0 ? 0 : v > 1 ? 1 : v; }
    function ease(t) { return 1 - Math.pow(1 - t, 3); }
    function update() {
      ticking = false;
      var vh = window.innerHeight;
      for (var i = 0; i < items.length; i++) {
        var r = items[i].getBoundingClientRect();
        if (r.bottom < -vh || r.top > vh * 2) continue;
        /* in: from the row's top edge at the screen's foot to its top edge halfway up the screen */
        var tin = ease(clamp((vh - r.top) / (vh * .5)));
        /* out: from the row's bottom edge at 35% of the screen to its bottom edge at the top (the last one stays) */
        var tout = i === items.length - 1 ? 0 : clamp((vh * .35 - r.bottom) / (vh * .35));
        items[i].style.setProperty('--in', tin.toFixed(3));
        items[i].style.setProperty('--out', (tout * tout).toFixed(3));
      }
    }
    function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
    root.classList.add('wk-fx');
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
  }

  /* ========================================================================
     AUTO SLIDER  (client quotes and hero logos: moves one item at a time on its own, loops forever, keeps going on hover)
     ======================================================================== */
  function autoSlide(box, track, everyMs) {
    /* reduced motion: leave the items still and wrapped, so every one is visible */
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var originals = Array.prototype.slice.call(track.children);
    var count = originals.length, index = 0, timer = 0, visible = true, busy = false;

    /* a copy of the cards after the originals, so moving past the last one carries on into the first */
    for (var i = 0; i < count; i++) {
      var c = originals[i].cloneNode(true);
      c.setAttribute('aria-hidden', 'true');
      track.appendChild(c);
    }
    box.classList.add('is-slider');

    function step() { return originals[0].getBoundingClientRect().width + parseFloat(getComputedStyle(originals[0]).marginRight || 0); }
    function place(animate) {
      track.classList.toggle('no-anim', !animate);
      track.style.transform = 'translate3d(' + (-index * step()) + 'px,0,0)';
    }
    function settle() {
      busy = false;
      if (index >= count) { index -= count; place(false); }                                /* wrap forwards */
    }
    var guard = 0;
    function next() {
      if (busy) return;
      index += 1;
      busy = true;
      place(true);
      clearTimeout(guard); guard = setTimeout(settle, 1000);                              /* in case transitionend never fires */
    }
    track.addEventListener('transitionend', function (e) { if (e.target === track) { clearTimeout(guard); settle(); } });

    function schedule() {
      clearTimeout(timer);
      if (visible && live) timer = setTimeout(function () { next(); schedule(); }, everyMs);   /* only once the visitor has moved */
    }

    window.addEventListener('resize', function () { place(false); }, { passive: true });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) schedule(); else clearTimeout(timer);
      }).observe(box);
    }
    place(false);
    onLive(schedule);   /* the sliding starts once the visitor has moved */
  }

  /* HOME 6. Client quotes */
  function initReviews(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var stage = root.querySelector('.rv-stage');
    var cards = root.querySelectorAll('.rv-card');
    if (!stage || cards.length < 2) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var arrow = '<svg viewBox="0 0 22 14" aria-hidden="true" focusable="false"><polygon points="0,5.5 15,5.5 11,1.5 13,0 22,7 13,14 11,12.5 15,8.5 0,8.5"/></svg>';

    /* the arrows and one dot per quote */
    var nav = document.createElement('div');
    nav.className = 'rv-nav';
    var prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'rv-arrow rv-arrow--prev';
    prev.setAttribute('aria-label', 'Previous');
    prev.innerHTML = arrow;
    var dots = document.createElement('div');
    dots.className = 'rv-dots';
    var next = document.createElement('button');
    next.type = 'button';
    next.className = 'rv-arrow rv-arrow--next';
    next.setAttribute('aria-label', 'Next');
    next.innerHTML = arrow;
    var dotEls = [];
    for (var i = 0; i < cards.length; i++) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'rv-dot';
      d.setAttribute('aria-label', (i + 1) + ' of ' + cards.length);
      d.addEventListener('click', (function (n) { return function () { show(n); restart(); }; })(i));
      dots.appendChild(d);
      dotEls.push(d);
    }
    nav.appendChild(prev);
    nav.appendChild(dots);
    nav.appendChild(next);
    stage.appendChild(nav);
    stage.classList.add('is-ready');

    /* the stage bar above the panel: lights the stage of the quote on show; picking a stage jumps to its first quote */
    var bar = root.querySelector('.rv-steps');
    var tabs = bar ? bar.querySelectorAll('.rv-step') : [];
    if (bar) {
      bar.hidden = false;
      Array.prototype.forEach.call(tabs, function (tab) {
        tab.addEventListener('click', function () {
          for (var c = 0; c < cards.length; c++) {
            if (cards[c].getAttribute('data-stage') === tab.getAttribute('data-stage')) { show(c); restart(); return; }
          }
        });
      });
    }

    var cur = -1;
    function show(n) {
      n = (n + cards.length) % cards.length;
      if (n === cur) return;
      cur = n;
      for (var k = 0; k < cards.length; k++) {
        var on = k === n;
        cards[k].classList.toggle('is-on', on);
        cards[k].setAttribute('aria-hidden', on ? 'false' : 'true');
        dotEls[k].setAttribute('aria-current', on ? 'true' : 'false');
      }
      var st = cards[n].getAttribute('data-stage');
      for (var t = 0; t < tabs.length; t++) tabs[t].setAttribute('aria-pressed', tabs[t].getAttribute('data-stage') === st ? 'true' : 'false');
    }
    prev.addEventListener('click', function () { show(cur - 1); restart(); });
    next.addEventListener('click', function () { show(cur + 1); restart(); });
    show(0);

    /* moves on by itself every few seconds, resting while pointed at, focused or off screen (never with reduced motion) */
    var timer = 0, paused = false, visible = true;
    function restart() {
      clearInterval(timer);
      if (reduce) return;
      timer = setInterval(function () { if (!paused && visible && !document.hidden) show(cur + 1); }, 4000);   /* the next quote after 4 seconds */
    }
    stage.addEventListener('mouseenter', function () { paused = true; });
    stage.addEventListener('mouseleave', function () { paused = false; });
    stage.addEventListener('focusin', function () { paused = true; });
    stage.addEventListener('focusout', function () { paused = false; });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(stage);
    }
    restart();
  }

  /* HOME 1. Hero logos: four in view, sliding once there are at least four to fill the row */
  function initLogos(box) {
    if (!box || box.getAttribute('data-crest-ready')) return;
    box.setAttribute('data-crest-ready', '1');
    var track = box.querySelector('ul');
    if (!track || track.children.length < 4) return;
    autoSlide(box, track, 3000);
  }

  /* ========================================================================
     THE BOOKING POP-UP  (front.php): every "Book Free Project Cost Review" button opens it instead of jumping to the hero form.
     It starts on the form's first step with the first field ready; ×, a click outside or Esc closes it and returns to the button.
     Without this script the buttons simply go to the hero form.
     ======================================================================== */
  function initPopup(pop) {
    if (!pop || pop.getAttribute('data-crest-ready')) return;
    pop.setAttribute('data-crest-ready', '1');
    var panel = pop.querySelector('.pp-panel');
    var closeBtn = pop.querySelector('.pp-close');
    var form = pop.querySelector('.ch-form');
    var back = form && form.querySelector('.ch-back');
    var first = pop.querySelector('#pp-name');
    var opener = null, logos = false;
    initForm(form);
    pop.hidden = false;   /* from here on it is hidden by its styles until opened */

    function open(trigger) {
      opener = trigger;
      if (!logos) { logos = true; initLogos(pop.querySelector('.ch-logos')); }
      if (back && form.classList.contains('is-steps')) { while (!form.classList.contains('is-first')) back.click(); }
      pop.classList.add('is-open');
      pop.setAttribute('aria-hidden', 'false');
      document.documentElement.classList.add('crest-pop-open');
      panel.scrollTop = 0;
      setTimeout(function () { if (first) first.focus({ preventScroll: true }); else closeBtn.focus(); }, 80);
    }
    function close() {
      pop.classList.remove('is-open');
      pop.setAttribute('aria-hidden', 'true');
      document.documentElement.classList.remove('crest-pop-open');
      if (opener && opener.focus) opener.focus({ preventScroll: true });
    }

    /* caught before the buttons' own handlers, so the page does not jump to the hero form */
    document.addEventListener('click', function (e) {
      var link = e.target.closest ? e.target.closest('a[href="#crest-form"]') : null;
      if (!link || pop.contains(link) || link.classList.contains('sv-more') || link.classList.contains('wk-more')) return;
      e.preventDefault();
      e.stopPropagation();
      open(link);
    }, true);
    closeBtn.addEventListener('click', close);
    pop.addEventListener('click', function (e) { if (e.target === pop) close(); });
    document.addEventListener('keydown', function (e) {
      if (!pop.classList.contains('is-open')) return;
      if (e.key === 'Escape') { close(); return; }
      if (e.key !== 'Tab') return;
      /* keep the keyboard inside the pop-up */
      var items = Array.prototype.filter.call(panel.querySelectorAll('a[href],button,input,select,textarea'), function (el) {
        return !el.disabled && el.tabIndex !== -1 && el.offsetParent !== null;
      });
      if (!items.length) return;
      var firstItem = items[0], lastItem = items[items.length - 1];
      if (e.shiftKey && document.activeElement === firstItem) { e.preventDefault(); lastItem.focus(); }
      else if (!e.shiftKey && document.activeElement === lastItem) { e.preventDefault(); firstItem.focus(); }
    });
  }

  /* ========================================================================
     THE CALL BAR  (footer.php, #crest-bar: fixed to the foot of the screen; the page and the Back to top button keep clear of it
     through --crest-bar-h; its × closes it for the rest of the visit)
     ======================================================================== */
  function initBar(bar) {
    if (!bar || bar.getAttribute('data-crest-ready')) return;
    bar.setAttribute('data-crest-ready', '1');
    var root = document.documentElement, off = false;
    try { off = sessionStorage.getItem('crestBar') === 'off'; } catch (e) {}
    function size() { root.style.setProperty('--crest-bar-h', off ? '0px' : bar.offsetHeight + 'px'); }
    if (off) bar.classList.add('is-off', 'no-anim');
    size();
    window.addEventListener('resize', size, { passive: true });
    if (window.ResizeObserver) new ResizeObserver(size).observe(bar);
    var close = bar.querySelector('.crest-bar__close');
    if (close) close.addEventListener('click', function () {
      off = true;
      bar.classList.add('is-off');
      size();
      try { sessionStorage.setItem('crestBar', 'off'); } catch (e) {}
    });
  }

  /* ========================================================================
     SITE FOOTER  (Back to top: smooth scroll unless reduced motion)
     ======================================================================== */
  function initFooter(footer) {
    if (!footer || footer.getAttribute('data-crest-ready')) return;
    footer.setAttribute('data-crest-ready', '1');
    /* the Services and Sectors groups: one open at a time in each column (browsers that know the name attribute do this themselves) */
    Array.prototype.forEach.call(footer.querySelectorAll('.ft-acc'), function (acc) {
      acc.addEventListener('toggle', function (e) {
        var d = e.target;
        if (!d || d.tagName !== 'DETAILS' || !d.open) return;
        Array.prototype.forEach.call(acc.querySelectorAll('details[open]'), function (o) { if (o !== d) o.open = false; });
      }, true);
    });
    var top = footer.querySelector('.ft-top');
    if (!top) return;
    /* the floating button appears once the visitor has scrolled down a screen */
    top.classList.add('is-auto');
    var ticking = false;
    function onScroll() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        top.classList.toggle('is-on', (window.scrollY || window.pageYOffset) > window.innerHeight * 0.8);
        ticking = false;
      });
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    top.addEventListener('click', function (e) {
      e.preventDefault();
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
  }

  /* ========================================================================
     HOME 18. THE QUESTIONS AND ANSWERS  (one answer open at a time; the first starts open)
     Without this script every answer simply shows.
     ======================================================================== */
  function initFaq(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var items = Array.prototype.slice.call(root.querySelectorAll('.fq-item'));
    if (!items.length) return;
    function set(item, open) {
      item.classList.toggle('is-open', open);
      item.querySelector('.fq-q button').setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    items.forEach(function (item, i) {
      set(item, i === 0);
      item.querySelector('.fq-q button').addEventListener('click', function () {
        var open = !item.classList.contains('is-open');
        items.forEach(function (x) { set(x, x === item && open); });
      });
    });
    root.classList.add('is-js');
  }

  /* ========================================================================
     CAREERS: "Apply" beside a role picks that role in the application form and goes to it, ready to type; the CV is checked before
     sending (see initForm). Without this script the links simply go to the form.
     ======================================================================== */
  function initApply(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var form = root.querySelector('.cr-form');
    if (!form) return;
    initForm(form);
    var select = form.querySelector('select[name="crest_a_role"]');
    var first = form.querySelector('#cr-name');
    Array.prototype.forEach.call(root.querySelectorAll('.cr-job__apply'), function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        if (select) select.value = link.getAttribute('data-role') || '';
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        form.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        if (first) setTimeout(function () { first.focus({ preventScroll: true }); }, reduce ? 0 : 450);
      });
    });
  }

  /* ========================================================================
     KNOWLEDGE BASE: the topic index lights the topic on screen (aria-current). Without this script the index simply links to each topic.
     ======================================================================== */
  function initKbNav(root) {
    if (!root || root.getAttribute('data-crest-ready') || !('IntersectionObserver' in window)) return;
    root.setAttribute('data-crest-ready', '1');
    var links = {};
    Array.prototype.forEach.call(root.querySelectorAll('.kb-nav a'), function (a) { links[a.getAttribute('href').slice(1)] = a; });
    var current = null;
    function light(id) {
      if (id === current || !links[id]) return;
      if (current && links[current]) links[current].removeAttribute('aria-current');
      links[id].setAttribute('aria-current', 'true');
      current = id;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) light(e.target.id); });
    }, { rootMargin: '-35% 0px -60% 0px' });
    Array.prototype.forEach.call(root.querySelectorAll('.kb-group'), function (g) { io.observe(g); });
  }

  /* ========================================================================
     WHO IT IS FOR  (the last two paragraphs behind "Read more"; it opens smoothly and can close again)
     Without this script all four paragraphs simply show.
     ======================================================================== */
  function initMore(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var mores = root.querySelectorAll('.wh-more');   /* usually one; the Commercial Buildings page's free review has two, opened together */
    var btn = root.querySelector('.wh-toggle');
    if (!mores.length || !btn) return;
    var label = btn.querySelector('span');
    function each(fn) { Array.prototype.forEach.call(mores, fn); }
    btn.hidden = false;
    root.classList.add('is-js');
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      label.textContent = open ? (btn.getAttribute('data-less') || 'Show less') : (btn.getAttribute('data-more') || 'Read more');
      btn.title = label.textContent;
      if (open) {
        each(function (more) {
          more.classList.add('is-open');
          more.style.maxHeight = more.scrollHeight + 'px';
        });
      } else {
        each(function (more) {
          more.style.maxHeight = more.scrollHeight + 'px';
          void more.offsetHeight;
          more.style.maxHeight = '';
          more.classList.remove('is-open');
        });
        var top = root.getBoundingClientRect().top;
        if (top < 0) window.scrollTo({ top: window.pageYOffset + top - 90, behavior: 'smooth' });
      }
    });
    /* once open, let it grow with the page (a resized window rewraps the text) */
    each(function (more) {
      more.addEventListener('transitionend', function () { if (more.classList.contains('is-open')) more.style.maxHeight = 'none'; });
    });
  }

  /* ========================================================================
     COMPARE YOUR OPTIONS  (the table shows its first three options; the round button under it opens the rest)
     The table is clipped just below the third row, so it still reads as a whole table. Without this script it all shows.
     ======================================================================== */
  function initRows(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var box = root.querySelector('.cp-table');
    var table = box && box.querySelector('table');
    var btn = root.querySelector('.wh-toggle');
    var rows = table ? table.querySelectorAll('tbody tr') : [];
    var SHOW = parseInt(box && box.getAttribute('data-show'), 10) || 3;   /* the Commercial Buildings page shows two options (data-show="2") */
    if (!btn || rows.length <= SHOW) return;
    var label = btn.querySelector('span');
    var open = false;
    function shut() {
      var last = rows[SHOW - 1];
      return box.clientTop + table.offsetTop + last.offsetTop + last.offsetHeight + (parseFloat(getComputedStyle(box).borderBottomWidth) || 0);
    }
    function hideRest(hidden) {
      for (var i = SHOW; i < rows.length; i++) {
        if (hidden) rows[i].setAttribute('aria-hidden', 'true'); else rows[i].removeAttribute('aria-hidden');
      }
    }
    root.classList.add('is-js');
    btn.hidden = false;
    box.style.maxHeight = shut() + 'px';
    hideRest(true);
    btn.addEventListener('click', function () {
      open = !open;
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      label.textContent = open ? (btn.getAttribute('data-less') || 'Show less') : (btn.getAttribute('data-more') || 'Read more');
      btn.title = label.textContent;
      hideRest(!open);
      root.classList.toggle('is-open', open);
      if (open) {
        box.style.maxHeight = box.scrollHeight + 'px';
      } else {
        box.style.maxHeight = box.scrollHeight + 'px';
        void box.offsetHeight;
        box.style.maxHeight = shut() + 'px';
        var top = box.getBoundingClientRect().top;
        if (top < 0) window.scrollTo({ top: window.pageYOffset + top - 120, behavior: 'smooth' });
      }
    });
    box.addEventListener('transitionend', function (e) { if (e.target === box && open) box.style.maxHeight = 'none'; });
    window.addEventListener('resize', function () { if (!open) box.style.maxHeight = shut() + 'px'; }, { passive: true });
  }

  /* ========================================================================
     CONSTRUCTION INDEX: the leaderboard's search, "Project type" filter and sorting (each heading sorts its column, again to reverse);
     the search under "Explore the findings" fills in the leaderboard's search and moves down to it.
     Without this script the whole table simply shows, in rank order.
     ======================================================================== */
  function initIndex(root) {
    if (!root || root.getAttribute('data-crest-ready')) return;
    root.setAttribute('data-crest-ready', '1');
    var board = root.querySelector('#ci-board');
    var table = board && board.querySelector('.ci-table table');
    if (!table || !table.tBodies[0]) return;
    var body = table.tBodies[0];
    var rows = Array.prototype.slice.call(body.rows).filter(function (r) { return !r.classList.contains('ci-pending-row'); });   /* the "Coming soon" row is not an entry */
    var q = board.querySelector('#ci-q');
    var type = board.querySelector('#ci-type');
    var empty = board.querySelector('.ci-empty');
    var tools = board.querySelector('.ci-tools');
    if (tools) tools.hidden = false;
    function norm(s) { return (s || '').toLowerCase().replace(/\s+/g, ' ').trim(); }
    function apply() {
      var t = norm(q && q.value), ty = type ? type.value : '', shown = 0;
      rows.forEach(function (r) {
        var ok = (!t || norm(r.textContent).indexOf(t) > -1) && (!ty || r.getAttribute('data-type') === ty);
        r.hidden = !ok;
        if (ok) shown++;
      });
      if (empty) empty.hidden = shown > 0 || !rows.length;   /* no entries yet: the "Coming soon" row stays, with no "no results" line */
    }
    if (q) q.addEventListener('input', apply);
    if (type) type.addEventListener('change', apply);

    function cell(r, i) { return r.cells[i] ? (r.cells[i].textContent || '').trim() : ''; }
    function num(s) { var m = s.replace(/,/g, '').match(/-?\d+(\.\d+)?/); return m ? parseFloat(m[0]) : NaN; }
    var heads = table.tHead ? table.tHead.rows[0].cells : [];
    Array.prototype.forEach.call(heads, function (th, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'ci-sort';
      b.innerHTML = '<span>' + th.innerHTML + '</span><i aria-hidden="true"></i>';
      th.innerHTML = '';
      th.appendChild(b);
      th.setAttribute('aria-sort', i === 0 ? 'ascending' : 'none');
      b.addEventListener('click', function () {
        var dir = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
        Array.prototype.forEach.call(heads, function (h) { h.setAttribute('aria-sort', 'none'); });
        th.setAttribute('aria-sort', dir);
        var numeric = rows.every(function (r) { var v = cell(r, i); return v === '' || !isNaN(num(v)); });
        rows.sort(function (a, c) {
          var x = cell(a, i), y = cell(c, i), d;
          if (numeric) {
            var nx = num(x), ny = num(y);
            if (isNaN(nx)) return 1;
            if (isNaN(ny)) return -1;
            d = nx - ny;
          } else {
            d = x.localeCompare(y);
          }
          return dir === 'ascending' ? d : -d;
        });
        rows.forEach(function (r) { body.appendChild(r); });
      });
    });

    var find = root.querySelector('#ci-explore .ci-find');
    if (find && q) {
      var input = find.querySelector('input');
      find.hidden = false;
      find.addEventListener('submit', function (e) {
        e.preventDefault();
        q.value = input.value;
        apply();
        var top = board.getBoundingClientRect().top + window.pageYOffset - 100;
        window.scrollTo({ top: top, behavior: 'smooth' });
      });
    }
  }

  /* ========================================================================
     Boot
     ======================================================================== */
  function initAll(scope) {
    /* what is on screen first, straight away */
    initHeader(document.getElementById('crest-header'));
    initLang(document.querySelector('#crest-header .hd-lang'));
    initBar(document.getElementById('crest-bar'));   /* the call bar at the foot of the screen */
    var heroes = (scope || document).querySelectorAll('#crest-hero');
    for (var i = 0; i < heroes.length; i++) initHero(heroes[i]);
    initLogos(document.querySelector('#crest-hero .ch-logos'));   /* after initHero, so it measures the hero at its final width */
    initPopup(document.getElementById('crest-pop'));

    /* the rest of the page, a section or two per short task, so no single task holds the page up */
    var later = [
      function () { initFooter(document.getElementById('crest-footer')); initForm(document.querySelector('#crest-ask .ch-form')); initLogos(document.querySelector('#crest-ask .ch-logos')); },   /* the same card in "Planning a Project" */
      function () {
        initReviews(document.getElementById('crest-reviews'));
        initReviews(document.getElementById('crest-voices'));
        initReviews(document.getElementById('crest-say'));   /* the Diaspora page */
        initReviews(document.getElementById('crest-say-again'));   /* the Diaspora page, near its close */
      },
      function () { initTrustPhotos(document.querySelector('#crest-trust .tr-photo')); initFitScrub(document.getElementById('crest-fit')); initQuestions(document.getElementById('crest-why')); },
      function () {
        initFaq(document.getElementById('crest-faq'));
        initFaq(document.getElementById('crest-faq-pm'));   /* the FAQs page: its second list of questions */
        initApply(document.getElementById('cr-roles'));   /* the Careers page: the roles and the application form */
        initKbNav(document.getElementById('kb-topics'));   /* the Knowledge Base page: the topic index */
      },
      function () {
        initMore(document.getElementById('crest-who'));
        initMore(document.getElementById('crest-trust'));
        initMore(document.getElementById('crest-founder'));
        initMore(document.getElementById('crest-edge'));   /* the Contractors page: rows 04-06 of the numbered rows */
        initMore(document.getElementById('fq-process'));   /* the FAQs page: steps 4-9 of "How the Process Works" */
        initMore(document.getElementById('pr-how'));   /* the Project Cost Review page: steps 4-6 of "How Does the Free Review Work" */
        initMore(document.getElementById('crest-consult'));   /* the Commercial Buildings page: points 05-08 and the rest of the free review */
        initMore(document.getElementById('crest-wrong'));   /* the Residential page: the four mechanisms and the closing paragraphs */
        initMore(document.getElementById('crest-fit'));   /* the Residential page: the last three views */
        initMore(document.querySelector('#crest-abroad .ab-story--more'));   /* the Developers page: the paragraphs beside the photo */
        Array.prototype.forEach.call(document.querySelectorAll('#crest-sides .gs-side'), initMore);
      },
      function () { initRows(document.getElementById('crest-compare')); initIndex(document.querySelector('.crest-construction-index')); initVideoBg(document.querySelector('#crest-how .hw-mechs__video')); },   /* the Construction Index page: the leaderboard */
      function () { initReveal(); }
    ];
    setTimeout(function run() {
      var fn = later.shift();
      if (!fn) return;
      fn();
      setTimeout(run, 0);
    }, 0);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { initAll(); });
  else initAll();

})();
