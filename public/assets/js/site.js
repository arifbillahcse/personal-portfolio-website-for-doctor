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
  // data-chest="mini" (the hero seal, about 40px wide): a shorter, bolder tree with bigger tips
  // and no trachea rings, so it still reads at that size.
  const CHEST_L = 'M156 74C124 80 98 132 90 204C84 258 86 306 98 332C124 344 162 336 186 320C190 272 189 220 185 172C183 128 175 90 156 74Z';
  const CHEST_R = 'M244 74C276 80 302 132 310 204C316 258 314 306 302 332C276 344 240 338 214 320C222 300 230 286 228 268C216 250 212 214 215 172C217 128 225 90 244 74Z';
  function buildChest(svg) {
    const mini = svg.dataset.chest === 'mini';
    const rnd = seeded(97);
    const branches = []; const tips = [];
    const depth = mini ? 3 : 5; const len = mini ? 54 : 40; const side = mini ? 34 : 24;
    grow(176, 168, -0.5, len, 1, depth, branches, tips, rnd);
    grow(174, 162, -2.25, side, 2, depth, branches, tips, rnd);
    grow(224, 168, 0.5, len, 1, depth, branches, tips, rnd);
    grow(226, 162, 2.25, side, 2, depth, branches, tips, rnd);
    const airway = (d) => (mini ? 9 - d * 1.8 : Math.max(0.6, 2.6 - d * 0.42)).toFixed(2);
    const uid = Math.random().toString(36).slice(2, 8);
    let html = `<defs><clipPath id="cc-${uid}"><path d="${CHEST_L}"/><path d="${CHEST_R}"/></clipPath></defs>`;
    for (let i = 0; i < 7; i += 1) {
      const y = 96 + i * 35; const xe = 92 - i * 3; const ye = y + 34 + i * 3; const dl = `--dl:${(i * 0.08).toFixed(2)}s`;
      html += `<path class="rib draw" pathLength="1" style="${dl}" d="M193 ${y}C164 ${y - 14} ${120 - i * 3} ${y - 8} ${xe} ${ye}"/>`;
      html += `<path class="rib draw" pathLength="1" style="${dl}" d="M207 ${y}C236 ${y - 14} ${280 + i * 3} ${y - 8} ${400 - xe} ${ye}"/>`;
    }
    html += '<path class="bone draw" pathLength="1" d="M196 64C176 52 140 52 106 66M204 64C224 52 260 52 294 66"/><path class="bone draw" pathLength="1" d="M194 72Q200 64 206 72V250Q200 260 194 250Z"/>';
    html += `<g class="lobes"><path class="lobe draw" pathLength="1" style="--dl:.1s" d="${CHEST_L}"/><path class="lobe draw" pathLength="1" style="--dl:.25s" d="${CHEST_R}"/><g clip-path="url(#cc-${uid})">`;
    branches.forEach((b) => { html += `<path class="airway draw" pathLength="1" stroke-width="${airway(b.depth)}" style="--dl:${(0.5 + b.depth * 0.2).toFixed(2)}s" d="${b.d}"/>`; });
    tips.forEach(([x, y], i) => { html += `<circle class="tip" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${mini ? 7 : 1.9}" style="--dl:${(1.6 + (i % 3) * 0.3).toFixed(2)}s"/>`; });
    html += '</g></g><path class="trachea draw" pathLength="1" d="M192 14V138C189 150 182 160 172 168M208 14V138C211 150 218 160 228 168M196 146Q200 140 204 146"/>';
    if (!mini) for (let y = 22; y < 136; y += 11) html += `<path class="ring" d="M193 ${y}Q200 ${y + 3.5} 207 ${y}"/>`;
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

  /* ---------- 1b. Services plate: glass lungs that breathe and open into their lobes ----------
     The five lobes in rose-gold glass over a glowing bronchial tree, built into [data-lungs3d].
     Each lobe is its own layer, so its lighting filter is painted once; all the motion is
     transform and opacity (site.css). The lungs breathe, light runs down the airways on every
     breath, and every third breath (or while the pointer is on them) the lobes part along their
     fissures to show the airways. On first view they come together from that open state. */
  const GL_R = 'M86 28C70 26 50 46 40 74C30 102 23 140 25 170C26 186 31 197 40 197C58 187 84 180 106 186C110 162 108 138 103 120C99 106 100 90 99 70C98 50 95 34 86 28Z';
  const GL_L = 'M154 30C170 28 190 48 200 76C210 104 217 142 215 170C214 185 209 195 201 195C186 187 168 183 148 190C151 177 161 165 161 151C161 137 147 129 142 117C140 101 141 85 141 70C142 52 145 36 154 30Z';
  // Each lobe: its lung, the region its fissures cut out, how far it moves when the lungs open
  // (x, y in viewBox units), its turn in degrees, and the point it turns about.
  const GL_LOBES = [
    [GL_R, 'M0 0H120V110H103C82 110 54 114 28 121H0Z', -15, -11, -5, 68, 78],
    [GL_R, 'M103 110C82 110 54 114 28 121C44 140 62 165 76 184L80 240H120V110Z', -5, 10, 4, 80, 145],
    [GL_R, 'M28 121C44 140 62 165 76 184L80 240H0V121Z', -17, 13, -6, 42, 165],
    [GL_L, 'M120 0H240V100H207C194 126 181 158 172 186L168 240H120Z', 15, -10, 5, 168, 100],
    [GL_L, 'M207 100C194 126 181 158 172 186L168 240H240V100Z', 17, 13, -6, 198, 160],
  ];
  // Lobar bronchi (x1, y1, x2, y2, width) and the two main bronchi (path, width).
  const GL_LOBAR = [[105, 94, 86, 77, 4.2], [102, 102, 91, 137, 3.6], [102, 102, 80, 151, 4.2], [143, 98, 161, 77, 4.2], [146, 104, 156, 135, 3.4], [146, 104, 169, 149, 4.2]];
  const GL_MAIN = [['M116 72C113 84 108 92 101 101', 7.2], ['M124 72C129 84 137 93 147 101', 6.2]];

  function buildGlassLungs(host) {
    const rnd = seeded(1234);
    const out = []; const tips = [];
    const grow = (x, y, a, len, depth, w) => {
      const x2 = x + Math.sin(a) * len; const y2 = y + Math.cos(a) * len; const bend = (rnd() - 0.5) * len * 0.3;
      out.push([`M${x.toFixed(1)} ${y.toFixed(1)}Q${((x + x2) / 2 + Math.cos(a) * bend).toFixed(1)} ${((y + y2) / 2 - Math.sin(a) * bend).toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`, depth, w]);
      if (depth >= 5) { tips.push([x2, y2]); return; }
      const s = 0.36 + rnd() * 0.2; const k = 0.7 + rnd() * 0.08;
      grow(x2, y2, a - s, len * k, depth + 1, w * 0.66);
      grow(x2, y2, a + s * (0.9 + rnd() * 0.25), len * k, depth + 1, w * 0.66);
    };
    GL_LOBAR.forEach(([x1, y1, x2, y2, w]) => {
      const a = Math.atan2(x2 - x1, y2 - y1);
      out.push([`M${x1} ${y1}L${x2} ${y2}`, 1, w]);
      grow(x2, y2, a - 0.34, 14, 2, w * 0.7);
      grow(x2, y2, a + 0.38, 13, 2, w * 0.7);
    });
    const id = `gl${Math.random().toString(36).slice(2, 7)}`;
    const u = (n) => `url(#${id}${n})`;
    const layer = (cls, inner, style = '') => `<svg class="gl-layer ${cls}" viewBox="0 0 240 220"${style}>${inner}</svg>`;
    const tree = (extra = '', keep = () => true) => out.filter(keep).map(([d, depth, w]) => `<path d="${d}" stroke-width="${Math.max(0.45, w).toFixed(2)}" style="--dp:${depth}"${extra}/>`).join('');
    // Tissue lighting: a blurred alpha plus fine noise as the height map, lit from the top left,
    // with a soft specular and slow mottling.
    const lit = (fid, blur, scale, spec, extra) => `<filter id="${id}${fid}" x="-10%" y="-10%" width="120%" height="120%" color-interpolation-filters="sRGB">${extra[0]}
      <feDiffuseLighting in="h" surfaceScale="${scale}" diffuseConstant="1.16" lighting-color="#fff" result="d"><feDistantLight azimuth="225" elevation="48"/></feDiffuseLighting>
      <feSpecularLighting in="h" surfaceScale="${scale}" specularConstant="${spec}" specularExponent="22" lighting-color="#FFF4E6" result="s"><fePointLight x="55" y="18" z="150"/></feSpecularLighting>
      <feComposite in="SourceGraphic" in2="d" operator="arithmetic" k1="1.12" result="lit"/>${extra[1]}
      <feComposite in="s" in2="SourceAlpha" operator="in" result="sIn"/>
      <feComposite in="lit" in2="sIn" operator="arithmetic" k2="1" k3=".8" result="o"/>
      <feComposite in="o" in2="SourceAlpha" operator="in"/></filter>`;
    const defs = `<defs>
      <radialGradient id="${id}t" cx=".42" cy=".36" r=".8"><stop offset="0" stop-color="#F9DFCF"/><stop offset=".45" stop-color="#E8B19D"/><stop offset="1" stop-color="#A9696F"/></radialGradient>
      <radialGradient id="${id}i" cx=".46" cy=".46" r=".62"><stop offset="0" stop-color="#FFD9B8" stop-opacity=".34"/><stop offset=".7" stop-color="#C98A80" stop-opacity=".24"/><stop offset="1" stop-color="#6A3E52" stop-opacity=".38"/></radialGradient>
      <linearGradient id="${id}r" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFF4DE"/><stop offset=".5" stop-color="#E3C891" stop-opacity=".6"/><stop offset="1" stop-color="#8C6A3A" stop-opacity=".4"/></linearGradient>
      <linearGradient id="${id}c" x1="0" x2="1"><stop offset="0" stop-color="#BFA581"/><stop offset=".4" stop-color="#F6EBD8"/><stop offset="1" stop-color="#A88E6E"/></linearGradient>
      <radialGradient id="${id}s"><stop offset="0" stop-color="#000" stop-opacity=".6"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
      ${lit('L', 5.5, 6, 0.55, [
        '<feGaussianBlur in="SourceAlpha" stdDeviation="5.5" result="h1"/><feTurbulence type="fractalNoise" baseFrequency="1.8" numOctaves="2" seed="7" result="n"/><feComposite in="n" in2="h1" operator="arithmetic" k2=".028" k3="1" result="h"/>',
        '<feTurbulence type="fractalNoise" baseFrequency=".055" numOctaves="3" seed="11" result="m"/><feColorMatrix in="m" values=".36 0 0 0 .76  .36 0 0 0 .74  .36 0 0 0 .76  0 0 0 0 1" result="mm"/><feComposite in="lit" in2="mm" operator="arithmetic" k1="1" result="lit"/>',
      ])}
      ${lit('S', 1.4, 3, 0.6, ['<feGaussianBlur in="SourceAlpha" stdDeviation="1.4" result="h"/>', ''])}
      <filter id="${id}g" x="-15%" y="-15%" width="130%" height="130%"><feGaussianBlur stdDeviation="1.3" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
      <filter id="${id}G" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="2.2" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
      <filter id="${id}b" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="3"/></filter>
      <filter id="${id}h" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="1"/></filter>
      <clipPath id="${id}k"><path d="${GL_R}"/><path d="${GL_L}"/></clipPath>
      ${GL_LOBES.map(([, region], i) => `<clipPath id="${id}k${i}"><path d="${region}"/></clipPath>`).join('')}
    </defs>`;
    const trachea = `<g filter="${u('S')}"><rect x="112.6" y="2" width="14.8" height="74" rx="3" fill="#B08A7E"/><g fill="${u('c')}">${Array.from({ length: 13 }, (_, i) => `<rect x="112" y="${(4 + i * 5.3).toFixed(1)}" width="16" height="3.9" rx="1.95"/>`).join('')}</g></g>`;
    const bronchi = `<g filter="${u('S')}" fill="none">${GL_MAIN.map(([d, w]) => `<path d="${d}" stroke="#E2D2BB" stroke-width="${w + 0.6}" stroke-linecap="round"/><path d="${d}" stroke="#A88E78" stroke-width="${w + 0.6}" stroke-dasharray="1.3 2.6"/>`).join('')}</g>`;
    const lobes = GL_LOBES.map(([lung, , tx, ty, turn, ox, oy], i) => {
      const style = ` style="--tx:${(tx / 2.4).toFixed(2)}%;--ty:${(ty / 2.2).toFixed(2)}%;--r:${turn}deg;transform-origin:${(ox / 2.4).toFixed(2)}% ${(oy / 2.2).toFixed(2)}%"`;
      const clip = `clip-path="${u(`k${i}`)}"`;
      return layer('gl-shade', `<g filter="${u('b')}"><path d="${lung}" ${clip} fill="#020A14" transform="translate(0 3)"/></g>`, style)
        + layer('gl-lobe', `<path d="${lung}" ${clip} fill="${u('i')}"/><g opacity=".7" filter="${u('L')}"><path d="${lung}" ${clip} fill="${u('t')}"/></g>`
          + `<path d="${lung}" ${clip} fill="none" stroke="${u('r')}" stroke-width="1.25"/>`
          + `<g ${clip}><g filter="${u('h')}" fill="none" stroke="#fff" stroke-linecap="round"><path d="M80 35C63 40 50 56 44 78" stroke-opacity=".55" stroke-width="2"/><path d="M150 38C158 34 170 38 180 48" stroke-opacity=".3" stroke-width="1.6"/><path d="M40 194C58 185 84 178 104 183" stroke-opacity=".3" stroke-width="1.4"/></g></g>`, style);
    }).join('');
    host.innerHTML = `<div class="gl-breath">${layer('gl-base', `${defs}<ellipse cx="120" cy="206" rx="96" ry="8" fill="${u('s')}"/>${trachea}${bronchi}`)}`
      + layer('gl-tree', `<g clip-path="${u('k')}" filter="${u('g')}" fill="none" stroke="#EFD6A2" stroke-linecap="round">${tree()}</g>`)
      + lobes
      + layer('gl-front', `<g clip-path="${u('k')}" fill="none" stroke-linecap="round"><g stroke="#FFF0D2" opacity=".38">${tree()}</g><g class="gl-pulses" stroke="#FFF6E0" filter="${u('G')}">${tree(' pathLength="1"', ([, depth]) => depth <= 4)}</g></g>`)
      + layer('gl-tips', `<g clip-path="${u('k')}"><g fill="#FFF3D8" filter="${u('G')}">${tips.map(([x, y]) => `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="1.2"/>`).join('')}</g></g>`)
      + '</div>';

    if (reduceMotion || !('IntersectionObserver' in window)) return;
    const breath = $('.gl-breath', host);
    const open = (on) => host.classList.toggle('is-open', on);
    let first = true; let breaths = 0; let timer = 0;
    host.classList.add('is-open', 'is-pre');
    // Breathe only while on screen; the first time, come together from the open state.
    new IntersectionObserver(([e]) => {
      host.classList.toggle('is-live', e.isIntersecting);
      if (e.isIntersecting && first) {
        first = false;
        host.classList.remove('is-pre');
        setTimeout(() => open(false), 900);
      }
    }, { threshold: 0.3 }).observe(host);
    breath.addEventListener('animationiteration', (e) => {
      if (e.target !== breath || (breaths += 1) % 3) return;
      open(true);
      clearTimeout(timer);
      timer = setTimeout(() => open(false), 3600);
    });
    if (finePointer) {
      const heart = host.closest('.svc-heart') || host;
      heart.addEventListener('pointerenter', () => host.classList.add('is-hover'));
      heart.addEventListener('pointerleave', () => host.classList.remove('is-hover'));
    }
  }
  $$('[data-lungs3d]').forEach(buildGlassLungs);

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
  if (!reduceMotion) {
    $$('[data-ticker]').forEach((ticker) => {
      Array.from(ticker.children).forEach((c) => { const k = c.cloneNode(true); k.setAttribute('aria-hidden', 'true'); ticker.appendChild(k); });
      ticker.classList.add('is-moving');
    });
  }

  /* ---------- 7d. Banner variants (partials/page-hero/*.blade.php): airflow and breathing guide ----------
     Both draw only while on screen (and not at all in a hidden tab); with reduced motion, one still frame. */
  const onScreen = (el, cb) => {
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver((entries) => entries.forEach((e) => cb(e.isIntersecting))).observe(el);
  };
  const easeCos = (x) => 0.5 - 0.5 * Math.cos(Math.PI * Math.min(1, Math.max(0, x)));

  // Air: glowing specks stream down the trachea and along a seeded bronchial tree to the air sacs,
  // which light up as the air arrives. A fast stream while breathing in, a trickle while breathing out.
  const airCanvas = $('canvas[data-airflow]');
  const airCtx = airCanvas && airCanvas.getContext ? airCanvas.getContext('2d') : null;
  if (airCtx) {
    const lobeL = new Path2D('M156 74C124 80 98 132 90 204C84 258 86 306 98 332C124 344 162 336 186 320C190 272 189 220 185 172C183 128 175 90 156 74Z');
    const lobeR = new Path2D('M244 74C276 80 302 132 310 204C316 258 314 306 302 332C276 344 240 338 214 320C222 300 230 286 228 268C216 250 212 214 215 172C217 128 225 90 244 74Z');
    const rnd = seeded(97);
    const branches = [];
    const leaves = [];
    const quad = (x, y, cx, cy, x2, y2, n) => {
      const pts = [];
      for (let i = 1; i <= n; i += 1) { const t = i / n; pts.push([(1 - t) * (1 - t) * x + 2 * (1 - t) * t * cx + t * t * x2, (1 - t) * (1 - t) * y + 2 * (1 - t) * t * cy + t * t * y2]); }
      return pts;
    };
    const growAir = (x, y, a, len, depth, max, base) => {
      const x2 = x + Math.sin(a) * len;
      const y2 = y + Math.cos(a) * len;
      const bend = (rnd() - 0.5) * len * 0.3;
      const pts = quad(x, y, (x + x2) / 2 + Math.cos(a) * bend, (y + y2) / 2 - Math.sin(a) * bend, x2, y2, 6);
      branches.push({ pts: [[x, y], ...pts], depth });
      const path = base.concat(pts);
      if (depth >= max) { leaves.push({ path, x: x2, y: y2, glow: 0 }); return; }
      const spread = 0.34 + rnd() * 0.2;
      const k = 0.7 + rnd() * 0.08;
      growAir(x2, y2, a - spread, len * k, depth + 1, max, path);
      growAir(x2, y2, a + spread * (0.9 + rnd() * 0.25), len * k, depth + 1, max, path);
    };
    const trachea = [];
    for (let y = -30; y <= 138; y += 12) trachea.push([200, y]);
    const toL = trachea.concat(quad(200, 138, 196, 156, 176, 168, 5));
    const toR = trachea.concat(quad(200, 138, 204, 156, 224, 168, 5));
    growAir(176, 168, -0.5, 40, 1, 5, toL); growAir(174, 162, -2.25, 24, 2, 5, toL);
    growAir(224, 168, 0.5, 40, 1, 5, toR); growAir(226, 162, 2.25, 24, 2, 5, toR);
    leaves.forEach((lf) => {
      let acc = 0; lf.len = [0];
      for (let i = 1; i < lf.path.length; i += 1) { acc += Math.hypot(lf.path[i][0] - lf.path[i - 1][0], lf.path[i][1] - lf.path[i - 1][1]); lf.len.push(acc); }
      lf.total = acc;
    });
    const along = (lf, s) => {
      const target = s * lf.total; let i = 1;
      while (i < lf.len.length - 1 && lf.len[i] < target) i += 1;
      const f = (target - lf.len[i - 1]) / ((lf.len[i] - lf.len[i - 1]) || 1);
      const a = lf.path[i - 1]; const b = lf.path[i];
      return [a[0] + (b[0] - a[0]) * f, a[1] + (b[1] - a[1]) * f];
    };
    // One soft brass speck, drawn once and stamped for every particle and air sac.
    const speck = document.createElement('canvas');
    speck.width = speck.height = 48;
    const sg = speck.getContext('2d');
    const glow = sg.createRadialGradient(24, 24, 0, 24, 24, 24);
    glow.addColorStop(0, 'rgba(255,246,225,1)'); glow.addColorStop(0.25, 'rgba(232,206,150,.85)'); glow.addColorStop(1, 'rgba(216,188,134,0)');
    sg.fillStyle = glow; sg.fillRect(0, 0, 48, 48);

    const parts = [];
    let W = 0; let H = 0; let dpr = 1; let running = false; let last = 0; let carry = 0;
    const t0 = performance.now();
    const size = () => { dpr = Math.min(window.devicePixelRatio || 1, 2); W = airCanvas.clientWidth; H = airCanvas.clientHeight; airCanvas.width = W * dpr; airCanvas.height = H * dpr; };
    const draw = (now) => {
      const dt = Math.min(0.05, (now - (last || now)) / 1000); last = now;
      const cyc = ((now - t0) / 1000) % 6;
      const b = cyc < 2.6 ? easeCos(cyc / 2.6) : 1 - easeCos((cyc - 2.6) / 3.4);
      carry += dt * (cyc < 2.6 ? 70 : 10);
      while (carry >= 1) { carry -= 1; parts.push({ lf: leaves[Math.floor(Math.random() * leaves.length)], s: 0, v: 0.36 + Math.random() * 0.22, r: 0.5 + Math.random() * 0.7 }); }
      airCtx.setTransform(dpr, 0, 0, dpr, 0, 0); airCtx.clearRect(0, 0, W, H);
      const k = Math.min(W / 330, H / 420); const scale = k * (1 + b * 0.03);
      airCtx.setTransform(dpr * scale, 0, 0, dpr * scale, dpr * (W / 2 - 200 * scale), dpr * (H / 2 - 200 * scale));
      airCtx.lineCap = 'round'; airCtx.lineJoin = 'round';
      airCtx.fillStyle = `rgba(8,61,115,${0.18 + b * 0.12})`; airCtx.fill(lobeL); airCtx.fill(lobeR);
      airCtx.strokeStyle = `rgba(216,188,134,${0.3 + b * 0.2})`; airCtx.lineWidth = 1.3 / k; airCtx.stroke(lobeL); airCtx.stroke(lobeR);
      airCtx.strokeStyle = 'rgba(216,188,134,.42)'; airCtx.lineWidth = 1.2 / k;
      airCtx.beginPath(); airCtx.moveTo(192, -30); airCtx.lineTo(192, 138); airCtx.quadraticCurveTo(189, 156, 172, 168); airCtx.moveTo(208, -30); airCtx.lineTo(208, 138); airCtx.quadraticCurveTo(211, 156, 228, 168); airCtx.stroke();
      branches.forEach((br) => {
        airCtx.strokeStyle = `rgba(216,188,134,${0.34 - br.depth * 0.04})`; airCtx.lineWidth = Math.max(0.5, 2.6 - br.depth * 0.42);
        airCtx.beginPath(); br.pts.forEach(([x, y], i) => (i ? airCtx.lineTo(x, y) : airCtx.moveTo(x, y))); airCtx.stroke();
      });
      airCtx.globalCompositeOperation = 'lighter';
      leaves.forEach((lf) => { lf.glow *= 0.965; const r = 5 + lf.glow * 9; airCtx.globalAlpha = Math.min(1, 0.18 + lf.glow); airCtx.drawImage(speck, lf.x - r, lf.y - r, r * 2, r * 2); });
      for (let i = parts.length - 1; i >= 0; i -= 1) {
        const p = parts[i]; p.s += dt * p.v;
        if (p.s >= 1) { p.lf.glow = Math.min(1, p.lf.glow + 0.35); parts.splice(i, 1); continue; }
        const [x, y] = along(p.lf, p.s); const r = 3 + p.r * 3;
        airCtx.globalAlpha = Math.min(1, p.s * 8) * 0.9; airCtx.drawImage(speck, x - r, y - r, r * 2, r * 2);
      }
      airCtx.globalAlpha = 1; airCtx.globalCompositeOperation = 'source-over';
    };
    const loop = (now) => { if (!running) return; draw(now); requestAnimationFrame(loop); };
    size();
    window.addEventListener('resize', () => { size(); if (!running) draw(performance.now()); });
    if (reduceMotion) {
      leaves.forEach((lf) => { lf.glow = 0.4; });
      draw(t0 + 2600);
    } else {
      onScreen(airCanvas, (vis) => {
        if (vis && !running) { running = true; last = 0; requestAnimationFrame(loop); } else if (!vis) running = false;
      });
    }
  }

  // Breath: in for 4s, hold 1s, out over 4.6s, a short rest. The rings swell with it (--b), the word and
  // count follow it, and the same breath scrolls past as a monitor trace with a dot at the cursor.
  const breathBox = $('[data-breath]');
  if (breathBox) {
    const guide = $('.phx-breath-guide', breathBox);
    const word = $('.phx-breath-word', breathBox);
    const count = $('.phx-breath-count', breathBox);
    const line = $('.phx-breath-line', breathBox);
    const area = $('.phx-breath-area', breathBox);
    const dot = $('.phx-breath-dot', breathBox);
    const grid = $('.phx-breath-grid', breathBox);
    const words = { in: breathBox.dataset.in, hold: breathBox.dataset.hold, out: breathBox.dataset.out };
    const CYC = 10; const CUR = 1120; const PPS = 64;
    const breath = (t) => {
      const c = ((t % CYC) + CYC) % CYC;
      if (c < 4) return easeCos(c / 4);
      if (c < 5) return 1;
      if (c < 9.6) return 1 - easeCos((c - 5) / 4.6);
      return 0;
    };
    const Y = (v) => 132 - v * 104;
    // Vertical grid lines scroll with the trace; a fixed pool of them, moved each frame.
    const ns = 'http://www.w3.org/2000/svg';
    const vlines = Array.from({ length: 8 }, () => { const l = document.createElementNS(ns, 'line'); l.setAttribute('y1', '18'); l.setAttribute('y2', '140'); grid.appendChild(l); return l; });
    [28, 132].forEach((y) => { const l = document.createElementNS(ns, 'line'); l.setAttribute('x1', '0'); l.setAttribute('x2', '1440'); l.setAttribute('y1', y); l.setAttribute('y2', y); grid.appendChild(l); });
    let running = false; let shown = '';
    const t0 = performance.now();
    const draw = (t) => {
      let d = '';
      for (let x = 0; x <= CUR; x += 8) d += `${x ? 'L' : 'M'}${x} ${Y(breath(t - (CUR - x) / PPS)).toFixed(1)}`;
      line.setAttribute('d', d); area.setAttribute('d', `${d}L${CUR} 150L0 150Z`);
      const v = breath(t);
      dot.style.top = `${((Y(v) / 150) * 100).toFixed(2)}%`;
      guide.style.setProperty('--b', v.toFixed(3));
      const c = ((t % CYC) + CYC) % CYC;
      const [phase, left] = c < 4 ? ['in', 4 - c] : c < 5 ? ['hold', 5 - c] : ['out', Math.max(0, 9.6 - c)];
      if (phase !== shown) { shown = phase; word.textContent = words[phase]; }
      count.textContent = digits(Math.max(1, Math.ceil(left)));
      const off = (t * PPS) % 160;
      vlines.forEach((l, i) => { const x = (CUR - off - i * 160).toFixed(1); l.setAttribute('x1', x); l.setAttribute('x2', x); });
    };
    const loop = (now) => { if (!running) return; draw((now - t0) / 1000); requestAnimationFrame(loop); };
    if (reduceMotion) draw(4.5);
    else onScreen(breathBox, (vis) => { if (vis && !running) { running = true; requestAnimationFrame(loop); } else if (!vis) running = false; });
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

  /* ---------- 10b. Gallery lightbox (native <dialog>, keyboard + swipe) ----------
     Every [data-full] item inside a [data-gallery] on the page, in page order. Items can be links
     to the full image, so the photo still opens without JS. */
  const lightbox = $('[data-lightbox]');
  const galleryItems = $$('[data-gallery] [data-full]');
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
    galleryItems.forEach((item, i) => item.addEventListener('click', (e) => { e.preventDefault(); opener = item; show(i); lightbox.showModal(); }));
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

  /* ---------- 10c. Honours stage: the row in focus brings its photo to the stage ---------- */
  $$('[data-honours]').forEach((root) => {
    const stage = $('.hon-stage', root);
    const rows = $$('.hon-row', root);
    if (!stage || !rows.length) return;
    const img = $('[data-honours-img]', stage);
    const bg = $('[data-honours-bg]', stage);
    const mark = $('[data-honours-mark]', stage);
    const title = $('[data-honours-title]', stage);
    const note = $('[data-honours-note]', stage);
    let active = rows.find((r) => r.classList.contains('is-active')) || rows[0];
    let timer = null;

    const activate = (row) => {
      if (row === active) return;
      active.classList.toggle('is-active', false);
      row.classList.toggle('is-active', true);
      active = row;
      clearTimeout(timer);
      stage.classList.toggle('is-swapping', true);
      // Swap once the old photo has faded (at once with reduced motion), show the new one when decoded.
      timer = setTimeout(() => {
        const d = row.dataset;
        img.srcset = d.srcset;
        img.src = d.src;
        img.alt = d.caption || '';
        bg.src = d.src;
        mark.textContent = d.mark || '';
        title.textContent = d.title || '';
        note.textContent = d.note || '';
        const reveal = () => { if (active === row) stage.classList.toggle('is-swapping', false); };
        (img.decode ? img.decode() : Promise.resolve()).then(reveal, reveal);
      }, reduceMotion ? 0 : 220);
    };

    rows.forEach((row) => {
      row.addEventListener('mouseenter', () => activate(row));
      row.addEventListener('focus', () => activate(row));
    });
    // The stage opens the lightbox at the photo it shows.
    $('[data-honours-open]', stage).addEventListener('click', () => active.click());
  });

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
