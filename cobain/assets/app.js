    /* Dunia Hewan – efek, suara hewan (sintesis Web Audio), dan animasi klik */
const $ = (s, r = document) => r.querySelector(s);

/* ---------- efek partikel emoji ---------- */
function burst(el, emoji, n = 10, x = 50, y = 40) {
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

/* ---------- aksi klik per hewan (Web Animations) ---------- */
const N = { transform: 'none' };
const ACT = w => ({
  anjing: [[N, { transform: 'scale(1.15,.85)', offset: .15 }, { transform: 'translateY(-100px) rotate(-8deg) scale(.95,1.1)', offset: .4 }, { transform: 'scale(1.2,.8)', offset: .55 }, { transform: 'translateY(-65px) rotate(8deg)', offset: .75 }, N], 1500, '🦴'],
  kucing: [[N, { transform: 'scale(1.15,.8)', offset: .2 }, { transform: 'scale(.85,1.3) translateY(-30px)', offset: .45 }, { transform: 'scale(1.2,.85)', offset: .7 }, N], 1300, '✨'],
  ayam: [[N, { transform: 'translateY(-55px) rotate(-12deg) scale(1.08)', offset: .25 }, { transform: 'translateY(-15px) rotate(10deg)', offset: .45 }, { transform: 'translateY(-50px) rotate(-10deg)', offset: .65 }, N], 1400, '🪶'],
  kuda: [[N, { transform: 'rotate(-26deg) translateY(-40px) scale(1.12)', offset: .3 }, { transform: 'rotate(-12deg) translateY(-75px) scale(1.15)', offset: .5 }, { transform: 'rotate(-26deg) translateY(-40px) scale(1.12)', offset: .7 }, N], 1500, '💨'],
  sapi: [[N, { transform: 'rotate(-9deg) scale(1.05)', offset: .2 }, { transform: 'rotate(9deg) scale(1.1)', offset: .45 }, { transform: 'rotate(-5deg)', offset: .7 }, N], 1500, '🌾'],
  elang: [[N, { transform: `translate(${w}px,-70px) rotate(8deg)`, offset: .45 }, { transform: `translate(${-w}px,-70px) rotate(-8deg)`, offset: .46 }, N], 1800, '🪶'],
  'burung-hantu': [[N, { transform: 'rotate(-16deg) scale(1.08)', offset: .25 }, { transform: 'rotate(16deg) scale(1.08)', offset: .6 }, N], 1500, '🌙'],
  merpati: [[N, { transform: `translate(${w}px,-60px) rotate(6deg)`, offset: .45 }, { transform: `translate(${-w}px,-60px) rotate(-6deg)`, offset: .46 }, N], 2000, '🕊️'],
  paus: [[N, { transform: 'translateY(-60px) scale(1.12) rotate(-5deg)', offset: .4 }, { transform: 'translateY(-35px) scale(1.08)', offset: .7 }, N], 1800, '💦'],
  'lumba-lumba': [[N, { transform: 'translate(-70px,-80px) rotate(-38deg)', offset: .3 }, { transform: 'translate(0,-150px)', offset: .5 }, { transform: 'translate(70px,-80px) rotate(38deg)', offset: .75 }, N], 1600, '💦'],
});
function play(el, id, w, done) {
  const [k, d, e] = ACT(w)[id] || ACT(w).kucing;
  const a = el.animate(k, { duration: d, easing: 'ease-in-out' }); if (done) a.onfinish = done;
  return [d, e];
}

/* ---------- halaman detail ---------- */
function initDetail() {
  const b = $('#snd'), st = $('#stage'), fig = $('#fig'), id = b.dataset.id; let busy = 0;
  function speak() {
    st.classList.add('talk'); let dur = 1.2;
    if (b.dataset.file) {                       // pakai rekaman asli bila ada
      const a = new Audio(b.dataset.file); a.play().catch(() => {}); a.onended = () => st.classList.remove('talk');
    } else {                                    // kalau tidak, pakai suara sintesis
      const v = V[id] || V.kucing; dur = v[0]; v[1]();
      setTimeout(() => st.classList.remove('talk'), dur * 1000);
    }
    for (let i = 0; i < 3; i++) setTimeout(() => {
      const r = document.createElement('span'); r.className = 'ring'; st.appendChild(r); setTimeout(() => r.remove(), 1000);
    }, i * 250);
  }
  function act() {
    if (busy) return; busy = 1;
    const r = play($('.idle', fig), id, st.clientWidth, () => busy = 0);
    setTimeout(() => { speak(); burst(st, r[1], 10, 50, 40); }, r[0] * .25);
  }
  fig.onclick = act;
  fig.onkeydown = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); act(); } };
  b.onclick = speak;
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

({ detail: initDetail, home: initCards, kategori: initCards, kuis: initQuiz })[window.PAGE]?.();