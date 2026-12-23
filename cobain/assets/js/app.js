/* Dunia Hewan – efek, suara hewan (sintesis Web Audio), animasi klik, dan mesin animasi karakter */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const RM = window.matchMedia ? matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
const calm = () => document.documentElement.classList.contains('calm');   // html.calm: dari pilihan pengguna, atau setelan sistem bila belum memilih

/* ---------- efek partikel emoji ---------- */
function burst(el, emoji, n = 10, x = 50, y = 40) {
  if (calm()) return;
  for (let i = 0; i < n; i++) {
    const s = document.createElement('span');
    s.className = 'fx'; s.textContent = emoji; s.style.left = x + '%'; s.style.top = y + '%';
    el.appendChild(s);
    const a = Math.random() * 6.28, r = 60 + Math.random() * 100;
    s.animate([{ transform: 'translate(0,0) scale(.4)', opacity: 1 },
      { transform: `translate(${Math.cos(a) * r}px,${Math.sin(a) * r - 40}px) scale(1.2) rotate(${Math.random() * 180}deg)`, opacity: 0 }],
      { duration: 900 + Math.random() * 400, easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = () => s.remove();
  }
}

/* ---------- mesin suara ----------
   voice({t:jenis gelombang, f:[[detik,Hz],...], d:durasi, form:[[Hz,Q,gain],...] (filter formant),
          vib:[Hz,kedalaman], n:kadar noise, g:volume, at:jeda mulai}) */
let ac, nbuf;
const AC = () => ac || (ac = new (window.AudioContext || window.webkitAudioContext)());
function noise() {
  const c = AC(); if (nbuf) return nbuf;
  nbuf = c.createBuffer(1, c.sampleRate, c.sampleRate);
  const d = nbuf.getChannelData(0); for (let i = 0; i < d.length; i++) d[i] = Math.random() * 2 - 1;
  return nbuf;
}
function voice(o) {
  const c = AC(), t0 = c.currentTime + (o.at || 0), end = t0 + o.d;
  const env = c.createGain(), master = c.createGain();
  env.gain.setValueAtTime(.0001, t0);
  env.gain.exponentialRampToValueAtTime(o.g || .4, t0 + Math.min(.04, o.d / 4));
  env.gain.setValueAtTime(o.g || .4, t0 + o.d * .7);
  env.gain.exponentialRampToValueAtTime(.0001, end);
  master.connect(c.destination); env.connect(master);

  const osc = c.createOscillator(); osc.type = o.t || 'sawtooth';
  o.f.forEach(([t, f], i) => i ? osc.frequency.linearRampToValueAtTime(f, t0 + t) : osc.frequency.setValueAtTime(f, t0 + t));
  if (o.vib) {
    const l = c.createOscillator(), lg = c.createGain();
    l.frequency.value = o.vib[0]; lg.gain.value = o.vib[1]; l.connect(lg).connect(osc.frequency);
    l.start(t0); l.stop(end + .05);
  }
  const src = [osc];
  if (o.n) {
    const ns = c.createBufferSource(), ng = c.createGain();
    ns.buffer = noise(); ns.loop = true; ng.gain.value = o.n; ns.connect(ng); src.push({ connect: n => ng.connect(n), start: t => ns.start(t), stop: t => ns.stop(t) });
  }
  (o.form || [[1000, 1, 1]]).forEach(([hz, q, gn]) => {
    const bp = c.createBiquadFilter(), g = c.createGain();
    bp.type = 'bandpass'; bp.frequency.value = hz; bp.Q.value = q; g.gain.value = gn;
    src.forEach(s => s.connect(bp)); bp.connect(g).connect(env);
  });
  src.forEach(s => { s.start(t0); s.stop(end + .05); });
  return o.d + (o.at || 0);
}

/* suara tiap hewan: [durasi total, fungsi] */
const V = {
  anjing: [.75, () => [0, .34].forEach(a => voice({ at: a, d: .22, f: [[0, 450], [.04, 360], [.22, 190]], form: [[650, 5, 1], [1300, 7, .6]], n: .3, g: .5 }))],
  kucing: [.95, () => voice({ d: .9, f: [[0, 430], [.25, 760], [.6, 580], [.9, 360]], form: [[850, 5, 1], [2300, 9, .7]], vib: [6, 14], g: .4 })],
  ayam: [1.4, () => [[0, .2, 520, 820], [.25, .15, 700, 980], [.45, .15, 640, 900], [.65, .75, 820, 1150]].forEach(([a, d, f1, f2]) =>
    voice({ at: a, d, f: [[0, f1], [d * .5, f2], [d, f2 * .8]], form: [[1100, 4, 1], [2600, 8, .6]], vib: [32, 40], n: .08, g: .35 }))],
  kuda: [1.4, () => voice({ d: 1.3, f: [[0, 520], [.15, 1150], [.5, 920], [1.3, 340]], form: [[1100, 4, 1], [2500, 7, .5]], vib: [17, 30], n: .15, g: .35 })],
  sapi: [1.6, () => voice({ d: 1.5, f: [[0, 115], [.4, 150], [1.2, 125], [1.5, 85]], form: [[420, 5, 1], [850, 6, .6]], vib: [5, 4], g: .55 })],
  elang: [1.2, () => [0, .6].forEach(a => voice({ at: a, d: .5, f: [[0, 2500], [.15, 2300], [.5, 1600]], form: [[2400, 6, 1], [3800, 8, .5]], vib: [40, 80], n: .3, g: .3 }))],
  'burung-hantu': [1.6, () => [[0, .35], [.5, .35], [1, .65]].forEach(([a, d]) => voice({ at: a, d, t: 'sine', f: [[0, 380], [d, 340]], form: [[380, 8, 1], [760, 10, .3]], vib: [4, 6], g: .5 }))],
  merpati: [1.5, () => [0, .5, 1].forEach(a => voice({ at: a, d: .42, t: 'sine', f: [[0, 300], [.15, 430], [.42, 340]], form: [[400, 6, 1], [800, 8, .3]], vib: [26, 12], g: .45 }))],
  paus: [3.2, () => { voice({ d: 3, t: 'sine', f: [[0, 70], [.8, 230], [1.6, 130], [2.4, 280], [3, 90]], vib: [3, 8], g: .55 });
    voice({ d: 3, t: 'triangle', f: [[0, 140], [.8, 460], [1.6, 260], [2.4, 560], [3, 180]], vib: [3, 14], g: .15 }); }],
  'lumba-lumba': [1.4, () => { [0, .22, .44].forEach(a => voice({ at: a, d: .2, t: 'sine', f: [[0, 2200], [.1, 4300], [.2, 3000]], g: .25 }));
    for (let i = 0; i < 9; i++) voice({ at: .8 + i * .06, d: .03, t: 'square', f: [[0, 2600]], form: [[3000, 3, 1]], n: .5, g: .2 }); }],
};

/* ---------- aksi klik per hewan: gerak seluruh tubuh (Web Animations) ----------
   Gerak bagian tubuh (kaki, sayap, kepala…) saat aksi diatur oleh mesin animasi di bawah. */
const N = { transform: 'none' };
const ACT = w => ({
  anjing: [[N, { transform: 'translateY(6px) scale(1.04,.95)', offset: .14 }, { transform: 'translateY(-70px) rotate(-6deg)', offset: .38 }, { transform: 'translateY(4px) scale(1.04,.96)', offset: .56 }, { transform: 'translateY(-38px) rotate(4deg)', offset: .74 }, { transform: 'translateY(2px)', offset: .9 }, N], 1500, '🦴'],
  kucing: [[N, { transform: 'translateY(4px) scale(1.02,.96)', offset: .2 }, { transform: 'translateY(-46px) rotate(-4deg)', offset: .45 }, { transform: 'translateY(3px) scale(1.03,.97)', offset: .7 }, N], 1300, '✨'],
  ayam: [[N, { transform: 'translateY(-44px) rotate(-6deg)', offset: .3 }, { transform: 'translateY(-10px) rotate(3deg)', offset: .5 }, { transform: 'translateY(-36px) rotate(-4deg)', offset: .7 }, N], 1500, '🪶'],
  kuda: [[N, { transform: 'rotate(-14deg) translateY(-14px)', offset: .3 }, { transform: 'rotate(-18deg) translateY(-22px)', offset: .5 }, { transform: 'rotate(-12deg) translateY(-12px)', offset: .7 }, N], 1600, '💨'],
  sapi: [[N, { transform: 'translateY(-6px) rotate(-2deg)', offset: .3 }, { transform: 'translateY(0) rotate(1deg)', offset: .6 }, N], 1500, '🌾'],
  elang: [[N, { transform: 'translate(0,40px) rotate(14deg)', offset: .3 }, { transform: 'translate(0,-50px) rotate(-12deg)', offset: .65 }, N], 1800, '🪶'],
  'burung-hantu': [[N, { transform: 'translateY(-6px) scale(1.03,1.04)', offset: .3 }, { transform: 'scale(1.02,.98)', offset: .6 }, N], 1500, '🌙'],
  merpati: [[N, { transform: 'translate(0,-40px) rotate(-8deg)', offset: .35 }, { transform: 'translate(0,10px) rotate(4deg)', offset: .7 }, N], 1600, '🕊️'],
  paus: [[N, { transform: 'translateY(-40px) rotate(-8deg)', offset: .4 }, { transform: 'translateY(-24px) rotate(-3deg)', offset: .7 }, N], 1900, '💦'],
  'lumba-lumba': [[N, { transform: 'translate(-50px,-60px) rotate(-30deg)', offset: .28 }, { transform: 'translate(0,-140px) rotate(0deg)', offset: .5 }, { transform: 'translate(50px,-60px) rotate(30deg)', offset: .74 }, N], 1700, '💦'],
});
function play(el, id, w, done) {
  let [k, d, e] = ACT(w)[id] || ACT(w).kucing;
  if (calm()) { k = [N, { transform: 'scale(1.04)' }, N]; d = 400; }   // mode tenang: gerak kecil saja
  const a = el.animate(k, { duration: d, easing: 'ease-in-out' }); if (done) a.onfinish = done;
  return [d, e];
}

/* =====================================================================
   MESIN ANIMASI KARAKTER (halaman detail)
   - Bagian tubuh SVG ditandai data-p (kaki 2 sendi, kepala, rahang, telinga, ekor, sayap, sirip…).
   - Satu loop requestAnimationFrame menghitung pose tiap frame dari keadaan:
     kecepatan nyata → fase langkah (kaki tidak "meluncur"), bobot diam/jalan/lari (transisi halus),
     perilaku santai acak (menoleh, mengendus, merumput, mematuk…), perhatian ke kursor, bersuara & aksi klik.
   ===================================================================== */
const TAU = Math.PI * 2;
const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
const lerp = (a, b, t) => a + (b - a) * t;
const ease = t => t * t * (3 - 2 * t);
const rnd = (a, b) => a + Math.random() * (b - a);
const sin = Math.sin, cos = Math.cos;
/* amplop 0→1→0 dengan naik/turun halus untuk perilaku berdurasi */
const env = (t, d, k = .2) => t < 0 || t > d ? 0 : ease(clamp(Math.min(t / (d * k), (d - t) / (d * k)), 0, 1));
/* gelombang langkah: positif = kaki ke depan; ayun (swing) saat turunannya positif */
const swing = p => Math.max(0, cos(TAU * p + .35));

function Rig(svg) {
  const P = {}, last = {}, A = {}, done = {}, ext = {};
  svg.querySelectorAll('[data-p]').forEach(g => { P[g.dataset.p] = g; });
  function set(n, r = 0, x = 0, y = 0, sx = 1, sy = 1) {
    const el = P[n]; if (!el) return;
    const a = A[n]; if (a) { r += a[0]; x += a[1]; y += a[2]; sx *= a[3]; sy *= a[4]; }
    done[n] = 1;
    const v = `translate(${x.toFixed(2)}px,${y.toFixed(2)}px) rotate(${r.toFixed(2)}deg) scale(${sx.toFixed(3)},${sy.toFixed(3)})`;
    if (last[n] !== v) { el.style.transform = v; last[n] = v; }
  }
  return {
    has: n => !!P[n],
    set,
    /* tambahan dari trik: digabung ke pose biasa saat set() dipanggil */
    add(n, r = 0, x = 0, y = 0, sx = 1, sy = 1) { const a = A[n] || (A[n] = [0, 0, 0, 1, 1]); a[0] += r; a[1] += x; a[2] += y; a[3] *= sx; a[4] *= sy; },
    /* bagian yang hanya digerakkan trik (tidak di-set pose) tetap diterapkan, lalu dikembalikan saat trik selesai */
    flush() {
      for (const n in A) if (!done[n]) { set(n); ext[n] = 1; }
      for (const n in ext) if (!A[n] && !done[n]) { set(n); delete ext[n]; }
      for (const n in A) delete A[n]; for (const n in done) delete done[n];
    },
    op(n, o) { const el = P[n]; if (el && last[n + 'o'] !== o) { el.style.opacity = o; last[n + 'o'] = o; } },
    reset() { for (const n in P) { P[n].style.transform = ''; P[n].style.opacity = ''; } for (const k in last) delete last[k]; },
  };
}

/* fase kaki berkaki empat: jalan (lateral), lari derap/trot (diagonal), gallop (rotari) */
const GAIT = {
  walk: { hn: 0, fn: .25, hf: .5, ff: .75 },
  trot: { hn: 0, ff: 0, fn: .5, hf: .5 },
  gallop: { hf: 0, hn: .1, ff: .45, fn: .55 },
};
function kaki4(R, s, o) {
  const run = GAIT[o.run || 'trot'];
  for (const L of ['fn', 'ff', 'hn', 'hf']) {
    const front = L[0] === 'f';
    const pw = s.ph + GAIT.walk[L], pr = s.ph + run[L];
    const aw = sin(TAU * pw) * o.A, ar = sin(TAU * pr) * o.Ar;
    const fw = swing(pw) * o.K, fr = swing(pr) * o.Kr;
    const m = s.mv * (s.legDamp ?? 1);                 // ayunan langkah diredam saat melayang di udara
    let up = lerp(aw, ar, s.rw) * m, lo = lerp(fw, fr, s.rw) * m;
    up += (s.leg[L] || 0); lo += (s.legL[L] || 0);
    R.set(L + 'u', up + (front ? 0 : -lo * .25));
    R.set(L + 'l', front ? -lo : lo * .9 - up * .35);
  }
}

/* ---------- profil tiap hewan ---------- */
const PROF = {
  anjing: {
    gerak: 'darat', v: 70, lari: 190, stride: 66, strideR: 120, jeda: [1.2, 3.2], lariP: .45, aman: 10,
    idle: [['endus', 2.6], ['toleh', 2.2], ['kibas', 1.6], ['garuk', 1.4]],
    pose(R, s) {
      const e = s.e;
      s.leg = {}; s.legL = {};
      if (e.garuk) { s.leg.hn = sin(s.t * 26) * 14 * e.garuk + 18 * e.garuk; s.legL.hn = 30 * e.garuk; }
      kaki4(R, s, { A: 20, Ar: 34, K: 32, Kr: 46, run: 'gallop' });
      const bob = (1 - cos(TAU * 2 * s.ph)) * .5, gal = sin(TAU * s.ph);
      R.set('bd', gal * 3 * s.rw * s.mv, 0, -bob * 3 * s.mv * (1 - s.rw) - (gal + 1) * 4 * s.rw * s.mv + sin(s.t * TAU * 1.6) * .6 * (1 - s.mv));
      R.set('gs', 0, 0, 0, 1 - s.rw * s.mv * .06, 1);
      const look = s.look * (8 + 6 * s.attn);
      R.set('nk', -16 * e.endus + 7 * e.toleh * sin(s.t * 1.7) + sin(TAU * 2 * s.ph) * 3 * s.mv - 4 * s.rw * s.mv + look * .4 + 6 * s.act);
      R.set('hd', -8 * e.endus + sin(s.t * 18) * 2 * e.endus + 10 * e.toleh * sin(s.t * 1.1 + 1) + look * .6 + 8 * s.attn - 6 * s.rw * s.mv);
      // terengah: rahang & lidah bergerak cepat saat diam/setelah berlari; menggonggong saat bersuara
      const pant = (1 - s.mv * .6) * (1 - e.endus) * (.55 + .45 * s.tired);
      const bark = s.talk * Math.abs(sin(s.t * TAU * 4.2));
      R.set('jw', -(pant * (5 + 4 * sin(s.t * TAU * 3.2)) + bark * 16));
      R.set('tg', 0, 0, sin(s.t * TAU * 3.2) * .8 * pant, 1, .35 + pant * .75 + bark * .2);
      const wag = .6 + s.attn * .8 + e.kibas * 1.2 + s.act * 1.6;
      const wf = 2.4 + s.attn * 2 + e.kibas * 3 + s.act * 4;
      R.set('t1', sin(s.t * TAU * wf) * 10 * wag - 6 * s.rw * s.mv + 8);
      R.set('t2', sin(s.t * TAU * wf - 1.2) * 12 * wag + 4);
      R.set('er', sin(TAU * 2 * s.ph) * 5 * s.mv + sin(s.t * 3) * 2 - 12 * s.rw * s.mv + s.flick * 10 - 8 * s.attn);
    },
  },
  kucing: {
    gerak: 'darat', v: 48, lari: 160, stride: 54, strideR: 100, jeda: [1.8, 4.5], lariP: .2, aman: 10,
    idle: [['regang', 3.2], ['toleh', 2.6], ['duduk', 0], ['jilat', 0]],
    pose(R, s) {
      const e = s.e; s.leg = {}; s.legL = {};
      // meregangkan tubuh: kaki depan maju, dada turun, ekor tegak
      if (e.regang) { s.leg.fn = 34 * e.regang; s.leg.ff = 30 * e.regang; s.legL.fn = -10 * e.regang; s.legL.ff = -10 * e.regang; s.leg.hn = -6 * e.regang; s.leg.hf = -6 * e.regang; }
      kaki4(R, s, { A: 18, Ar: 32, K: 30, Kr: 44, run: 'gallop' });
      const bob = (1 - cos(TAU * 2 * s.ph)) * .5;
      R.set('bd', -7 * e.regang + sin(TAU * s.ph) * 2 * s.rw * s.mv, 0, -bob * 2 * s.mv + 14 * e.regang + sin(s.t * TAU * .45) * .5);
      const look = s.look * 10 * (.5 + s.attn);
      R.set('nk', -8 * e.regang + 8 * e.toleh * sin(s.t * .9) + look * .3);
      R.set('hd', 12 * e.toleh * sin(s.t * .9 + .6) + look * .7 + sin(s.t * 1.3) * 2 + 6 * s.attn + 6 * s.act - 4 * e.regang);
      // ekor: lengkung halus mengikuti keseimbangan tubuh, ujung berkedut
      const tw = sin(s.t * TAU * .35), tip = sin(s.t * TAU * (1.2 + s.attn * 2)) * (6 + 10 * s.attn);
      R.set('t1', tw * 6 - s.mv * 4 + 10 * e.regang + sin(TAU * s.ph) * 3 * s.mv);
      R.set('t2', tw * 8 + sin(s.t * TAU * .35 - .8) * 4 - 16 * s.rw * s.mv);
      R.set('t3', tip + s.flick * 18 - 20 * s.rw * s.mv);
      R.set('er', s.flick * -14 + sin(s.t * 2.1) * 2 + 4 * s.attn - 18 * s.act);
      R.set('er2', s.flick2 * -12 + sin(s.t * 2.3) * 2 - 14 * s.act);
      R.set('jw', -s.talk * (8 + 6 * Math.abs(sin(s.t * TAU * 2))));
      R.set('ks', sin(s.t * 3.4) * 2 + s.attn * 3);
    },
  },
  kuda: {
    gerak: 'darat', v: 60, lari: 210, stride: 82, strideR: 170, jeda: [1.2, 3.5], lariP: .45, aman: 16,
    idle: [['rumput', 4.5], ['kibas', 1.6], ['hentak', 1.8], ['toleh', 2.6]],
    pose(R, s) {
      const e = s.e; s.leg = {}; s.legL = {};
      if (e.hentak) { const h = Math.max(0, sin(s.t * 9)) * e.hentak; s.leg.fn = 26 * h; s.legL.fn = 60 * h; }
      if (s.act) { s.leg.fn = 46 * s.act + sin(s.t * 14) * 12 * s.act; s.legL.fn = 80 * s.act; s.leg.ff = 40 * s.act + sin(s.t * 14 + 1.5) * 12 * s.act; s.legL.ff = 74 * s.act; s.leg.hn = -16 * s.act; s.leg.hf = -14 * s.act; }
      kaki4(R, s, { A: 16, Ar: 34, K: 36, Kr: 62, run: 'gallop' });
      const g = sin(TAU * s.ph), bob = (1 - cos(TAU * 2 * s.ph)) * .5;
      R.set('bd', g * 4 * s.rw * s.mv, 0, -bob * 2.5 * s.mv * (1 - s.rw) - (g + 1) * 6 * s.rw * s.mv + sin(s.t * TAU * .35) * .6);
      const look = s.look * 7 * (.5 + s.attn);
      // leher berayun mengikuti langkah (kuda mengangguk saat berjalan)
      R.set('nk', -34 * e.rumput + sin(TAU * 2 * s.ph + .5) * 5 * s.mv * (1 - s.rw) + g * 8 * s.rw * s.mv + 7 * e.kibas * sin(s.t * 9) + look * .4 + 14 * s.act);
      R.set('hd', -16 * e.rumput + sin(s.t * 1.2) * 2 + 6 * e.toleh * sin(s.t * 1.3) + look * .6 - 6 * s.act);
      R.set('mn', sin(s.t * TAU * .5) * 2 + g * 8 * s.rw * s.mv + 6 * e.kibas * sin(s.t * 9 - .6));
      R.set('jw', -(s.talk * 10 * Math.abs(sin(s.t * TAU * 3)) + e.rumput * 4 * Math.max(0, sin(s.t * 7))));
      R.set('t1', sin(s.t * TAU * .4) * 5 - 28 * s.rw * s.mv + 3 * s.mv + 12 * e.kibas * sin(s.t * 10));
      R.set('t2', sin(s.t * TAU * .4 - .8) * 7 - 22 * s.rw * s.mv + 14 * e.kibas * sin(s.t * 10 - 1));
      R.set('er', s.flick * -16 + sin(s.t * 1.7) * 3 - 10 * s.rw * s.mv + 8 * s.attn);
      R.set('er2', s.flick2 * -14 + sin(s.t * 1.9) * 3 - 10 * s.rw * s.mv);
    },
  },
  sapi: {
    gerak: 'darat', v: 24, stride: 60, jeda: [3, 7], aman: 16,
    idle: [['rumput', 6], ['rumput', 5], ['toleh', 3], ['kibas', 1.8]],
    pose(R, s) {
      const e = s.e; s.leg = {}; s.legL = {};
      kaki4(R, s, { A: 13, Ar: 13, K: 24, Kr: 24 });
      const bob = (1 - cos(TAU * 2 * s.ph)) * .5;
      R.set('bd', sin(TAU * s.ph) * 1 * s.mv, 0, -bob * 2 * s.mv + sin(s.t * TAU * .25) * .8);
      const chew = e.rumput * (sin(s.t * TAU * 1.6) * .5 + .5);
      const look = s.look * 6 * (.5 + s.attn);
      R.set('nk', -26 * e.rumput + 8 * e.toleh * sin(s.t * .8) + sin(TAU * 2 * s.ph + .4) * 3 * s.mv + look * .4 + 10 * s.act);
      R.set('hd', -18 * e.rumput + sin(s.t * 1.1) * 2 + 8 * e.toleh * sin(s.t * .8 + .7) + look * .6 + 4 * s.attn + 6 * s.act);
      R.set('jw', -(chew * 6 + s.talk * (8 + 4 * sin(s.t * TAU * 1.2))) + chew * 2);
      // ekor sesekali mengibas mengusir lalat
      const sw = e.kibas ? sin(s.t * 11) * 26 * e.kibas : sin(s.t * TAU * .3) * 4;
      R.set('t1', sw + 2 * s.mv); R.set('t2', sw * 1.3 + sin(s.t * TAU * .3 - .7) * 5);
      R.set('er', s.flick * -20 + sin(s.t * 1.4) * 4 + 6 * s.attn);
    },
  },
  ayam: {
    gerak: 'darat', v: 40, lari: 110, stride: 30, strideR: 50, jeda: [1.4, 3.6], lariP: .15, aman: 10,
    idle: [['patuk', 2.6], ['cakar', 1.8], ['toleh', 2], ['kepak', 1.2]],
    pose(R, s) {
      const e = s.e;
      // dua kaki: berlawanan fase, lutut menekuk saat diangkat; cakar tanah = satu kaki menggaruk ke belakang
      const legs = [['ln', 0], ['lf', .5]];
      for (const [L, o] of legs) {
        const p = s.ph + o, a = sin(TAU * p) * lerp(26, 38, s.rw) * s.mv, f = swing(p) * 40 * s.mv;
        let up = a, lo = -f * .6 + a * .2;
        if (L === 'ln' && e.cakar) { const c = sin(s.t * 13); up += (-20 + c * 18) * e.cakar; lo += (-30 - c * 20) * e.cakar; }
        R.set(L + 'u', up); R.set(L + 'l', lo);
      }
      const bob = (1 - cos(TAU * 2 * s.ph)) * .5;
      R.set('bd', sin(TAU * 2 * s.ph) * 2 * s.mv - 8 * e.patuk * Math.max(0, sin(s.t * 10)) - 6 * s.act, 0, -bob * 3 * s.mv + sin(s.t * TAU * 1.2) * .5);
      // kepala "terkunci" lalu mendorong maju saat berjalan (ciri khas ayam)
      const hb = ((s.ph * 2) % 1), thrust = hb < .55 ? -hb / .55 : -(1 - (hb - .55) / .45);
      const peck = e.patuk * Math.max(0, sin(s.t * 10)) ** 2;
      const look = s.look * 10 * (.5 + s.attn);
      R.set('nk', -36 * peck + 10 * e.toleh * sin(s.t * 3) + look * .4 + 14 * s.act * Math.max(0, sin(s.t * 4)), thrust * 9 * s.mv);
      R.set('hd', -20 * peck + 16 * e.toleh * Math.sign(sin(s.t * 2.2)) + look * .6 + 18 * s.act);
      R.set('cm', sin(s.t * 7) * 3 * (s.mv + peck) + peck * 4);
      R.set('wt', sin(s.t * 8) * 6 * (s.mv + peck) + peck * 10);
      R.set('bk', s.talk * 18 * Math.abs(sin(s.t * TAU * 2.4)) + s.act * 10);
      const flap = Math.max(e.kepak, s.act);
      R.set('wn', -flap * (24 + 22 * sin(s.t * TAU * 7)) + sin(s.t * 1.7) * 1.5);
      R.set('t1', sin(s.t * TAU * .5) * 2 + sin(TAU * 2 * s.ph) * 2 * s.mv + flap * 6);
    },
  },
  elang: {
    gerak: 'terbang', v: 70, jeda: [0, .6], aman: 6, naik: 34,
    idle: [['toleh', 2], ['luncur', 4]],
    pose(R, s) {
      const e = s.e;
      // kepak beberapa kali lalu meluncur (melayang) – sayap tetap terentang saat meluncur
      const bout = (s.t % 4.2) < 1.8 ? 1 : 0; s.flapW = lerp(s.flapW ?? 1, Math.max(bout * (1 - e.luncur), s.act, s.kuat), Math.min(1, s.dt * 3));
      s.wp = (s.wp || 0) + s.dt * (1.9 + s.act * 1.6 + s.kuat * 1.4) * s.flapW;
      const w = cos(TAU * s.wp), glide = 1 - s.flapW;
      const sy = lerp(.55, w * .95 + .05, s.flapW);
      R.set('wn', glide * -3, 0, 0, 1, sy); R.set('wf', glide * -3, 0, 0, 1, sy * .92 + .04);
      const hf = sin(TAU * s.wp - .7) * s.flapW;
      R.set('wnh', hf * 14 - glide * 4, 0, 0, 1, 1 - Math.max(0, -hf) * .25);
      R.set('wfh', hf * 12 - glide * 4, 0, 0, 1, 1 - Math.max(0, -hf) * .2);
      const lift = -w * 5 * s.flapW;
      R.set('bd', sin(s.t * .8) * 2.5 + s.pitch * 10, 0, lift);
      // kepala menstabilkan diri melawan gerak badan, menoleh mencari mangsa
      R.set('hd', -s.pitch * 9 + 8 * e.toleh * sin(s.t * 2.6) + s.look * 6 * (.5 + s.attn) + sin(s.t * 1.4) * 2);
      R.set('bk', s.talk * 14 * Math.abs(sin(s.t * TAU * 2.6)));
      R.set('t1', sin(s.t * 1.1) * 4 - s.pitch * 12 + w * 2 * s.flapW, 0, 0, 1, 1 + glide * .08);
      R.set('lg', sin(s.t * 1.6) * 2);
    },
  },
  merpati: {
    gerak: 'terbang', v: 90, jeda: [0, .5], aman: 6, naik: 26,
    idle: [['luncur', 1.6], ['toleh', 1.5]],
    pose(R, s) {
      const e = s.e;
      s.flapW = lerp(s.flapW ?? 1, Math.max(1 - e.luncur, s.act), Math.min(1, s.dt * 5));
      s.wp = (s.wp || 0) + s.dt * (4.2 + s.act * 2.5) * s.flapW;
      const w = cos(TAU * s.wp), glide = 1 - s.flapW;
      const sy = lerp(.45, w * .9 + .02, s.flapW);
      R.set('wn', 0, 0, 0, 1, sy); R.set('wf', 0, 0, 0, 1, sy * .9 + .05);
      const hf = sin(TAU * s.wp - .8) * s.flapW;
      R.set('wnh', hf * 18, 0, 0, 1, 1 - Math.max(0, -hf) * .3); R.set('wfh', hf * 16, 0, 0, 1, 1 - Math.max(0, -hf) * .3);
      R.set('bd', sin(s.t * 1.3) * 2 + s.pitch * 10, 0, -w * 4 * s.flapW);
      R.set('hd', -s.pitch * 8 + 8 * e.toleh * Math.sign(sin(s.t * 2)) + s.look * 6 * (.5 + s.attn), 0, w * 1.5 * s.flapW);
      R.set('bk', s.talk * 10 * Math.abs(sin(s.t * TAU * 2)));
      R.set('t1', sin(s.t * 1.7) * 4 - s.pitch * 10, 0, 0, 1, 1 + glide * .1);
      R.set('lg', 0);
    },
  },
  'burung-hantu': {
    gerak: 'diam', idle: [['tolehK', 3.2], ['tolehN', 3.2], ['bulu', 1.4], ['sayap', 2.4], ['miring', 2.4]],
    pose(R, s) {
      const e = s.e;
      // kepala berputar (rotasi + pergeseran wajah memberi kesan menoleh 3D)
      const turn = -e.tolehK + e.tolehN + s.look * .45 * (.4 + s.attn) + (s.act ? sin(s.t * 5) * s.act : 0);
      R.set('hd', turn * 10 + 14 * e.miring * sin(s.t * .9), 0, -Math.abs(turn) * 1.5);
      R.set('fc', 0, turn * 22, 0, 1 - Math.abs(turn) * .2, 1);
      const ruff = e.bulu * Math.abs(sin(s.t * 18));
      R.set('bd', 0, 0, 0, 1 + sin(s.t * TAU * .3) * .012 + ruff * .05, 1 + sin(s.t * TAU * .3) * .02 + ruff * .04);
      R.set('wn', -e.sayap * 46 + ruff * 8 + sin(s.t * 1.1) * 1);
      R.set('wf', e.sayap * 10 - ruff * 8 - sin(s.t * 1.1) * 1);
      R.op('fc', s.fcOp.toFixed(2));
      R.set('bk', 0, 0, 0, 1 + s.talk * .25 * Math.abs(sin(s.t * TAU * 1.6)), 1 + s.talk * .35 * Math.abs(sin(s.t * TAU * 1.6)));
      R.set('lg', 0);
    },
  },
  paus: {
    gerak: 'renang', v: 26, jeda: [.5, 2.2], aman: 0, naik: 18,
    idle: [['sembur', 3.2], ['sirip', 3]],
    pose(R, s) {
      const e = s.e;
      // ekor bergerak naik-turun; gelombang merambat dari tubuh ke sirip ekor (fase tertinggal)
      s.wp = (s.wp || 0) + s.dt * (.32 + s.mv * .22 + s.act * .4);
      const a = .7 + s.mv * .6 + s.act;
      R.set('s1', sin(TAU * s.wp) * 2.2 * a);
      R.set('s2', sin(TAU * s.wp - .9) * 5 * a);
      R.set('fl', sin(TAU * s.wp - 1.8) * 11 * a);
      R.set('bd', sin(TAU * s.wp + 1.4) * 1.6 * a + s.pitch * 8, 0, sin(TAU * s.wp + 1.4) * 2);
      R.set('fin', sin(s.t * .8) * 8 - 6 + e.sirip * 22 * sin(s.t * 2.4));
      R.set('fin2', sin(s.t * .8 + .6) * 6 - 4);
      const sp = Math.max(e.sembur, s.act * .9);
      R.set('sp', 0, 0, (1 - sp) * 8, .3 + sp * .9, sp * (1 + sin(s.t * 9) * .05));
      R.op('sp', (sp > .02 ? sp : 0).toFixed(2));
      R.set('jw', -s.talk * 2);
    },
  },
  'lumba-lumba': {
    gerak: 'renang', v: 95, jeda: [0, 1], aman: 0, naik: 30,
    idle: [['putar', 1.4]],
    pose(R, s) {
      const e = s.e;
      s.wp = (s.wp || 0) + s.dt * (.9 + s.mv * 1.2 + s.act * 1.5);
      const a = .8 + s.mv * .5 + s.act * .6;
      R.set('s1', sin(TAU * s.wp) * 3 * a);
      R.set('s2', sin(TAU * s.wp - 1) * 7 * a);
      R.set('fl', sin(TAU * s.wp - 2) * 16 * a);
      R.set('bd', sin(TAU * s.wp + 1.4) * 2.2 * a + s.pitch * 12 + e.putar * 6 * sin(s.t * 6), 0, sin(TAU * s.wp + 1.4) * 2.5);
      R.set('fin', sin(s.t * 2) * 10 - 4); R.set('fin2', sin(s.t * 2 + .8) * 8 - 2);
      R.set('jw', -s.talk * 9 * Math.abs(sin(s.t * TAU * 4)));
    },
  },
};

/* =====================================================================
   TRIK: gerakan spesial per hewan (muncul acak setiap beberapa detik & saat diklik)
   Tiap trik = [durasi detik, syarat (0 kapan saja, 1 saat berdiri diam, 2 saat berlari), fungsi(R, s, p, D), opsi]
   p = kemajuan 0→1. Fungsi menambah sudut bagian tubuh lewat R.add() dan menggerakkan seluruh tubuh lewat
   s.jy (naik/turun), s.jr (rotasi), s.sq (mampat/regang), s.push (maju), s.spinX / s.rollY (berputar/berguling).
   ===================================================================== */
const seg = (p, a, b) => clamp((p - a) / (b - a), 0, 1);
const bump = (p, a, b) => { const q = (p - a) / (b - a); return q > 0 && q < 1 ? sin(Math.PI * q) : 0; };
const hold = (p, a, b, k = .2) => env(p - a, b - a, k);
/* rotasi seluruh tubuh dengan titik tumpu di tanah sejauh dx dari tengah (mis. kaki belakang saat kuda berdiri) */
function pivotRot(s, deg, dx) { const r = deg * Math.PI / 180; s.jr += deg; s.jox += dx * (1 - cos(r)); s.joy -= dx * sin(r); }
/* lompatan lengkap: ancang-ancang (mampat) → melayang (parabola, badan menukik mengikuti lintasan) → mendarat (mampat + debu) */
function loncat(s, p, D, o) {
  const a = o.a ?? .22, b = o.b ?? .72, k = o.k ?? '';
  const q = seg(p, a, b), up = p > a && p < b;
  const air = hold(p, a, b, .18);
  const cr = bump(p, Math.max(0, a - .22), a + .04), ld = bump(p, b - .03, Math.min(1, b + .24));
  s.jy -= Math.min(o.H, s.atas) * 4 * q * (1 - q);
  if (up) s.jr += (o.rot ?? 10) * sin(TAU * q);
  s.sq += -(o.sq ?? .1) * (cr + ld * 1.2) + .04 * bump(p, a, b);
  if (up && o.jauh) s.push += s.ingat('v' + k, Math.min(o.jauh, s.room) / ((b - a) * D));
  s.legDamp = Math.min(s.legDamp, 1 - air * .85);
  if (p >= b && s.sekali('darat' + k)) s.fx(o.fx || 'debu', o.n || 8);
  return { q, air, cr, ld };
}
/* sudut tambahan kaki depan [atas, bawah] & kaki belakang [atas, bawah] hewan berkaki empat */
function kakiK(R, f, b) {
  R.add('fnu', f[0]); R.add('ffu', f[0] * .9); R.add('fnl', f[1]); R.add('ffl', f[1] * .9);
  R.add('hnu', b[0]); R.add('hfu', b[0] * .9); R.add('hnl', b[1]); R.add('hfl', b[1] * .9);
}
/* burung menukik: sayap dilipat, badan menukik, lalu menarik naik dengan cakar terjulur */
const tukik = (H, A) => (R, s, p) => {
  const d = hold(p, 0, .5, .3), u = bump(p, .42, .85);
  s.jy += H * ease(seg(p, .05, .45)) * (1 - ease(seg(p, .45, .9))) - H * .22 * bump(p, .6, 1);
  s.jr += -A * d + A * .7 * u;
  s.push += 70 * hold(p, 0, .8, .25);
  R.add('wn', 0, 0, 0, 1, 1 - .6 * d); R.add('wf', 0, 0, 0, 1, 1 - .6 * d);
  R.add('wnh', -24 * d); R.add('wfh', -20 * d);
  R.add('lg', 46 * bump(p, .34, .66)); R.add('t1', 6 * d, 0, 0, 1, 1 - .15 * d);
  s.kuat = Math.max(s.kuat, u);
};
/* lumba-lumba melompat keluar air (opsional salto di udara), cipratan saat keluar & masuk */
const lompatLumba = flip => (R, s, p, D) => {
  const A = .3, B = .76, a = ease(seg(p, 0, A)), q = seg(p, A, B), dn = ease(seg(p, B, 1));
  const tot = Math.min(220, s.atas * (flip ? .6 : .78)), rise = tot * .33, H = tot * .67;      // tinggi lompatan menyesuaikan ruang panggung
  if (p < A) { s.jy -= rise * a; s.jr += 38 * a; }
  else if (p < B) {
    s.jy -= rise + H * 4 * q * (1 - q);
    s.jr += 38 * cos(Math.PI * q) + (flip ? 360 * ease(seg(q, .12, .88)) : 0);
    s.push += s.ingat('v', Math.min(200, s.room) / ((B - A) * D));
  } else { s.jy -= rise * (1 - dn); s.jr -= 38 * (1 - dn); }
  R.add('fl', sin(s.t * TAU * 3.2) * 22 * bump(p, 0, A + .05));
  if (p >= A + .02 && s.sekali('keluar')) s.fx('ciprat', 12);
  if (p >= B - .04 && s.sekali('masuk')) s.fx('ciprat', 16);
};

const TRIK = {
  anjing: {
    lompat: [1.15, 0, (R, s, p, D) => {
      const j = loncat(s, p, D, { H: 92, jauh: 150, rot: 12 }), t = j.cr + j.ld * .7, e = j.air;
      kakiK(R, [36 * e + 8 * t, -16 * e - 34 * t], [-34 * e + 14 * t, 12 * e + 30 * t]);
      R.add('t1', -14 * e); R.add('t2', -10 * e); R.add('er', -24 * e); R.add('nk', 5 * e); R.add('jw', -6 * e);
    }],
    // membungkuk mengajak main (dada turun, pantat naik, ekor mengibas) lalu berlari kencang
    ajak: [2.6, 1, (R, s, p) => {
      const w = hold(p, 0, .78, .22), h = bump(p, .8, 1);
      pivotRot(s, -17 * w, 98);
      s.jy -= 16 * h;
      kakiK(R, [60 * w, -26 * w], [8 * w, 4 * w]);
      R.add('t1', sin(s.t * TAU * 5.5) * 16 * w + 14 * w); R.add('t2', sin(s.t * TAU * 5.5 - 1.1) * 20 * w);
      R.add('nk', 14 * w); R.add('hd', 6 * w + sin(s.t * TAU * 1.2) * 4 * w); R.add('er', -10 * w); R.add('jw', -5 * w);
    }, { lalu: 'lari' }],
    // mengejar ekor: berputar-putar sambil melompat kecil
    putar: [2.2, 1, (R, s, p) => {
      const w = hold(p, 0, 1, .12), u = ease(seg(p, .06, .94)), f = TAU * p * 7;
      s.spinX = cos(TAU * 2 * u);
      s.jy -= Math.abs(sin(TAU * 6 * p)) * 5 * w;
      R.add('fnu', sin(f) * 16 * w); R.add('ffu', -sin(f) * 16 * w); R.add('hnu', -sin(f) * 14 * w); R.add('hfu', sin(f) * 14 * w);
      R.add('fnl', -Math.max(0, cos(f)) * 26 * w); R.add('ffl', -Math.max(0, -cos(f)) * 26 * w);
      R.add('hd', -10 * w); R.add('t1', 18 * w + sin(s.t * TAU * 6) * 10 * w);
    }],
  },
  kucing: {
    // mengendap, pantat bergoyang, lalu menerkam
    terkam: [2.3, 1, (R, s, p, D) => {
      const c = hold(p, 0, .58, .2), wig = bump(p, .28, .56);
      s.sq -= .07 * c; s.jr += sin(s.t * 28) * 1.6 * wig;
      kakiK(R, [10 * c, -26 * c], [12 * c, 26 * c]);
      R.add('nk', -10 * c); R.add('hd', 8 * c); R.add('t1', -12 * c); R.add('t3', sin(s.t * 22) * 22 * c); R.add('er', 8 * c); R.add('er2', 8 * c);
      const j = loncat(s, p, D, { a: .58, b: .84, H: 72, jauh: 170, rot: 14, sq: .08 }), e = j.air;
      kakiK(R, [44 * e, -8 * e], [-40 * e, 6 * e]);
      R.add('t1', -18 * e); R.add('t2', -10 * e); R.add('jw', -8 * e);
    }],
    // melompat tinggi menangkap sesuatu, kaki depan mencakar udara
    tangkap: [1.5, 1, (R, s, p, D) => {
      const e = loncat(s, p, D, { a: .25, b: .76, H: 130, rot: 0 }).air, sw = sin(s.t * 30);
      s.jr += 24 * e;
      kakiK(R, [0, 0], [-18 * e, 18 * e]);
      R.add('fnu', 70 * e + sw * 16 * e); R.add('fnl', -36 * e); R.add('ffu', 58 * e - sw * 16 * e); R.add('ffl', -30 * e);
      R.add('hd', 16 * e); R.add('t1', 20 * e); R.add('t2', 14 * e); R.add('er', -10 * e);
    }],
  },
  kuda: {
    // berdiri dengan dua kaki belakang, kaki depan mengayuh udara
    berdiri: [2.3, 1, (R, s, p) => {
      const w = hold(p, 0, .84, .26), pw = sin(s.t * 12);
      pivotRot(s, 26 * w, 96);
      R.add('fnu', 46 * w + pw * 14 * w); R.add('fnl', -80 * w); R.add('ffu', 40 * w - pw * 14 * w); R.add('ffl', -74 * w);
      R.add('hnu', -6 * w); R.add('hfu', -6 * w); R.add('hnl', 14 * w); R.add('hfl', 12 * w);
      R.add('nk', 16 * w); R.add('hd', -8 * w); R.add('mn', 8 * w); R.add('t1', -12 * w); R.add('jw', -6 * w);
      if (p > .84 && s.sekali('turun')) s.fx('debu', 10);
    }],
    // menendang ke belakang
    tendang: [1.5, 1, (R, s, p) => {
      const w = bump(p, .12, .72);
      pivotRot(s, -13 * w, -50);
      s.jy -= 8 * bump(p, .14, .5);
      R.add('hnu', -58 * w); R.add('hfu', -50 * w); R.add('hnl', -12 * w); R.add('hfl', -10 * w);
      R.add('nk', -14 * w); R.add('hd', -6 * w); R.add('t1', 30 * w); R.add('t2', 20 * w); R.add('mn', -6 * w);
      if (p > .72 && s.sekali('turun')) s.fx('debu', 9);
    }],
    // melompat saat berderap, kaki dilipat
    lompat: [1.1, 2, (R, s, p, D) => {
      const e = loncat(s, p, D, { a: .18, b: .74, H: 90, rot: 9 }).air;
      kakiK(R, [52 * e, -96 * e], [-30 * e, 56 * e]);
      R.add('nk', -8 * e); R.add('mn', 10 * e); R.add('t1', -16 * e);
    }],
  },
  sapi: {
    // melompat girang dua kali sambil menendang ke belakang
    girang: [2.1, 1, (R, s, p, D) => {
      let e = 0;
      for (const i of [0, 1]) e = Math.max(e, loncat(s, p, D, { a: .1 + i * .44, b: .36 + i * .44, H: 46, rot: -9, jauh: 30, sq: .06, k: i, n: 6 }).air);
      const w = hold(p, 0, 1, .1);
      R.add('hnu', -44 * e); R.add('hfu', -38 * e); R.add('hnl', -8 * e);
      R.add('fnu', 14 * e); R.add('fnl', -30 * e); R.add('ffu', 10 * e); R.add('ffl', -26 * e);
      R.add('t1', 40 * w); R.add('t2', 20 * w); R.add('nk', 8 * e - 6 * w); R.add('hd', sin(s.t * 9) * 6 * w); R.add('er', -14 * e);
    }],
    // menggeleng mengusir lalat
    geleng: [1.7, 1, (R, s, p) => {
      const w = hold(p, 0, 1, .15), f = s.t * TAU * 4.5;
      R.add('hd', sin(f) * 14 * w); R.add('nk', sin(f - .5) * 5 * w + 4 * w); R.add('er', sin(f + 1) * 30 * w); R.add('bd', sin(f) * w);
      R.add('t1', sin(f * .5) * 10 * w);
    }],
  },
  ayam: {
    // terbang pendek sambil mengepak
    terbang: [1.6, 1, (R, s, p, D) => {
      const j = loncat(s, p, D, { a: .18, b: .8, H: 115, rot: -6, jauh: 90, sq: .08 }), e = j.air, fl = Math.max(e, j.cr * .6);
      R.add('wn', -fl * (30 + 30 * sin(s.t * TAU * 8)));
      R.add('lnu', 22 * e); R.add('lnl', -34 * e); R.add('lfu', 12 * e); R.add('lfl', -24 * e);
      R.add('t1', 10 * e); R.add('nk', 8 * e); R.add('bk', 8 * e);
    }],
    // berkokok: dada membusung, leher tegak, paruh terbuka
    kokok: [2.4, 1, (R, s, p) => {
      const w = hold(p, .04, .92, .2), o = hold(p, .3, .85, .15);
      s.jr += 9 * w;
      R.add('nk', 24 * w); R.add('hd', 10 * w - 6 * o);
      R.add('bk', o * (16 + 6 * sin(s.t * TAU * 3)));
      R.add('wn', -36 * bump(p, .04, .3) * Math.abs(sin(s.t * TAU * 6)));
      R.add('wt', sin(s.t * 22) * 10 * o); R.add('cm', sin(s.t * 18) * 4 * o); R.add('t1', 6 * w);
    }],
  },
  elang: {
    tukik: [3, 0, tukik(85, 34)],
    // terbang menanjak dengan kepakan kuat
    naik: [2.4, 0, (R, s, p) => { const w = hold(p, 0, 1, .2); s.kuat = Math.max(s.kuat, w); s.jy -= 40 * sin(Math.PI * p); s.jr += 16 * w; R.add('t1', 8 * w, 0, 0, 1, 1.1); }],
  },
  merpati: {
    // salto ke belakang (perilaku asli merpati "tumbler")
    salto: [1.3, 0, (R, s, p) => {
      const u = ease(seg(p, .1, .86)), f = bump(p, .06, .9);
      s.jr += 360 * u; s.jy -= 28 * sin(Math.PI * p);
      R.add('wn', 0, 0, 0, 1, 1 - .55 * f); R.add('wf', 0, 0, 0, 1, 1 - .55 * f); R.add('t1', 0, 0, 0, 1, 1 - .2 * f);
    }],
    tukik: [2.2, 0, tukik(60, 30)],
  },
  'burung-hantu': {
    // menganggukkan kepala ke samping (cara burung hantu mengukur jarak)
    angguk: [2.6, 0, (R, s, p) => { const w = hold(p, 0, 1, .15), f = s.t * TAU * 1.3; R.add('hd', sin(f) * 12 * w, sin(f) * 7 * w, -Math.abs(cos(f)) * 6 * w); }],
    // memutar kepala hampir ke belakang (wajah menghilang, terlihat bagian belakang kepala)
    putar: [3.2, 0, (R, s, p) => {
      const w = hold(p, 0, 1, .32), tv = 1.9 * w * s.ingat('arah', Math.random() < .5 ? -1 : 1);
      R.add('fc', 0, tv * 14, 0, 1 - Math.min(1, Math.abs(tv)) * .25, 1); R.add('hd', tv * 6);
      s.fcOp = clamp(1 - (Math.abs(tv) - .95) * 2.4, 0, 1);
    }],
    // merentangkan & mengepakkan sayap
    kepak: [2.4, 0, (R, s, p) => { const w = hold(p, 0, 1, .2), f = Math.abs(sin(s.t * TAU * 2)); R.add('wn', -50 * w - 22 * f * w); R.add('wf', 18 * w + 10 * f * w); R.add('bd', 0, 0, 0, 1 + .04 * w, 1 - .02 * w); R.add('hd', 0, 0, 6 * w); }],
  },
  paus: {
    // berguling memperlihatkan perut, sirip dada melambai
    guling: [3.6, 0, (R, s, p) => { const u = ease(seg(p, .05, .95)), w = hold(p, 0, 1, .15); s.rollY = cos(TAU * u); R.add('fin', sin(s.t * 3) * 26 * w); R.add('fl', sin(s.t * TAU * .9) * 6 * w); }],
    // dorongan ekor kuat ke atas, gelembung keluar
    dorong: [2.8, 0, (R, s, p) => {
      const w = hold(p, 0, 1, .2);
      s.jr += 16 * bump(p, 0, .55) - 9 * bump(p, .45, 1); s.jy -= 36 * sin(Math.PI * p); s.push += 50 * w;
      R.add('fl', sin(s.t * TAU * 1.4) * 14 * w); R.add('s2', sin(s.t * TAU * 1.4 - .9) * 5 * w);
      if (p > .15 && s.sekali('gel')) s.fx('gelembung', 12);
    }],
  },
  'lumba-lumba': {
    lompat: [2.3, 0, lompatLumba(false)],
    salto: [2.6, 0, lompatLumba(true)],
    guling: [1.5, 0, (R, s, p) => { s.rollY = cos(TAU * ease(seg(p, 0, 1))); R.add('fl', sin(s.t * TAU * 2) * 10 * hold(p, 0, 1)); }],
  },
};

/* efek partikel: debu saat mendarat, cipratan air, gelembung */
function partikel(st, svg, kind, n, sc) {
  if (calm()) return;
  const sr = st.getBoundingClientRect();
  const g = (kind === 'debu' ? $('[data-p=gs]', svg) : $('[data-p=bd]', svg)) || svg, r = g.getBoundingClientRect();
  const cx = r.left + r.width / 2 - sr.left, cy = (kind === 'debu' ? r.top + r.height / 2 : r.top + r.height * .35) - sr.top;
  for (let i = 0; i < n; i++) {
    const e = document.createElement('i'), a = Math.random() * 2 - 1;
    let dx, dy, z, lx = cx + a * r.width * .3, ly = cy;
    if (kind === 'debu') { dx = a * rnd(30, 80); dy = -rnd(4, 26); z = rnd(12, 24); }
    else if (kind === 'ciprat') { dx = a * rnd(20, 90); dy = -rnd(50, 130); z = rnd(5, 11); }
    else { dx = a * 20; dy = -rnd(80, 180); z = rnd(6, 14); lx = cx + a * r.width * .4; ly = cy + rnd(-10, 20) * sc; }
    e.className = 'ptk ' + kind;
    e.style.cssText = `left:${lx.toFixed(1)}px;top:${ly.toFixed(1)}px;--s:${(z * sc).toFixed(1)}px;--dx:${(dx * sc).toFixed(1)}px;--dy:${(dy * sc).toFixed(1)}px;--d:${rnd(.6, 1.1).toFixed(2)}s`;
    st.appendChild(e); setTimeout(() => e.remove(), 1300);
  }
}

function animasikan(st, fig, id) {
  const pr = PROF[id], svg = $('svg.ani', fig), roam = $('.roam', fig);
  if (!pr || !svg) return { face: 1 };
  const R = Rig(svg);
  const s = { t: 0, dt: 0, ph: 0, mv: 0, rw: 0, spd: 0, look: 0, lookT: 0, attn: 0, attnT: 0, talk: 0, act: 0, tired: 0,
              pitch: 0, flick: 0, flick2: 0, e: {}, leg: {}, legL: {}, face: 1 };
  let x = 0, y = 0, tx = 0, ty = 0, faceV = 1, dir = 1, vmax = pr.v || 0, mode = 'pause', wait = rnd(.6, 1.4);
  let idleN = null, idleT = 0, idleD = 0, nextIdle = rnd(1, 3), flickT = rnd(2, 5), flick2T = rnd(2, 6);
  let actT = -1, raf = 0, prev = 0, vis = true, scale = 1, R0 = 0;
  const TR = TRIK[id] || {};
  let trik = null, nextTrik = rnd(3.5, 6), forceRun = 0;
  s.sekali = k => !!trik && !trik.done[k] && (trik.done[k] = 1);
  s.ingat = (k, v) => trik ? (trik.mem[k] ??= v) : v;
  s.fx = (kind, n) => partikel(st, svg, kind, n, scale);
  st.trikUji = n => TR[n] && raf ? mulaiTrik(n) : 0;        // untuk pengujian: jalankan trik tertentu
  const box = { w: 0, h: 0 };

  function ukur() {                     // jangkauan gerak dihitung dari ukuran panggung & gambar hewan sebenarnya
    const sr = st.getBoundingClientRect(), vr = svg.getBoundingClientRect();
    scale = vr.width / 400 || 1;
    const b = ($('[data-p=bd]', svg) || svg).getBoundingClientRect();
    const half = Math.max(b.width, 40) / 2 + (pr.aman || 0);
    R0 = Math.max(0, sr.width / 2 - half - 8);
    box.w = sr.width; box.h = sr.height;
    // titik tumpu rotasi seluruh tubuh: di tanah (hewan darat) atau di tengah badan (terbang/berenang)
    const vb = svg.viewBox.baseVal, bd = $('[data-p=bd]', svg);
    let ox = 50, oy = (285 - vb.y) / vb.height * 100;
    if (pr.gerak !== 'darat' && bd) { const bb = bd.getBBox(); ox = (bb.x + bb.width / 2 - vb.x) / vb.width * 100; oy = (bb.y + bb.height / 2 - vb.y) / vb.height * 100; }
    roam.style.transformOrigin = `${ox.toFixed(1)}% ${oy.toFixed(1)}%`;
  }
  function mulaiTrik(name) {
    const [D, cond, fn, opt] = TR[name];
    trik = { name, D, fn, t: 0, opt: opt || {}, done: {}, mem: {} };
    idleN = null;
    s.room = Math.max(0, (dir > 0 ? x + R0 : R0 - x) / scale - 4);
    // ruang di atas tubuh saat ini (satuan gambar) agar lompatan tidak keluar panggung
    const sr = st.getBoundingClientRect(), b = ($('[data-p=bd]', svg) || svg).getBoundingClientRect();
    s.atas = Math.max(30, (b.top - sr.top) / scale - 10);    // ruang di depan hewan (agar tidak keluar panggung)
    if (pr.gerak === 'darat' && cond !== 2) { if (mode === 'go') { tx = x; mode = 'pause'; } wait = Math.max(wait, D + .5); }
    nextTrik = D + rnd(6, 11);
    return D;
  }
  function pilihTrik(manual) {
    if (manual && trik) return Math.max(.4, trik.D - trik.t);          // diklik saat trik berjalan: biarkan selesai
    let list = Object.keys(TR).filter(n => { const c = TR[n][1]; return c === 0 || (c === 1 && s.spd / scale < 12) || (c === 2 && s.rw > .5); });
    if (manual && !list.length) list = Object.keys(TR).filter(n => TR[n][1] !== 2);
    return list.length ? mulaiTrik(list[Math.floor(Math.random() * list.length)]) : 0;
  }
  function pilihTujuan() {
    if (pr.gerak === 'diam') return false;
    let nx = (Math.random() * 2 - 1) * R0;
    if (Math.abs(nx - x) < R0 * .45) nx = x > 0 ? -rnd(.3, 1) * R0 : rnd(.3, 1) * R0;
    tx = nx;
    if (pr.naik) ty = rnd(-1, 1) * pr.naik * scale;
    vmax = pr.lari && (forceRun || Math.random() < (pr.lariP || .3)) ? pr.lari : pr.v; forceRun = 0;
    return true;
  }
  function frame(now) {
    raf = requestAnimationFrame(frame);
    if (!vis) { prev = now; return; }
    const dt = Math.min(.05, prev ? (now - prev) / 1000 : .016); prev = now;
    s.t += dt; s.dt = dt;

    /* ---- penggerak: diam → berbalik → berjalan/berlari dengan percepatan & perlambatan alami ---- */
    if (mode === 'pause') {
      if ((wait -= dt) <= 0 && actT < 0 && !trik) {         // tidak berbalik arah di tengah trik
        if (pilihTujuan()) { const nd = tx < x ? 1 : -1; mode = nd !== dir ? 'turn' : 'go'; dir = nd; }
        else wait = 9e9;
      }
    }
    const want = mode === 'go' ? Math.min(vmax, Math.sqrt(2 * 140 * Math.abs(tx - x) / scale) * scale) : 0;
    const acc = (want > s.spd ? 120 : 260) * scale;
    s.spd += clamp(want - s.spd, -acc * dt, acc * dt);
    if (mode === 'turn') { if (Math.abs(faceV - dir) < .02) mode = 'go'; }
    if (mode === 'go') {
      x += -dir * s.spd * dt * (pr.gerak === 'darat' ? 1 : 1);
      if ((dir > 0 && x <= tx) || (dir < 0 && x >= tx) || Math.abs(tx - x) < 1) {
        x = tx; mode = 'pause'; wait = rnd(...pr.jeda);
        if (vmax > pr.v) s.tired = 1;
      }
    }
    faceV += clamp(dir - faceV, -dt * 5.5, dt * 5.5);       // berbalik ±0.35 detik (lebar tubuh menyempit lalu membuka)
    s.face = dir;

    /* ---- bobot gerak (untuk blending pose) ---- */
    const sp = s.spd / scale;
    s.mv = clamp(sp / Math.max(10, pr.v * .6), 0, 1);
    s.rw = pr.lari ? clamp((sp - pr.v) / (pr.lari - pr.v), 0, 1) : 0;
    const stride = lerp(pr.stride || 60, pr.strideR || pr.stride || 60, s.rw);
    s.ph = (s.ph + (s.spd * dt) / (stride * scale)) % 1;
    s.tired = Math.max(0, s.tired - dt * .12);

    /* ---- lintasan vertikal (terbang/berenang) + kemiringan badan mengikuti arah ---- */
    if (pr.naik) {
      const vy = (ty - y) * Math.min(1, dt * .8);
      y += vy + sin(s.t * (pr.gerak === 'terbang' ? 1.1 : .6)) * .25 * scale;
      s.pitch = lerp(s.pitch, clamp(vy / dt / (40 * scale), -1, 1) * .8, Math.min(1, dt * 3));
      if (Math.abs(ty - y) < 2 * scale && Math.random() < dt * .4) ty = rnd(-1, 1) * pr.naik * scale;
    }

    /* ---- perilaku santai acak (hanya saat diam / sesuai jenis) ---- */
    if ((nextIdle -= dt) <= 0 && !idleN && !trik && pr.idle && actT < 0) {
      const pool = pr.idle.filter(([, d]) => d > 0), pick = pool[Math.floor(Math.random() * pool.length)];
      if (pick && (s.mv < .1 || pr.gerak !== 'darat' || pick[0] === 'toleh' || pick[0] === 'kibas')) { idleN = pick[0]; idleD = pick[1]; idleT = 0; }
      nextIdle = rnd(2.5, 6);
    }
    for (const k in s.e) s.e[k] = 0;
    if (idleN) {
      idleT += dt; s.e[idleN] = env(idleT, idleD, .25) * (pr.gerak === 'darat' && idleN !== 'toleh' && idleN !== 'kibas' ? 1 - s.mv : 1);
      if (idleT >= idleD) idleN = null;
      if (pr.gerak === 'darat' && idleN && mode === 'pause') wait = Math.max(wait, idleD - idleT + .2);
    }
    for (const [n] of pr.idle || []) s.e[n] = s.e[n] || 0;

    /* ---- kedut telinga, perhatian kursor, bersuara, aksi klik ---- */
    if ((flickT -= dt) <= 0) flickT = rnd(2.5, 7);
    if ((flick2T -= dt) <= 0) flick2T = rnd(2.5, 7);
    s.flick = flickT < .25 ? sin(flickT / .25 * Math.PI) : 0;
    s.flick2 = flick2T < .25 ? sin(flick2T / .25 * Math.PI) : 0;
    s.attn += (s.attnT - s.attn) * Math.min(1, dt * 4);
    s.look += (s.lookT * s.attnT - s.look) * Math.min(1, dt * 3);
    s.talk += ((st.classList.contains('talk') ? 1 : 0) - s.talk) * Math.min(1, dt * 10);
    if (actT >= 0) { actT += dt; s.act = env(actT, 1.6, .15); if (actT > 1.6) { actT = -1; s.act = 0; } }

    /* ---- trik (gerakan spesial) ---- */
    s.jy = s.jr = s.sq = s.jox = s.joy = s.push = s.kuat = 0; s.spinX = s.rollY = s.legDamp = s.fcOp = 1;
    if (trik) {
      trik.t += dt; const p = trik.t / trik.D;
      if (p >= 1) { const o = trik.opt; trik = null; if (o.lalu === 'lari' && pr.lari) { forceRun = 1; mode = 'pause'; wait = .1; } }
      else trik.fn(R, s, p, trik.D);
    } else if ((nextTrik -= dt) <= 0 && actT < 0 && !idleN) { if (!pilihTrik()) nextTrik = 1; }
    if (s.push) { const d = s.push * dt; x = clamp(x - dir * d * scale, -R0, R0); s.room = Math.max(0, s.room - d); }
    // bayangan tetap di tanah & mengecil saat tubuh terangkat
    if (s.jy || s.jr || s.joy) { const k = clamp(1 + (s.jy + s.joy) / 220, .45, 1); R.add('gs', -s.jr, -s.jox, -(s.jy + s.joy), k, 1); }

    pr.pose(R, s);
    R.flush();
    let sx = Math.sign(faceV) * Math.max(.06, Math.abs(faceV)) * s.spinX;
    if (Math.abs(sx) < .06) sx = sx < 0 ? -.06 : .06;
    roam.style.transform = `translate(${x.toFixed(1)}px,${(y + s.jy * scale).toFixed(1)}px) scaleX(${sx.toFixed(3)})` +
      (s.jr || s.jox || s.joy || s.sq || s.rollY !== 1 ? ` translate(${(s.jox * scale).toFixed(1)}px,${(s.joy * scale).toFixed(1)}px) rotate(${s.jr.toFixed(2)}deg) scale(${(1 - s.sq * .5).toFixed(3)},${((1 + s.sq) * s.rollY).toFixed(3)})` : '');
  }
  function mulai() { if (raf || calm()) return; svg.classList.add('rig'); ukur(); prev = 0; raf = requestAnimationFrame(frame); }
  function henti() {
    cancelAnimationFrame(raf); raf = 0; R.reset(); svg.classList.remove('rig');
    roam.style.transform = ''; roam.style.transformOrigin = ''; trik = null; x = y = tx = ty = 0; faceV = dir = s.face = 1; s.spd = 0; mode = 'pause'; wait = 1;
  }
  document.addEventListener('calmchange', () => calm() ? henti() : mulai());
  addEventListener('resize', () => { if (raf) { ukur(); x = clamp(x, -R0, R0); tx = clamp(tx, -R0, R0); } });
  if ('IntersectionObserver' in window) new IntersectionObserver(es => { vis = es[0].isIntersecting; }).observe(st);
  // perhatian: hewan memperhatikan kursor yang mendekat (menoleh/telinga/ekor)
  fig.addEventListener('pointerenter', () => { s.attnT = 1; });
  fig.addEventListener('pointerleave', () => { s.attnT = 0; });
  st.addEventListener('pointermove', e => {
    const r = fig.getBoundingClientRect();
    s.lookT = clamp(-((e.clientY - (r.top + r.height * .35)) / (r.height * .6)), -1, 1);
    if (!s.attnT && pr.gerak !== 'diam') s.attnT = .35;
  });
  st.addEventListener('pointerleave', () => { s.attnT = 0; });
  mulai();
  return { get face() { return s.face; }, aksi() { actT = 0; if (mode === 'go' && pr.gerak === 'darat') { tx = x; } },
           trik: () => raf ? pilihTrik(true) : 0 };
}

/* ---------- parallax latar & mata mengikuti kursor ---------- */
function ikuti(st, fig, S) {
  let raf = 0, ev;
  const cl = v => Math.max(-1, Math.min(1, v)).toFixed(3);
  const set = (k, v) => st.style.setProperty(k, v);
  function upd() {
    raf = 0; if (calm() || !ev) return;
    const r = st.getBoundingClientRect(), f = ($('.ph, img', fig) || fig).getBoundingClientRect();
    set('--px', cl((ev.clientX - r.left) / r.width * 2 - 1));
    set('--py', cl((ev.clientY - r.top) / r.height * 2 - 1));
    set('--lx', cl((ev.clientX - (f.left + f.width / 2)) / (f.width / 2) * S.face));
    set('--ly', cl((ev.clientY - (f.top + f.height / 2)) / (f.height / 2)));
  }
  st.addEventListener('pointermove', e => { ev = e; if (!raf) raf = requestAnimationFrame(upd); });
  st.addEventListener('pointerleave', () => { cancelAnimationFrame(raf); raf = 0; ['--px', '--py', '--lx', '--ly'].forEach(k => set(k, 0)); });
}

/* ---------- halaman detail ---------- */
function initDetail() {
  const b = $('#snd'), st = $('#stage'), fig = $('#fig'), id = b.dataset.id; let busy = 0;
  function speak() {
    st.classList.add('talk'); let dur = 1.2;
    if (b.dataset.file) {                       // pakai rekaman asli bila ada
      const a = new Audio(b.dataset.file); a.play().catch(() => st.classList.remove('talk')); a.onended = () => st.classList.remove('talk');
      setTimeout(() => st.classList.remove('talk'), 6000);
    } else {                                    // kalau tidak, pakai suara sintesis
      const v = V[id] || V.kucing; dur = v[0]; v[1]();
      setTimeout(() => st.classList.remove('talk'), dur * 1000);
    }
    for (let i = 0; i < 3; i++) setTimeout(() => {
      const r = document.createElement('span'); r.className = 'ring'; st.appendChild(r); setTimeout(() => r.remove(), 1000);
    }, i * 250);
  }
  const S = $('svg.ani', fig) ? animasikan(st, fig, id) : { face: 1 };
  function act() {
    if (busy) return; busy = 1; st.classList.add('act');
    const fin = () => { busy = 0; st.classList.remove('act'); };
    const t = !calm() && S.trik ? S.trik() : 0;      // hewan beranimasi: lakukan trik spesial
    const r = t ? [t * 1000, (ACT(st.clientWidth)[id] || ACT(0).kucing)[2]] : play($('.idle', fig), id, st.clientWidth, fin);
    if (t) setTimeout(fin, r[0]);
    setTimeout(() => { speak(); burst(st, r[1], 10, 50, 40); }, r[0] * .25);
  }
  fig.onclick = act;
  fig.onkeydown = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); act(); } };
  b.onclick = speak;
  ikuti(st, fig, S);
}

