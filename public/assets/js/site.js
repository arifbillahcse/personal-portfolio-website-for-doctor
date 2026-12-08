/* ==========================================================================
   Public site — interactions & animations (vanilla JS, no build step).
   Content and language are rendered by Laravel; this file only adds
   motion, the live "open now" badge, video embeds and form helpers.
   Server data arrives in window.SITE (see layouts/site.blade.php).
   ========================================================================== */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const SITE = window.SITE || { locale: 'en', schedule: [], strings: {}, days: {}, closedWeekdays: [] };
  const bn = SITE.locale === 'bn';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const BN_DIGITS = '০১২৩৪৫৬৭৮৯';
  const toBn = (s) => String(s).replace(/\d/g, (d) => BN_DIGITS[d]);
  const digits = (s) => (bn ? toBn(s) : String(s));

  /* ---------- 1. Lung / bronchial-tree drawing (seeded) ---------- */
  const LOBE_L = 'M88 34C66 24 38 46 28 80C18 114 20 150 40 163C58 174 84 166 89 148C93 128 93 80 88 34Z';
  const LOBE_R = 'M112 34C134 24 162 46 172 80C182 114 180 150 160 163C142 174 116 166 111 148C107 128 107 80 112 34Z';
  const seeded = (seed) => () => ((seed = (seed * 16807) % 2147483647) / 2147483647);

  function grow(x, y, a, len, depth, max, out, tips, rnd) {
    const x2 = x + Math.sin(a) * len;
    const y2 = y + Math.cos(a) * len;
    const bend = (rnd() - 0.5) * len * 0.3;
    const cx = (x + x2) / 2 + Math.cos(a) * bend;
    const cy = (y + y2) / 2 - Math.sin(a) * bend;
    out.push({ d: `M${x.toFixed(1)} ${y.toFixed(1)}Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`, depth });
    if (depth >= max) { tips.push([x2, y2, depth]); return; }
    const spread = 0.34 + rnd() * 0.2;
    const k = 0.7 + rnd() * 0.08;
    grow(x2, y2, a - spread, len * k, depth + 1, max, out, tips, rnd);
    grow(x2, y2, a + spread * (0.9 + rnd() * 0.25), len * k, depth + 1, max, out, tips, rnd);
  }

  function buildLungs(svg, variant) {
    const rnd = seeded(variant === 'big' ? 1234 : 4242);
    const maxDepth = variant === 'mini' ? 3 : variant === 'big' ? 5 : 4;
    const branches = []; const tips = [];
    grow(84, 86, -0.5, 24, 1, maxDepth, branches, tips, rnd);
    grow(84, 84, -2.25, 15, 2, maxDepth, branches, tips, rnd);
    grow(116, 86, 0.5, 24, 1, maxDepth, branches, tips, rnd);
    grow(116, 84, 2.25, 15, 2, maxDepth, branches, tips, rnd);
    const uid = Math.random().toString(36).slice(2, 8);
    const w = (d) => Math.max(0.7, 2.4 - d * 0.38);
    let html = `<defs><clipPath id="lc-${uid}"><path d="${LOBE_L}"/><path d="${LOBE_R}"/></clipPath></defs><g class="breathe">`;
    html += `<path class="lobe draw" pathLength="1" style="--dl:.1s" d="${LOBE_L}"/><path class="lobe draw" pathLength="1" style="--dl:.25s" d="${LOBE_R}"/>`;
    html += `<g clip-path="url(#lc-${uid})">`;
    branches.forEach((b) => { html += `<path class="airway draw" pathLength="1" stroke-width="${w(b.depth).toFixed(2)}" style="--dl:${(0.7 + b.depth * 0.22).toFixed(2)}s" d="${b.d}"/>`; });
    tips.forEach(([x, y, d]) => { html += `<circle class="tip" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${variant === 'big' ? 1.3 : 1.9}" style="--dl:${(1.5 + d * 0.15).toFixed(2)}s"/>`; });
    html += '</g><path class="trachea draw" pathLength="1" style="--dl:0s" d="M100 4V64"/>';
    html += '<path class="trachea draw" pathLength="1" style="--dl:.45s" d="M100 64C97 74 91 80 84 86"/>';
    html += '<path class="trachea draw" pathLength="1" style="--dl:.45s" d="M100 64C103 74 109 80 116 86"/></g>';
    svg.classList.add('lungs');
    svg.innerHTML = html;
  }
  $$('svg[data-lungs]').forEach((svg) => buildLungs(svg, svg.dataset.lungs || 'card'));

  // The chest for the homepage About (svg[data-chest], viewBox 400 x 440): seven pairs of ribs,
  // collarbones and sternum, the lungs with a bronchial tree, the trachea with its rings and air
  // running down it, and the diaphragm. Drawn in by .is-drawn like the lungs above.
  const CHEST_L = 'M156 74C124 80 98 132 90 204C84 258 86 306 98 332C124 344 162 336 186 320C190 272 189 220 185 172C183 128 175 90 156 74Z';
  const CHEST_R = 'M244 74C276 80 302 132 310 204C316 258 314 306 302 332C276 344 240 338 214 320C222 300 230 286 228 268C216 250 212 214 215 172C217 128 225 90 244 74Z';
  function buildChest(svg) {
    const rnd = seeded(97);
    const branches = []; const tips = [];
    grow(176, 168, -0.5, 40, 1, 5, branches, tips, rnd);
    grow(174, 162, -2.25, 24, 2, 5, branches, tips, rnd);
    grow(224, 168, 0.5, 40, 1, 5, branches, tips, rnd);
    grow(226, 162, 2.25, 24, 2, 5, branches, tips, rnd);
    const uid = Math.random().toString(36).slice(2, 8);
    let html = `<defs><clipPath id="cc-${uid}"><path d="${CHEST_L}"/><path d="${CHEST_R}"/></clipPath></defs>`;
    for (let i = 0; i < 7; i += 1) {
      const y = 96 + i * 35; const xe = 92 - i * 3; const ye = y + 34 + i * 3; const dl = `--dl:${(i * 0.08).toFixed(2)}s`;
      html += `<path class="rib draw" pathLength="1" style="${dl}" d="M193 ${y}C164 ${y - 14} ${120 - i * 3} ${y - 8} ${xe} ${ye}"/>`;
      html += `<path class="rib draw" pathLength="1" style="${dl}" d="M207 ${y}C236 ${y - 14} ${280 + i * 3} ${y - 8} ${400 - xe} ${ye}"/>`;
    }
    html += '<path class="bone draw" pathLength="1" d="M196 64C176 52 140 52 106 66M204 64C224 52 260 52 294 66"/><path class="bone draw" pathLength="1" d="M194 72Q200 64 206 72V250Q200 260 194 250Z"/>';
    html += `<g class="lobes"><path class="lobe draw" pathLength="1" style="--dl:.1s" d="${CHEST_L}"/><path class="lobe draw" pathLength="1" style="--dl:.25s" d="${CHEST_R}"/><g clip-path="url(#cc-${uid})">`;
    branches.forEach((b) => { html += `<path class="airway draw" pathLength="1" stroke-width="${Math.max(0.6, 2.6 - b.depth * 0.42).toFixed(2)}" style="--dl:${(0.5 + b.depth * 0.2).toFixed(2)}s" d="${b.d}"/>`; });
    tips.forEach(([x, y], i) => { html += `<circle class="tip" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="1.9" style="--dl:${(1.6 + (i % 3) * 0.3).toFixed(2)}s"/>`; });
    html += '</g></g><path class="trachea draw" pathLength="1" d="M192 14V138C189 150 182 160 172 168M208 14V138C211 150 218 160 228 168M196 146Q200 140 204 146"/>';
    for (let y = 22; y < 136; y += 11) html += `<path class="ring" d="M193 ${y}Q200 ${y + 3.5} 207 ${y}"/>`;
    html += '<path class="flow" style="--dl:2s" d="M200 0V140C198 152 188 160 176 168"/><path class="flow" style="--dl:2s;animation-delay:.7s" d="M200 0V140C202 152 212 160 224 168"/>';
    html += '<path class="dia" d="M84 352C130 320 176 324 200 340C224 324 270 320 316 352"/>';
    svg.classList.add('chest');
    svg.innerHTML = html;
  }
  $$('svg[data-chest]').forEach(buildChest);

  // Text on a circle (the About seal, textPath[data-ring]): fit it to its ring once the fonts are
  // in, whatever the language or font. Near the ring's length the letter spacing takes up the
  // difference; far from it the font size moves too, so Bangla never ends up strung out.
  function fitRing(tp) {
    const text = tp.parentNode;
    const ring = Number(tp.dataset.ring);
    tp.removeAttribute('textLength');
    text.style.fontSize = '';
    const natural = text.getComputedTextLength();
    if (natural && ring) {
      const ratio = ring / natural;
      if (ratio < 0.85 || ratio > 1.2) {
        const size = parseFloat(getComputedStyle(text).fontSize) * Math.min(Math.max(ratio, 0.75), 1.3);
        text.style.fontSize = `${size.toFixed(2)}px`;
      }
    }
    tp.setAttribute('textLength', ring);
  }
  const rings = $$('textPath[data-ring]');
  rings.forEach(fitRing);
  if (rings.length && document.fonts) document.fonts.ready.then(() => rings.forEach(fitRing));

  /* ---------- 2. Hero title: animated in CSS (keeps LCP fast) ---------- */

  /* ---------- 3. Live chamber status (Asia/Dhaka) ---------- */
  function timeLabel(hhmm) {
    const [h, m] = hhmm.slice(0, 5).split(':').map(Number);
    const h12 = h % 12 || 12;
    const mm = String(m).padStart(2, '0');
    if (bn) {
      const period = h < 4 ? 'রাত' : h < 6 ? 'ভোর' : h < 12 ? 'সকাল' : h < 15 ? 'দুপুর' : h < 18 ? 'বিকাল' : h < 20 ? 'সন্ধ্যা' : 'রাত';
      return `${period} ${toBn(m === 0 ? `${h12}টা` : `${h12}:${mm}`)}`;
    }
    return `${m === 0 ? h12 : `${h12}:${mm}`} ${h < 12 ? 'AM' : 'PM'}`;
  }
  function dhakaNow() {
    const parts = new Intl.DateTimeFormat('en-US', {
      timeZone: SITE.timezone || 'Asia/Dhaka', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23', year: 'numeric', month: '2-digit', day: '2-digit',
    }).formatToParts(new Date());
    const get = (t) => (parts.find((p) => p.type === t) || {}).value;
    return {
      day: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday')),
      time: `${get('hour')}:${get('minute')}`,
      iso: `${get('year')}-${get('month')}-${get('day')}`,
    };
  }
  const hoursFor = (day) => {
    const s = (SITE.schedule || []).find((x) => Number(x.day) === day);
    return s ? { opens: s.opens.slice(0, 5), closes: s.closes.slice(0, 5) } : null;
  };
  const fill = (tpl, vars) => Object.keys(vars).reduce((t, k) => t.replace(`:${k}`, vars[k]), tpl);
  function updateStatus() {
    if (!SITE.schedule || !SITE.schedule.length) return;
    const { day, time } = dhakaNow();
    const t = SITE.strings;
    const today = hoursFor(day);
    let text; let open = false;
    if (today && time >= today.opens && time < today.closes) { open = true; text = fill(t.open, { time: timeLabel(today.closes) }); }
    else if (today && time < today.opens) text = fill(t.opens_today, { time: timeLabel(today.opens) });
    else {
      for (let o = 1; o <= 7; o += 1) {
        const d = (day + o) % 7; const h = hoursFor(d);
        if (h) { text = o === 1 ? fill(t.opens_tomorrow, { time: timeLabel(h.opens) }) : fill(t.opens_on, { day: SITE.days[d], time: timeLabel(h.opens) }); break; }
      }
    }
    if (!text) return;
    $$('[data-status]').forEach((s) => { s.classList.toggle('is-open', open); const el = $('.status-text', s); if (el) el.textContent = text; });
    $$('[data-week] li').forEach((li) => li.classList.toggle('is-today', Number(li.dataset.day) === day));
  }

  /* ---------- 5. Scroll reveals ---------- */
  $$('[data-stagger]').forEach((g) => Array.from(g.children).forEach((c, i) => c.style.setProperty('--i', i)));
  function settle(el) {
    const kids = el.hasAttribute('data-stagger') ? el.children.length : 1;
    const delay = parseFloat(getComputedStyle(el).getPropertyValue('--d')) || 0;
    setTimeout(() => { el.removeAttribute('data-reveal'); el.removeAttribute('data-stagger'); }, reduceMotion ? 0 : delay * 1000 + kids * 80 + 1100);
  }
  function reveal(el) {
    el.classList.add('is-in');
    if (el.matches('[data-lungs], [data-chest]')) el.classList.add('is-drawn');
    $$('svg[data-lungs], svg[data-chest]', el).forEach((s) => s.classList.add('is-drawn'));
    if (el.matches('[data-reveal], [data-stagger]')) settle(el);
  }
  const watched = $$('[data-reveal], [data-stagger], [data-hero-visual], svg[data-lungs], svg[data-chest], .map-card');
  if (reduceMotion || !('IntersectionObserver' in window)) watched.forEach(reveal);
  else {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
      if (e.isIntersecting) { reveal(e.target); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
    watched.forEach((el) => {
      // On screen at load: show now (keeps LCP fast). Below the fold:
      // hide it and let it animate in when scrolled into view.
      if (el.getBoundingClientRect().top < window.innerHeight * 0.9) {
        reveal(el);
      } else {
        el.classList.add('will-reveal');
        io.observe(el);
      }
    });
  }

  // Sections with looping motion ([data-motion]) animate only while on screen (see site.css).
  const moving = $$('[data-motion]');
  if ('IntersectionObserver' in window) {
    const mo = new IntersectionObserver((entries) => entries.forEach((e) => e.target.classList.toggle('in-view', e.isIntersecting)));
    moving.forEach((el) => mo.observe(el));
  } else {
    moving.forEach((el) => el.classList.add('in-view'));
  }

  /* ---------- 6. Scroll-linked: header and progress bar ---------- */
  const header = $('[data-header]');
  const progress = $('.scroll-progress');
  let ticking = false;
  function onScroll() {
    const y = window.scrollY;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (progress) progress.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0);
    ticking = false;
  }
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });

  /* ---------- 7. Pointer effects (desktop) ---------- */
  if (finePointer && !reduceMotion) {
    $$('.magnetic').forEach((btn) => {
      btn.addEventListener('pointermove', (e) => {
        const r = btn.getBoundingClientRect();
        btn.style.transform = `translate(${(((e.clientX - r.left) / r.width - 0.5) * 8).toFixed(1)}px, ${(((e.clientY - r.top) / r.height - 0.5) * 8).toFixed(1)}px)`;
      });
      btn.addEventListener('pointerleave', () => { btn.style.transform = ''; });
    });
  }
  $$('.svc-stage-icon :is(path, circle, rect, line, polyline, ellipse)').forEach((p) => p.setAttribute('pathLength', '1'));

  /* ---------- 7b. Services index: the arch panel previews the row in focus ---------- */
  const svc = $('[data-svc]');
  if (svc) {
    const rows = $$('.svc-row', svc);
    const icons = $$('.svc-stage-icon > span', svc);
    const num = $('[data-stage-num]', svc);
    const title = $('[data-stage-title]', svc);
    const text = $('[data-stage-text]', svc);
    const stage = $('.svc-stage', svc);
    let current = 0;
    const show = (i) => {
      if (i === current) return;
      current = i;
      rows.forEach((r, k) => r.classList.toggle('is-active', k === i));
      icons.forEach((ic, k) => ic.classList.toggle('is-active', k === i));
      num.textContent = $('.svc-num', rows[i]).textContent;
      title.textContent = $('.svc-title', rows[i]).textContent;
      text.textContent = $('.svc-sum', rows[i]).textContent;
      stage.classList.remove('is-swapping');
      void stage.offsetWidth; // restart the fade
      stage.classList.add('is-swapping');
    };
    rows.forEach((r, i) => {
      r.addEventListener('pointerenter', () => show(i));
      r.addEventListener('focus', () => show(i));
    });
  }

  /* ---------- 7b2. Your visit: walk the active step round the orbit ---------- */
  const orbit = $('[data-orbit]');
  if (orbit) {
    const section = orbit.closest('.expect');
    const steps = $$('.ex-step', section);
    const nodes = $$('.ex-node', orbit);
    const layers = $$('.ex-layer', orbit);
    const dwell = 5200;
    let current = 0;
    let timer = 0;
    let auto = !reduceMotion; // stops for good once someone picks a node, or after three rounds
    let moves = 0;
    let inView = false;
    let paused = false;
    section.style.setProperty('--dwell', `${dwell}ms`);
    section.classList.add('is-live');

    // The ticket's serial number counts up the first time it is seen.
    const countUp = (el) => {
      const to = Number(el.dataset.count) || 1;
      const start = performance.now();
      const tick = (now) => {
        const k = Math.min(1, (now - start) / 1200);
        el.textContent = digits(String(Math.round(1 + (to - 1) * (1 - (1 - k) ** 3))).padStart(2, '0'));
        if (k < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const show = (i) => {
      current = (i + steps.length) % steps.length;
      orbit.style.setProperty('--sweep', `${current * (360 / nodes.length)}deg`);
      steps.forEach((s, k) => s.classList.toggle('is-on', k === current));
      nodes.forEach((n, k) => { n.classList.toggle('is-on', k === current); n.classList.toggle('is-done', k < current); });
      layers.forEach((l, k) => l.classList.toggle('is-on', k === current));
    };
    const play = () => {
      clearTimeout(timer);
      const running = auto && inView && !paused && !document.hidden;
      section.classList.toggle('is-auto', running);
      if (!running) return;
      // Restart the hairline that times the current step.
      const step = steps[current];
      step.classList.remove('is-on');
      void step.offsetWidth;
      step.classList.add('is-on');
      timer = setTimeout(() => {
        moves += 1;
        if (moves >= steps.length * 3) auto = false;
        show(current + 1);
        play();
      }, dwell);
    };

    // Pointing at a step turns the ring to it; the walk carries on from there.
    steps.forEach((s, k) => s.addEventListener('pointerenter', () => { if (k !== current) { show(k); play(); } }));
    nodes.forEach((n, k) => n.addEventListener('click', () => { auto = false; show(k); play(); }));
    // Hold still while the pointer is on the ring or keyboard focus is in the section.
    orbit.addEventListener('pointerenter', () => { paused = true; play(); });
    orbit.addEventListener('pointerleave', () => { paused = false; play(); });
    section.addEventListener('focusin', () => { paused = true; play(); });
    section.addEventListener('focusout', (e) => { if (!section.contains(e.relatedTarget)) { paused = false; play(); } });
    document.addEventListener('visibilitychange', play);

    const ticketNo = $('[data-count]', orbit);
    if ('IntersectionObserver' in window && !reduceMotion) {
      let seen = false;
      new IntersectionObserver((entries) => entries.forEach((entry) => {
        inView = entry.isIntersecting;
        if (inView && !seen) {
          seen = true;
          orbit.classList.add('is-shown');
          if (ticketNo) countUp(ticketNo);
        }
        play();
      }), { threshold: 0.35 }).observe(orbit);
    } else {
      orbit.classList.add('is-shown');
    }
  }

  /* ---------- 7c. Credentials ticker: duplicate once for a seamless loop ---------- */
  const ticker = $('[data-ticker]');
  if (ticker && !reduceMotion) {
    Array.from(ticker.children).forEach((c) => { const k = c.cloneNode(true); k.setAttribute('aria-hidden', 'true'); ticker.appendChild(k); });
    ticker.classList.add('is-moving');
  }

  /* ---------- 8. Mobile menu ---------- */
  const menuBtn = $('[data-menu-toggle]');
  const menu = $('#mobile-menu');
  if (menuBtn && menu) {
    const setMenu = (open) => { menuBtn.setAttribute('aria-expanded', String(open)); menu.hidden = !open; };
    menuBtn.addEventListener('click', () => setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'));
    $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setMenu(false); });
  }

  /* ---------- 9. Patient stories: one review at a time, turning by itself ---------- */
  // Every 7s (the active dot in site.css fills as long) the next review fades in. It holds while
  // the pointer or focus is on the card, off screen, in a background tab and under reduced
  // motion; the buttons and a swipe turn it by hand, and only those changes are announced.
  $$('[data-stories]').forEach((deck) => {
    const slides = $$('.story', deck);
    if (slides.length < 2) return;
    const slidesBox = $('.stories-slides', deck);
    const dots = $$('.stories-dots i', deck);
    let at = 0; let timer = 0; let visible = false; let held = false;
    const show = (n) => {
      slides[at].classList.remove('is-active');
      dots[at]?.classList.remove('is-active');
      at = (n + slides.length) % slides.length;
      slides[at].classList.add('is-active');
      dots[at]?.classList.add('is-active');
    };
    const restartBar = () => { deck.classList.remove('is-ticking'); void deck.offsetWidth; deck.classList.add('is-ticking'); };
    const run = () => {
      clearInterval(timer); timer = 0; deck.classList.remove('is-ticking');
      if (reduceMotion || !visible || held || document.hidden) return;
      timer = setInterval(() => { slidesBox.setAttribute('aria-live', 'off'); show(at + 1); restartBar(); }, 7000);
      restartBar();
    };
    const step = (d) => { slidesBox.setAttribute('aria-live', 'polite'); show(at + d); run(); };
    $('[data-prev]', deck).addEventListener('click', () => step(-1));
    $('[data-next]', deck).addEventListener('click', () => step(1));
    deck.addEventListener('pointerenter', () => { held = true; run(); });
    deck.addEventListener('pointerleave', () => { held = false; run(); });
    deck.addEventListener('focusin', () => { held = true; run(); });
    deck.addEventListener('focusout', (e) => { if (!deck.contains(e.relatedTarget)) { held = false; run(); } });
    document.addEventListener('visibilitychange', run);
    let x0 = null;
    deck.addEventListener('pointerdown', (e) => { x0 = e.pointerType === 'mouse' ? null : e.clientX; });
    deck.addEventListener('pointerup', (e) => { if (x0 !== null && Math.abs(e.clientX - x0) > 40) step(e.clientX < x0 ? 1 : -1); x0 = null; });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => { visible = e.isIntersecting; run(); }, { threshold: 0.35 }).observe(deck);
    } else {
      visible = true; run();
    }
  });

  /* ---------- 10. Video facades → privacy-friendly embeds on click ---------- */
  $$('[data-video]').forEach((btn) => btn.addEventListener('click', () => {
    const { platform, videoId, videoUrl } = btn.dataset;
    let src = '';
    if (platform === 'youtube' && videoId) src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?autoplay=1&rel=0`;
    if (platform === 'facebook' && videoUrl) src = `https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(videoUrl)}&autoplay=1&show_text=false`;
    if (!src) { window.open(videoUrl, '_blank', 'noopener'); return; }
    const frame = document.createElement('iframe');
    frame.src = src;
    frame.title = btn.getAttribute('aria-label') || 'Video';
    frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    frame.allowFullscreen = true;
    frame.className = 'video-frame';
    btn.replaceWith(frame);
  }));

  /* ---------- 10b. Gallery lightbox (native <dialog>, keyboard + swipe) ---------- */
  const lightbox = $('[data-lightbox]');
  const galleryItems = $$('[data-gallery] .gallery-item');
  if (lightbox && galleryItems.length && typeof lightbox.showModal === 'function') {
    const img = $('[data-lightbox-img]', lightbox);
    const cap = $('[data-lightbox-caption]', lightbox);
    const counter = $('[data-lightbox-counter]', lightbox);
    let index = 0;
    let opener = null;
    const show = (i) => {
      index = (i + galleryItems.length) % galleryItems.length;
      const item = galleryItems[index];
      img.src = item.dataset.full;
      img.alt = item.dataset.caption || '';
      cap.textContent = item.dataset.caption || '';
      counter.textContent = fill(fill(lightbox.dataset.counter, { n: digits(index + 1) }), { total: digits(galleryItems.length) });
    };
    galleryItems.forEach((item, i) => item.addEventListener('click', () => { opener = item; show(i); lightbox.showModal(); }));
    $('[data-lightbox-close]', lightbox).addEventListener('click', () => lightbox.close());
    $('[data-lightbox-prev]', lightbox).addEventListener('click', () => show(index - 1));
    $('[data-lightbox-next]', lightbox).addEventListener('click', () => show(index + 1));
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.close(); });
    lightbox.addEventListener('close', () => { if (opener) opener.focus(); });
    lightbox.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') show(index + 1);
      if (e.key === 'ArrowLeft') show(index - 1);
    });
    let startX = null;
    lightbox.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
      if (startX === null) return;
      const dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
      startX = null;
    });
  }

  /* ---------- 11. Appointment form helpers (server validates too) ---------- */
  const form = $('[data-form]');
  if (form) {
    const dateInput = $('input[name="preferred_date"]', form);
    const t = SITE.strings;
    const setErr = (name, msg) => {
      const slot = $(`[data-err="${name}"]`, form);
      if (!slot) return !msg;
      slot.textContent = msg || '';
      slot.closest('.field').classList.toggle('has-error', Boolean(msg));
      return !msg;
    };
    if (dateInput && !dateInput.min) dateInput.min = dhakaNow().iso;
    form.addEventListener('submit', (e) => {
      const phone = String($('input[name="phone"]', form).value || '')
        .replace(/[০-৯]/g, (d) => BN_DIGITS.indexOf(d)).replace(/[\s-]/g, '').replace(/^(\+?88|0088)/, '');
      const date = dateInput ? dateInput.value : '';
      let ok = setErr('patient_name', $('input[name="patient_name"]', form).value.trim().length < 2 ? t.err_name : '');
      ok = setErr('phone', /^01[3-9]\d{8}$/.test(phone) ? '' : t.err_phone) && ok;
      let dateMsg = '';
      if (!date) dateMsg = t.err_date;
      else if (dateInput.min && date < dateInput.min) dateMsg = t.err_past;
      else if ((SITE.closedWeekdays || []).includes(new Date(`${date}T12:00:00`).getDay())) dateMsg = t.err_closed;
      ok = setErr('preferred_date', dateMsg) && ok;
      if (!ok) {
        e.preventDefault();
        const bad = $('.field.has-error input', form);
        if (bad) bad.focus();
        return;
      }
      const submit = $('button[type="submit"]', form);
      if (submit) { submit.disabled = true; submit.classList.add('is-loading'); }
    });
  }
  // Move focus to a confirmation/result so screen readers announce it.
  // Only [data-success] (a sent serial request) counts as a conversion below.
  const success = $('[data-success]');
  const focusTarget = success || $('[data-focus]');
  if (focusTarget) focusTarget.focus();

  /* ---------- 12. Conversion events for Google Analytics ----------
     Only when GA4 is configured (gtag exists). No phone numbers, names or
     other personal data are sent — just which action happened and where. */
  const sendEvent = (name, params = {}) => {
    if (typeof window.gtag === 'function') window.gtag('event', name, { language: SITE.locale, ...params });
  };
  const placeOf = (el) => {
    const zone = el.closest('[id], .topbar, .site-header, .action-bar, .site-footer');
    if (!zone) return 'page';
    if (zone.id) return zone.id;
    return ['topbar', 'site-header', 'action-bar', 'site-footer'].find((c) => zone.classList.contains(c)) || 'page';
  };
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href') || '';
    if (href.startsWith('tel:')) sendEvent('call_click', { link_location: placeOf(link) });
    else if (href.includes('wa.me/')) sendEvent('whatsapp_click', { link_location: placeOf(link) });
    else if (href.includes('google.com/maps')) sendEvent('directions_click', { link_location: placeOf(link) });
  });
  if (success) sendEvent('generate_lead', { form_name: 'serial_request' });

  /* ---------- Boot ---------- */
  onScroll();
  updateStatus();
  setInterval(updateStatus, 60 * 1000);
})();