/* ---------- beranda & kategori: klik kartu = animasi, lalu pindah halaman ---------- */
function initCards() {
  document.addEventListener('click', e => {
    const t = e.target.closest('.card[data-id], .item[data-id] .th'); if (!t) return;
    const box = t.closest('[data-id]'), a = box.matches('.card') ? box : $('a.btn', box);
    if (!a || box.dataset.busy) return;
    e.preventDefault(); box.dataset.busy = 1;
    const im = $('.im, .th', box); im.style.overflow = 'visible'; im.style.position = 'relative'; im.style.zIndex = 3; box.style.position = 'relative';
    const r = play(im.firstElementChild, box.dataset.id, box.clientWidth);
    burst(box, r[1], 8, 50, 30);
    setTimeout(() => location.href = a.href, Math.min(r[0] + 100, 1000));
  });
}

/* ---------- kuis: konfeti bintang saat jawaban benar ---------- */
function initQuiz() { if (window.QUIZ_OK) burst($('.panel'), '⭐', 14, 50, 70); }

/* ---------- elemen muncul saat di-scroll ---------- */
function initReveal() {
  if (!('IntersectionObserver' in window) || calm()) return;
  const io = new IntersectionObserver(es => es.filter(e => e.isIntersecting).forEach((e, k) => {
    e.target.style.setProperty('--d', k * 70 + 'ms'); e.target.classList.add('in'); io.unobserve(e.target);
  }), { threshold: .1 });
  $$('.card, .item, .hab, .info').forEach(el => { el.classList.add('rv'); io.observe(el); });
}

/* ---------- hemat daya: hentikan animasi karakter yang tidak terlihat ---------- */
function initPause() {
  if (!('IntersectionObserver' in window)) return;
  const io = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('off', !e.isIntersecting)), { rootMargin: '80px' });
  $$('.ph').forEach(el => io.observe(el));
}

/* ---------- tombol kurangi animasi (disimpan di perangkat) ---------- */
function initMotion() {
  const h = document.documentElement, b = document.createElement('button');
  b.type = 'button'; b.className = 'motion'; b.setAttribute('aria-label', 'Kurangi animasi');
  const upd = () => {
    const c = calm(); b.setAttribute('aria-pressed', c);
    b.innerHTML = c ? '🐢 <span>Animasi tenang</span>' : '🐇 <span>Animasi aktif</span>';
    b.title = c ? 'Nyalakan kembali animasi' : 'Kurangi animasi';
  };
  b.onclick = () => {
    h.classList.toggle('calm');
    try { localStorage.setItem('dh-calm', h.classList.contains('calm') ? '1' : '0'); } catch (e) {}
    upd(); document.dispatchEvent(new Event('calmchange'));
  };
  if (RM.addEventListener) RM.addEventListener('change', () => {          // setelan sistem berubah: ikuti, kecuali pengguna sudah memilih sendiri
    let pilih = null; try { pilih = localStorage.getItem('dh-calm'); } catch (e) {}
    if (pilih === null) { h.classList.toggle('calm', RM.matches); upd(); document.dispatchEvent(new Event('calmchange')); }
  });
  upd(); document.body.appendChild(b);
}

initMotion(); initReveal(); initPause();
({ detail: initDetail, home: initCards, kategori: initCards, kuis: initQuiz })[window.PAGE]?.();
