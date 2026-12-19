<?php
/* Dunia Hewan – PHP tanpa database. Jalankan: php -S localhost:8000 (di folder ini)
   Foto opsional : assets/img/<slug>.jpg|png|webp
   Suara opsional: assets/audio/<slug>.mp3 (jika ada, dipakai menggantikan suara sintesis) */
session_start();

const CSS = <<<'EOT_CSS'
:root{--p:#a21caf;--p2:#c026d3;--bg:#fdf2f8;--ln:#f5d0fe;--ink:#3b1745}
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,system-ui,sans-serif;background:var(--bg);color:var(--ink)}
a{color:inherit;text-decoration:none}h1{font-size:1.9rem;margin:.3em 0}h2{margin:1em 0 .5em}
.mut{color:#8a6a94;font-size:.9rem}.ctr{text-align:center}

/* layout */
header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px 32px;background:#fff;border-bottom:1px solid var(--ln);position:sticky;top:0;z-index:5}
.logo{display:flex;gap:10px;align-items:center;font-size:1.6rem;font-weight:700;color:var(--p)}
.logo small{display:block;font-size:.65rem;font-weight:400;color:#8a6a94}
nav a{padding:8px 16px;border-radius:20px;font-size:.9rem;font-weight:600;transition:.2s}
nav a:hover{background:#fae8ff}nav a.on{background:var(--p);color:#fff}
main{max-width:1060px;margin:0 auto;padding:20px 24px 40px}
footer{text-align:center;font-size:.8rem;color:#8a6a94;padding:24px;border-top:1px solid var(--ln);background:#fff}

/* komponen */
.btn{display:inline-block;border:0;cursor:pointer;font:inherit;font-weight:600;background:linear-gradient(90deg,var(--p),var(--p2));color:#fff;padding:11px 22px;border-radius:12px;transition:transform .15s}
.btn:hover{transform:scale(1.04)}.btn:active{transform:scale(.95)}
.btn.out{background:#fff;color:var(--p);border:2px solid var(--ln)}.btn.sm{padding:6px 14px;font-size:.8rem}
.btn.wide{display:block;width:100%;text-align:center;margin-top:12px}
.b{display:inline-block;font-size:.72rem;font-weight:600;padding:3px 10px;border-radius:20px;background:#fae8ff;color:var(--p)}
.b-darat{background:#dcfce7;color:#166534}.b-air{background:#dbeafe;color:#1e40af}.b-udara{background:#fef3c7;color:#92400e}
.panel{background:#fff;border:2px solid var(--ln);border-radius:20px;padding:18px;margin:12px 0;position:relative}
.chips{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:6px 0}
.chip{padding:6px 14px;border-radius:20px;background:#fff;border:2px solid var(--ln);font-size:.82rem;font-weight:600;transition:.2s}
.chip:hover{border-color:var(--p2)}.chip.on{background:var(--p);border-color:var(--p);color:#fff}
.search{display:flex;gap:10px;background:#fff;border:2px solid var(--ln);border-radius:16px;padding:8px;margin:10px 0}
.search input{flex:1;border:0;outline:0;font:inherit;padding:6px 10px;background:none}.search.sm{max-width:360px;margin-left:auto}
.row{display:flex;justify-content:space-between;align-items:center;gap:8px}

/* beranda & daftar */
.hero{display:grid;grid-template-columns:1.2fr 1fr;gap:24px;align-items:center;background:linear-gradient(135deg,#fae8ff,#fce7f3);border:2px solid var(--ln);border-radius:24px;padding:28px;margin:12px 0}
.hero p{color:#6b4a75}.duo{display:flex;gap:12px;background:#fff;padding:14px;border-radius:20px}
.th{width:90px;height:90px;border-radius:14px;overflow:hidden;background:#fdf4ff;flex:none}.th.lg{width:100%;height:130px}
.th img,.im img{width:100%;height:100%;object-fit:cover;display:block}
.ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3rem;background:linear-gradient(135deg,#fdf4ff,#fce7f3)}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.grid4{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:16px}
.hab{display:flex;align-items:center;gap:12px;background:#fff;border:2px solid var(--ln);border-radius:16px;padding:16px;transition:.2s}
.hab:hover{transform:translateY(-3px);border-color:var(--p2)}.hab span{font-size:1.8rem;display:inline-block}.hab small{margin-left:auto;color:#8a6a94}
.card{background:#fff;border:2px solid var(--ln);border-radius:18px;padding:12px;display:flex;flex-direction:column;gap:6px;transition:.25s;cursor:pointer}
.card:hover{transform:translateY(-5px) scale(1.02);box-shadow:0 8px 20px #a21caf22}
.card .im{height:150px;border-radius:12px;overflow:hidden}.card p{font-size:.8rem;color:#6b4a75;margin:0;flex:1}.card .btn{text-align:center}
.list{display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:12px}
.item{display:flex;gap:14px;align-items:center;background:#fff;border:2px solid var(--ln);border-radius:16px;padding:10px 14px}
.item .tx{flex:1}.item p{margin:2px 0 0;font-size:.8rem;color:#6b4a75}.item .th{cursor:pointer;transition:transform .3s}.item:hover .th{transform:scale(1.08) rotate(-3deg)}

/* detail */
.tabs{display:flex;gap:6px;flex-wrap:wrap;justify-content:center;margin:10px 0 18px}
.detail{display:grid;grid-template-columns:1.2fr 1fr;gap:20px}
.info{background:#fdf4ff;border-radius:12px;padding:10px 14px;margin:8px 0;font-size:.9rem}
.nav2{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:12px}.nav2 .btn{text-align:center}
.hint{text-align:center;color:#8a6a94;font-size:.9rem}

/* kuis */
.quiz{max-width:720px;margin:auto}.qrow{display:flex;gap:16px;align-items:center;margin:14px 0}.qrow .th.lg{width:150px}.qrow h3{margin:0}
.opts{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.opt{font:inherit;font-weight:600;padding:14px;border-radius:12px;border:2px solid var(--ln);background:#fff;cursor:pointer;transition:.2s}
.opt:hover:not(:disabled){border-color:var(--p2);background:#fdf4ff}
.opt.ok{background:#bbf7d0;border-color:#22c55e;animation:bounce .6s}.opt.bad{background:#fecaca;border-color:#ef4444;animation:shake .4s}
.fb{margin:14px 0;padding:12px;border-radius:12px;font-weight:600;animation:pop .5s both}.fb.ok{background:#dcfce7}.fb.bad{background:#fee2e2}
.score{font-size:3rem;font-weight:700;color:var(--p);animation:pop .5s both}

/* ===== PANGGUNG HEWAN ===== */
.stage{position:relative;height:420px;border-radius:24px;overflow:hidden;display:flex;align-items:flex-end;justify-content:center;border:3px solid #fff;box-shadow:0 6px 18px #a21caf22}
.stage.darat{background:linear-gradient(#bfe8fb 0 62%,#9ed36a 62%)}
.stage.air{background:linear-gradient(#bfe6f7,#1f78b4)}
.stage.udara{background:linear-gradient(#7cc4f2,#e8f6ff)}
/* dekorasi latar */
.scene{position:absolute;inset:0;pointer-events:none}
.scene:before,.scene:after{position:absolute;opacity:.9;animation:drift 26s linear infinite}
.stage.darat .scene:before{content:'☁️';font-size:3rem;top:8%}.stage.darat .scene:after{content:'🌳';font-size:4rem;bottom:36%;right:6%;animation:none}
.stage.udara .scene:before{content:'☁️';font-size:3.4rem;top:12%}.stage.udara .scene:after{content:'☁️';font-size:2.2rem;top:42%;animation-duration:38s;animation-delay:-14s}
.stage.air .scene{background:repeating-linear-gradient(100deg,#ffffff14 0 40px,transparent 40px 90px);animation:waves 6s linear infinite}
.stage.air .scene:before{content:'🫧';font-size:1.6rem;left:15%;bottom:0;animation:bubble 5s ease-in infinite}
.stage.air .scene:after{content:'🫧';font-size:1rem;left:70%;bottom:0;animation:bubble 7s ease-in infinite -3s}
.stage.air.a-lumba-lumba .scene{background:linear-gradient(#bfe6f7 0 40%,transparent 40%),repeating-linear-gradient(100deg,#ffffff14 0 40px,transparent 40px 90px)}
@keyframes drift{from{left:-90px}to{left:105%}}
@keyframes waves{to{background-position:90px 0}}
@keyframes bubble{from{transform:translateY(0);opacity:.9}to{transform:translateY(-380px) translateX(20px);opacity:0}}

.fig{position:relative;z-index:1;width:min(70%,380px);height:80%;cursor:pointer;outline:none;margin-bottom:4%;animation:enter .8s cubic-bezier(.34,1.5,.64,1) backwards}
.stage.air .fig,.stage.udara .fig{margin-bottom:10%}
@keyframes enter{from{opacity:0;transform:scale(.4) translateY(60px)}}
.roam,.idle,.hov{width:100%;height:100%;position:relative}.idle{transform-origin:50% 100%}
.hov{border-radius:24px;overflow:hidden;border:4px solid #fff;box-shadow:0 8px 20px #0003;transition:transform .3s}
.hov img{width:100%;height:100%;object-fit:cover;display:block}.hov .ph{font-size:9rem}
.fig:hover .hov,.fig:focus-visible .hov{transform:rotate(-3deg) scale(1.05)}
.fig.noimg .hov{border:0;box-shadow:none;background:none;overflow:visible;border-radius:0}
.fig.noimg .ph{background:none;font-size:clamp(7rem,30vw,11rem)}
.em{display:inline-block;transform-origin:50% 85%}.fig.noimg .em{filter:drop-shadow(0 10px 6px #0003)}
.shadow{display:none;position:absolute;left:50%;bottom:0;width:50%;height:7%;margin-left:-25%;background:#0004;border-radius:50%;filter:blur(5px)}
.stage.darat .fig.noimg .shadow{display:block}

/* gerak santai (idle) – pergantian per hewan lewat variabel */
.idle{animation:var(--idle,breathe) var(--idle-t,2.4s) ease-in-out infinite alternate}
.em{animation:var(--em,none) var(--em-t,3s) ease-in-out infinite}
.stage.a-anjing{--idle:pant;--idle-t:.5s;--em:rot;--em-t:.7s}
.stage.a-kucing{--idle:breathe;--idle-t:2s;--em:tail;--em-t:2.6s}
.stage.a-ayam{--idle:waddle;--idle-t:.5s;--em:peck;--em-t:2.6s}
.stage.a-kuda{--idle:breathe;--idle-t:2.2s;--em:nod;--em-t:3.4s}
.stage.a-sapi{--idle:breathe;--idle-t:3s;--em:chew;--em-t:1s}
.stage.a-elang{--idle:soar;--idle-t:3.5s;--em:flap;--em-t:.5s}
.stage.a-merpati{--idle:soar;--idle-t:4s;--em:flap;--em-t:.45s}
.stage.a-burung-hantu{--idle:breathe;--idle-t:2.6s;--em:owl;--em-t:6s}
.stage.a-lumba-lumba{--idle:dive;--idle-t:3.4s;--em:rot;--em-t:3.4s}
.stage.a-paus{--idle:swim;--idle-t:4.5s;--em:rot;--em-t:4.5s}
.stage.a-ayam .roam{animation:roam 12s linear infinite}.stage.a-elang .roam{animation:roam 10s linear infinite}
.stage.a-merpati .roam{animation:roam 13s linear infinite}.stage.a-lumba-lumba .roam{animation:roam 11s linear infinite}
.stage.a-paus .roam{animation:roam 24s linear infinite}
@keyframes breathe{to{transform:scale(1.03,1.06)}}
@keyframes pant{0%{transform:translateY(0) scale(1.02,.98)}100%{transform:translateY(-6px) scale(.98,1.03)}}
@keyframes waddle{from{transform:rotate(-5deg)}to{transform:rotate(5deg) translateY(-8px)}}
@keyframes soar{from{transform:translateY(10px) rotate(-4deg)}to{transform:translateY(-30px) rotate(4deg)}}
@keyframes swim{from{transform:translate(-10px,6px) rotate(-2deg)}to{transform:translate(10px,-10px) rotate(2deg)}}
@keyframes dive{from{transform:translateY(40px) rotate(22deg)}to{transform:translateY(-55px) rotate(-22deg)}}
@keyframes rot{0%,100%{transform:rotate(-6deg)}50%{transform:rotate(6deg)}}
@keyframes tail{0%,100%{transform:rotate(-3deg)}40%{transform:rotate(4deg) scale(1.03)}60%{transform:rotate(-6deg)}}
@keyframes peck{0%,55%,100%{transform:rotate(0)}62%,78%{transform:rotate(18deg) translateY(8px)}70%,86%{transform:rotate(0)}}
@keyframes nod{0%,100%{transform:rotate(0)}20%{transform:rotate(-12deg) translateY(-8px)}45%{transform:rotate(6deg) translateY(4px)}70%{transform:rotate(-8deg)}}
@keyframes chew{0%,100%{transform:scale(1) rotate(-3deg)}50%{transform:scale(1.04,.96) rotate(3deg)}}
@keyframes flap{from{transform:scale(1)}to{transform:scale(.86,1.1) skewX(-6deg)}}
@keyframes owl{0%,30%,100%{transform:rotate(0)}40%,55%{transform:rotate(-16deg)}65%,80%{transform:rotate(16deg)}}
@keyframes roam{0%{transform:translateX(32%) scaleX(1)}49%{transform:translateX(-32%) scaleX(1)}50%{transform:translateX(-32%) scaleX(-1)}99%{transform:translateX(32%) scaleX(-1)}100%{transform:translateX(32%) scaleX(1)}}

/* saat bersuara */
.talk .hov{animation:talk .22s ease-in-out infinite}
@keyframes talk{50%{transform:scale(1.06,.95)}}
.ring{position:absolute;left:72%;top:32%;width:46px;height:46px;margin:-23px;border:4px solid #c026d3;border-radius:50%;animation:ring 1s ease-out forwards;z-index:2}
@keyframes ring{to{transform:scale(3.2);opacity:0}}
.fx{position:absolute;font-size:1.6rem;pointer-events:none;z-index:3}

/* animasi umum */
main>*{animation:rise .5s cubic-bezier(.4,0,.2,1) both}
.card,.item{animation:rise .5s cubic-bezier(.4,0,.2,1) both;animation-delay:calc(var(--i,0)*60ms)}
@keyframes rise{from{opacity:0;transform:translateY(14px)}}
.card .im>*{transition:transform .4s}.card:hover .im>*{transform:scale(1.1) rotate(-2deg)}
.duo .th>*{animation:float 3s ease-in-out infinite alternate}.duo .th:nth-child(2)>*{animation-delay:-1.5s}
.qrow .th.lg{animation:float 3s ease-in-out infinite alternate}
@keyframes float{to{transform:translateY(-8px) rotate(2deg)}}
.hero .b,.hint{animation:pulse 2s ease-in-out infinite}@keyframes pulse{50%{transform:scale(1.06)}}
.hab:hover span,.logo:hover{animation:wob .6s}@keyframes wob{25%{transform:rotate(-12deg) scale(1.2)}75%{transform:rotate(12deg) scale(1.2)}}
@keyframes bounce{30%{transform:scale(1.08)}60%{transform:scale(.97)}}
@keyframes shake{25%{transform:translateX(-8px)}75%{transform:translateX(8px)}}
@keyframes pop{from{opacity:0;transform:scale(.6)}}
@media(max-width:760px){.hero,.detail,.grid3,.list,.opts{grid-template-columns:1fr}header{padding:10px 14px}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}

/* ===== KARAKTER SVG ===== */
.ph svg{width:100%;height:100%;display:block;overflow:visible}
.th .ph svg,.im .ph svg{padding:4px}
.stage .ph svg{animation:var(--em,none) var(--em-t,3s) ease-in-out infinite;transform-origin:50% 90%;filter:drop-shadow(0 10px 6px #0003)}
.eye{animation:blink 4s infinite}
@keyframes blink{0%,93%,100%{transform:scaleY(1)}96%{transform:scaleY(.08)}}
.wag{animation:wag .45s ease-in-out infinite alternate}
@keyframes wag{from{transform:rotate(-16deg)}to{transform:rotate(16deg)}}
.stage.a-kucing .wag,.stage.a-sapi .wag,.stage.a-kuda .wag{animation-duration:1.4s}
.stage.a-paus .wag,.stage.a-lumba-lumba .wag{animation-duration:1.1s}
.ear{animation:earL 2.6s ease-in-out infinite}.ear2{animation:earR 2.6s ease-in-out infinite .4s}
@keyframes earL{0%,85%,100%{transform:rotate(0)}92%{transform:rotate(-14deg)}}
@keyframes earR{0%,85%,100%{transform:rotate(0)}92%{transform:rotate(14deg)}}
.wingL,.wingR{animation:none}
.stage.a-ayam .wingL,.stage.a-ayam .wingR,.stage.a-elang .wingL,.stage.a-elang .wingR,.stage.a-merpati .wingL,.stage.a-merpati .wingR,.stage.a-burung-hantu .wingL,.stage.a-burung-hantu .wingR{animation-duration:.35s;animation-iteration-count:infinite;animation-direction:alternate;animation-timing-function:ease-in-out}
.stage .wingL{animation-name:flapL}.stage .wingR{animation-name:flapR}
.stage.a-ayam .wingL,.stage.a-ayam .wingR,.stage.a-burung-hantu .wingL,.stage.a-burung-hantu .wingR{animation-duration:1.2s}
@keyframes flapL{from{transform:rotate(0)}to{transform:rotate(-32deg)}}
@keyframes flapR{from{transform:rotate(0)}to{transform:rotate(32deg)}}
.spout{animation:spout 2s ease-out infinite}.spout.s2{animation-delay:.4s}.spout.s3{animation-delay:.8s}
@keyframes spout{from{transform:translateY(14px) scale(.6);opacity:0}30%{opacity:1}to{transform:translateY(-34px) scale(1.2);opacity:0}}
.talk .mouth{animation:chomp .2s ease-in-out infinite alternate}
@keyframes chomp{from{transform:scaleY(.5)}to{transform:scaleY(1.7)}}
.talk .eye{animation:none}
.talk svg{animation-duration:.25s}
EOT_CSS;

const JS = <<<'EOT_JS'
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
EOT_JS;


$A = [
 'anjing'=>['Anjing','Darat',['Mamalia','Omnivora'],'🐶','Rumah, halaman, dan lingkungan sekitar manusia.','Daging, tulang, dan makanan khusus anjing','Menggonggong, menggoyangkan ekor, dan penciumannya sangat tajam','Sahabat setia manusia yang pandai menjaga rumah.'],
 'kucing'=>['Kucing','Darat',['Mamalia','Karnivora'],'🐱','Rumah dan lingkungan sekitar manusia.','Daging dan ikan','Kumis panjang, mengeong, dan tubuh yang lentur','Hewan peliharaan yang lincah dan suka bermain.'],
 'ayam'=>['Ayam','Darat',['Unggas','Omnivora'],'🐔','Kandang, halaman, dan peternakan.','Biji-bijian, cacing, dan serangga kecil','Memiliki jengger di kepala dan berkokok di pagi hari','Unggas yang bertelur dan sering mematuk makanan di tanah.'],
 'kuda'=>['Kuda','Darat',['Mamalia','Herbivora'],'🐴','Padang rumput dan peternakan.','Rumput dan jerami','Surai panjang di leher dan berlari sangat kencang','Hewan kuat yang bisa berlari cepat dan sering ditunggangi.'],
 'sapi'=>['Sapi','Darat',['Mamalia','Herbivora'],'🐮','Peternakan dan padang rumput.','Rumput dan jerami','Menghasilkan susu dan bersuara melenguh','Hewan ternak yang menghasilkan susu untuk kita minum.'],
 'elang'=>['Elang','Udara',['Unggas','Karnivora'],'🦅','Hutan, pegunungan, dan dekat perairan.','Tikus, ikan, dan burung kecil','Paruh tajam, mata tajam, dan sayap lebar','Pemburu di udara dengan penglihatan sangat tajam.'],
 'burung-hantu'=>['Burung Hantu','Udara',['Unggas','Karnivora'],'🦉','Hutan dan pepohonan, aktif di malam hari.','Tikus dan serangga','Mata besar dan kepala yang bisa berputar jauh','Pemburu malam dengan penglihatan dan pendengaran tajam.'],
 'merpati'=>['Merpati','Udara',['Unggas','Herbivora'],'🕊️','Kota, taman, dan kandang burung.','Biji-bijian dan jagung','Bulu putih atau abu-abu, lambang perdamaian, dan pandai pulang ke kandang','Burung jinak yang terkenal sebagai lambang perdamaian.'],
 'paus'=>['Paus','Air',['Mamalia','Karnivora'],'🐋','Samudra luas di seluruh dunia.','Krill, ikan kecil, dan cumi-cumi','Tubuh raksasa dan menyemprotkan air dari lubang di kepala','Hewan laut raksasa, ada yang terbesar yang pernah hidup di Bumi.'],
 'lumba-lumba'=>['Lumba-lumba','Air',['Mamalia','Karnivora'],'🐬','Laut dan perairan hangat.','Ikan dan cumi-cumi','Moncong runcing, bersiul, dan pandai melompat di atas air','Hewan cerdas yang berkomunikasi dengan suara siulan.'],
];
/* indeks: 0 nama, 1 habitat, 2 jenis, 3 emoji, 4 habitat-teks, 5 makanan, 6 ciri, 7 deskripsi */
$HAB = ['Darat'=>'🌿','Air'=>'🌊','Udara'=>'☁️'];

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p, $q=[]){ return '?'.http_build_query(['p'=>$p]+$q); }
function asset($dir, $id, $exts){
  foreach ($exts as $e) if (is_file(__DIR__."/assets/$dir/$id.$e")) return "assets/$dir/$id.$e";
  return '';
}
/* ---------- KARAKTER SVG (dipakai bila tidak ada foto) ---------- */
function mata($x1,$x2,$y,$r=5){
  $m=''; foreach([$x1,$x2] as $x) $m.="<circle cx='$x' cy='$y' r='$r' fill='#222'/><circle cx='".($x+$r*.35)."' cy='".($y-$r*.35)."' r='".($r*.35)."' fill='#fff'/>";
  return "<g class='eye' style='transform-origin:0 {$y}px'>$m</g>";
}
function mulut($x,$y,$rx,$ry,$c='#ef5b7b'){ return "<ellipse class='mouth' style='transform-origin:{$x}px {$y}px' cx='$x' cy='$y' rx='$rx' ry='$ry' fill='$c'/>"; }
function svg($id){
  $S=[
  'anjing'=>"<path class='wag' style='transform-origin:150px 135px' d='M148 135 Q178 105 172 78' stroke='#8b5a2b' stroke-width='11' fill='none' stroke-linecap='round'/><rect x='68' y='150' width='17' height='32' rx='8' fill='#8b5a2b'/><rect x='115' y='150' width='17' height='32' rx='8' fill='#8b5a2b'/><ellipse cx='100' cy='135' rx='54' ry='33' fill='#c68642'/><ellipse class='ear' style='transform-origin:70px 62px' cx='66' cy='84' rx='13' ry='26' fill='#6b3f1d'/><ellipse class='ear2' style='transform-origin:130px 62px' cx='134' cy='84' rx='13' ry='26' fill='#6b3f1d'/><circle cx='100' cy='86' r='38' fill='#c68642'/><ellipse cx='100' cy='100' rx='22' ry='16' fill='#f3d9b1'/>".mata(85,115,78)."<ellipse cx='100' cy='92' rx='8' ry='5.5' fill='#222'/>".mulut(100,110,7,8),
  'kucing'=>"<path class='wag' style='transform-origin:140px 150px' d='M140 150 Q190 140 180 90' stroke='#f4a340' stroke-width='13' fill='none' stroke-linecap='round'/><ellipse cx='100' cy='142' rx='46' ry='34' fill='#f4a340'/><rect x='74' y='158' width='15' height='26' rx='7' fill='#e8912a'/><rect x='111' y='158' width='15' height='26' rx='7' fill='#e8912a'/><polygon class='ear' style='transform-origin:80px 60px' points='66,66 72,32 98,54' fill='#f4a340'/><polygon class='ear2' style='transform-origin:120px 60px' points='134,66 128,32 102,54' fill='#f4a340'/><polygon points='73,56 75,42 88,52' fill='#f9b7c3'/><polygon points='127,56 125,42 112,52' fill='#f9b7c3'/><circle cx='100' cy='90' r='38' fill='#f4a340'/><path d='M92 55 v12 M100 53 v13 M108 55 v12' stroke='#d9791a' stroke-width='4' stroke-linecap='round'/>".mata(85,115,86,5.5)."<polygon points='95,98 105,98 100,105' fill='#f08aa0'/><g stroke='#fff' stroke-width='2' stroke-linecap='round'><path d='M78 102 L52 98 M78 107 L54 112 M122 102 L148 98 M122 107 L146 112'/></g>".mulut(100,112,5,4),
  'ayam'=>"<g stroke='#f5a623' stroke-width='5' stroke-linecap='round'><path d='M85 168 v16 M115 168 v16'/></g><ellipse class='wingL' style='transform-origin:62px 120px' cx='55' cy='132' rx='16' ry='32' fill='#f0f0f0' stroke='#ddd'/><ellipse class='wingR' style='transform-origin:138px 120px' cx='145' cy='132' rx='16' ry='32' fill='#f0f0f0' stroke='#ddd'/><ellipse cx='100' cy='135' rx='46' ry='42' fill='#fff' stroke='#ddd' stroke-width='2'/><circle cx='100' cy='80' r='30' fill='#fff' stroke='#ddd' stroke-width='2'/><g fill='#e53935'><circle cx='90' cy='50' r='9'/><circle cx='101' cy='46' r='10'/><circle cx='112' cy='50' r='9'/></g>".mata(88,112,76,4.5)."<ellipse cx='100' cy='108' rx='6' ry='9' fill='#e53935'/><polygon class='mouth' style='transform-origin:100px 90px' points='90,88 110,88 100,104' fill='#ffa000'/>",
  'kuda'=>"<rect x='70' y='158' width='15' height='28' rx='7' fill='#7a4a1f'/><rect x='115' y='158' width='15' height='28' rx='7' fill='#7a4a1f'/><path class='wag' style='transform-origin:150px 140px' d='M148 140 Q182 150 172 100' stroke='#3b2412' stroke-width='12' fill='none' stroke-linecap='round'/><ellipse cx='100' cy='140' rx='52' ry='32' fill='#a0612b'/><path class='ear' style='transform-origin:78px 52px' d='M74 54 L78 24 L92 50 Z' fill='#a0612b'/><path class='ear2' style='transform-origin:122px 52px' d='M126 54 L122 24 L108 50 Z' fill='#a0612b'/><path d='M76 50 Q70 90 80 120 L86 60 Z M124 50 Q130 90 120 120 L114 60 Z M88 40 Q100 30 112 40 L110 56 L90 56 Z' fill='#3b2412'/><ellipse cx='100' cy='88' rx='27' ry='40' fill='#a0612b'/><ellipse cx='100' cy='116' rx='21' ry='15' fill='#d6a06b'/><circle cx='92' cy='116' r='2.5' fill='#5a3412'/><circle cx='108' cy='116' r='2.5' fill='#5a3412'/>".mata(88,112,82,4.5).mulut(100,128,6,4,'#8a3b3b'),
  'sapi'=>"<rect x='68' y='156' width='17' height='30' rx='8' fill='#eee'/><rect x='115' y='156' width='17' height='30' rx='8' fill='#eee'/><path class='wag' style='transform-origin:152px 140px' d='M150 140 Q182 130 176 170' stroke='#333' stroke-width='6' fill='none' stroke-linecap='round'/><ellipse cx='100' cy='142' rx='54' ry='34' fill='#fff' stroke='#ddd' stroke-width='2'/><ellipse cx='125' cy='138' rx='16' ry='12' fill='#333'/><ellipse cx='72' cy='150' rx='12' ry='9' fill='#333'/><path d='M70 54 Q60 38 66 34 M130 54 Q140 38 134 34' stroke='#e9d9a6' stroke-width='9' fill='none' stroke-linecap='round'/><ellipse class='ear' style='transform-origin:68px 76px' cx='56' cy='78' rx='16' ry='9' fill='#333'/><ellipse class='ear2' style='transform-origin:132px 76px' cx='144' cy='78' rx='16' ry='9' fill='#333'/><circle cx='100' cy='86' r='36' fill='#fff' stroke='#ddd' stroke-width='2'/><ellipse cx='118' cy='70' rx='14' ry='10' fill='#333'/>".mata(84,116,82)."<ellipse cx='100' cy='108' rx='25' ry='17' fill='#f7b6c2'/><circle cx='91' cy='108' r='3' fill='#b0566a'/><circle cx='109' cy='108' r='3' fill='#b0566a'/>".mulut(100,121,7,3,'#b0566a'),
  'elang'=>"<g class='wingL' style='transform-origin:72px 100px'><ellipse cx='38' cy='110' rx='42' ry='16' transform='rotate(-20 38 110)' fill='#6b4423'/></g><g class='wingR' style='transform-origin:128px 100px'><ellipse cx='162' cy='110' rx='42' ry='16' transform='rotate(20 162 110)' fill='#6b4423'/></g><path d='M82 168 L100 192 L118 168 Z' fill='#4a2f16'/><ellipse cx='100' cy='125' rx='34' ry='46' fill='#7a5230'/><ellipse cx='100' cy='140' rx='22' ry='30' fill='#c9a46a'/><circle cx='100' cy='76' r='28' fill='#fff'/>".mata(88,112,72,4.5)."<path d='M80 62 L96 68 M120 62 L104 68' stroke='#222' stroke-width='3' stroke-linecap='round'/><polygon class='mouth' style='transform-origin:100px 82px' points='88,80 112,80 100,104' fill='#f5b301'/>",
  'burung-hantu'=>"<g fill='#f5a623'><circle cx='85' cy='182' r='6'/><circle cx='115' cy='182' r='6'/></g><ellipse class='wingL' style='transform-origin:58px 110px' cx='54' cy='130' rx='15' ry='38' fill='#6b4a2b'/><ellipse class='wingR' style='transform-origin:142px 110px' cx='146' cy='130' rx='15' ry='38' fill='#6b4a2b'/><ellipse cx='100' cy='120' rx='46' ry='60' fill='#8a6238'/><ellipse cx='100' cy='140' rx='30' ry='38' fill='#e6cfa2'/><polygon points='64,70 62,40 86,60' fill='#8a6238'/><polygon points='136,70 138,40 114,60' fill='#8a6238'/><circle cx='80' cy='84' r='20' fill='#fff7e0'/><circle cx='120' cy='84' r='20' fill='#fff7e0'/>".mata(80,120,84,10)."<polygon class='mouth' style='transform-origin:100px 100px' points='94,94 106,94 100,110' fill='#f5a623'/>",
  'merpati'=>"<g stroke='#e08a9a' stroke-width='4' stroke-linecap='round'><path d='M88 160 v22 M112 160 v22'/></g><path d='M70 150 L100 196 L130 150 Z' fill='#7d8793'/><ellipse class='wingL' style='transform-origin:64px 118px' cx='54' cy='130' rx='16' ry='36' fill='#b4bcc6'/><ellipse class='wingR' style='transform-origin:136px 118px' cx='146' cy='130' rx='16' ry='36' fill='#b4bcc6'/><ellipse cx='100' cy='128' rx='44' ry='42' fill='#c3cad2'/><ellipse cx='100' cy='108' rx='28' ry='12' fill='#9b7fd1' opacity='.6'/><circle cx='100' cy='78' r='25' fill='#aab3bd'/>".mata(90,110,74,4)."<polygon class='mouth' style='transform-origin:100px 84px' points='94,84 106,84 100,96' fill='#f4a8b5'/>",
  'paus'=>"<g fill='#bfe6ff'><circle class='spout' cx='92' cy='60' r='5'/><circle class='spout s2' cx='100' cy='50' r='6'/><circle class='spout s3' cx='108' cy='60' r='5'/></g><path class='wag' style='transform-origin:166px 120px' d='M160 120 Q190 100 195 70 Q175 92 150 110 Q178 130 197 160 Q188 135 160 125 Z' fill='#2b6cb0'/><ellipse cx='95' cy='128' rx='78' ry='46' fill='#3b82c4'/><path d='M30 138 Q95 192 160 140 Q150 172 95 174 Q45 172 30 138 Z' fill='#e6f2fb'/>".mata(48,48,116,6)."<path d='M24 140 Q50 152 78 140' stroke='#1d4e89' stroke-width='3' fill='none' stroke-linecap='round'/>".mulut(48,146,6,4,'#1d4e89'),
  'lumba-lumba'=>"<path class='wag' style='transform-origin:160px 120px' d='M160 122 Q180 104 192 100 Q184 118 190 140 Q174 130 160 126 Z' fill='#5d8fb8'/><path d='M96 74 Q112 52 120 80 Z' fill='#5d8fb8'/><ellipse cx='98' cy='122' rx='68' ry='34' transform='rotate(-8 98 122)' fill='#7fa8c9'/><path d='M40 130 Q96 168 152 132 Q130 156 96 158 Q60 158 40 130 Z' fill='#e9f3fa'/><ellipse cx='32' cy='130' rx='22' ry='9' fill='#7fa8c9'/>".mata(62,62,112,5)."<path d='M22 134 Q44 142 62 132' stroke='#35566f' stroke-width='3' fill='none' stroke-linecap='round'/><path d='M104 140 Q96 160 112 164' stroke='#5d8fb8' stroke-width='9' fill='none' stroke-linecap='round'/>",
  ];
  return isset($S[$id]) ? "<svg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'>".$S[$id]."</svg>" : '';
}

function foto($id){
  global $A; $f = asset('img', $id, ['jpg','jpeg','png','webp']);
  return $f ? "<img src='$f' alt='".h($A[$id][0])."'>" : "<div class='ph'>".(svg($id) ?: "<span class='em'>{$A[$id][3]}</span>")."</div>";
}
function lencana($hb){ return "<span class='b b-".strtolower($hb)."'>".h($hb)."</span>"; }

/* ---------- LOGIKA KUIS (sesi + redirect setelah POST) ---------- */
$p = $_GET['p'] ?? 'home';
if ($p === 'kuis') {
  $aksi = $_GET['aksi'] ?? '';
  $valid = isset($_SESSION['q']);
  if ($valid) foreach ($_SESSION['q']['s'] as $x)
    if (!isset($A[$x['id']]) || array_diff($x['o'], array_keys($A))) { $valid = false; break; }

  if ($aksi === 'mulai' || !$valid) {
    $ids = array_keys($A); shuffle($ids); $soal = [];
    foreach (array_slice($ids, 0, 5) as $id) {
      $o = array_diff(array_keys($A), [$id]); shuffle($o);
      $o = array_slice($o, 0, 3); $o[] = $id; shuffle($o);
      $soal[] = ['id'=>$id, 'o'=>$o];
    }
    $_SESSION['q'] = ['s'=>$soal, 'i'=>0, 'skor'=>0, 'a'=>null];
    if ($aksi === 'mulai') { header('Location: '.url('kuis')); exit; }
  }
  $Q = &$_SESSION['q'];
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && $Q['a'] === null && isset($Q['s'][$Q['i']])) {
    $pil = (int)($_POST['pilih'] ?? -1); $s = $Q['s'][$Q['i']];
    if (isset($s['o'][$pil])) { $Q['a'] = $pil; if ($s['o'][$pil] === $s['id']) $Q['skor']++; }
    header('Location: '.url('kuis')); exit;
  }
  if ($aksi === 'lanjut' && $Q['a'] !== null) { $Q['i']++; $Q['a'] = null; header('Location: '.url('kuis')); exit; }
  unset($Q);
}

/* ---------- TEMPLATE ---------- */
function buka($judul, $aktif){
  $nav = ['home'=>'Beranda','kategori'=>'Kategori Hewan','kuis'=>'Kuis Evaluasi','tentang'=>'Tentang'];
  echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>
<title>".h($judul)." — Dunia Hewan</title>
<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap' rel='stylesheet'>
<style>".CSS."</style></head><body>
<header><a class='logo' href='".url('home')."'>🐾 <span>Dunia Hewan<small>Belajar sambil bermain</small></span></a><nav>";
  foreach ($nav as $k=>$v) echo "<a class='".($k===$aktif?'on':'')."' href='".url($k)."'>$v</a>";
  echo "</nav></header><main>";
}
function tutup(){
  global $p;
  echo "</main><footer>© 2026 Website Edukasi Mengenal Dunia Hewan • Teknologi Multimedia, UAD<div><a href='".url('tentang')."'>Credits</a></div></footer>
<script>window.PAGE='".h($p)."';</script><script>".JS."</script></body></html>";
}
function kartu($id, $i){
  global $A; $a = $A[$id];
  return "<a class='card' data-id='".h($id)."' style='--i:$i' href='".url('detail',['id'=>$id])."'><div class='im'>".foto($id)."</div>
  <div class='row'><b>".h($a[0])."</b>".lencana($a[1])."</div><p>".h($a[7])."</p><span class='btn sm'>Lihat Detail</span></a>";
}

/* ---------- HALAMAN ---------- */
if ($p === 'kategori') {
  $hb = $_GET['habitat'] ?? ''; $tg = $_GET['tag'] ?? ''; $q = trim($_GET['q'] ?? '');
  $list = array_filter($A, fn($a)=>($hb===''||$a[1]===$hb) && ($tg===''||in_array($tg,$a[2])) && ($q===''||stripos($a[0],$q)!==false));
  buka('Kategori Hewan','kategori');
  echo "<h1>Kategori Hewan</h1><p class='mut'>Pilih habitat atau jenis hewan untuk mulai belajar.</p>
  <form class='search sm' method='get'><input type='hidden' name='p' value='kategori'><input name='q' value='".h($q)."' placeholder='Cari nama hewan…'><button class='btn sm'>Cari</button></form>
  <div class='panel'><div class='chips'><a class='chip ".($hb===''?'on':'')."' href='".url('kategori',['tag'=>$tg])."'>Semua Hewan</a>";
  foreach ($HAB as $k=>$e) echo "<a class='chip ".($hb===$k?'on':'')."' href='".url('kategori',['habitat'=>$k,'tag'=>$tg])."'>$e Hewan $k</a>";
  echo "</div><div class='chips'><small>Jenis:</small>";
  foreach (['Mamalia','Unggas','Karnivora','Herbivora','Omnivora'] as $t)
    echo "<a class='chip ".($tg===$t?'on':'')."' href='".url('kategori',['habitat'=>$hb,'tag'=>$tg===$t?'':$t])."'>$t</a>";
  echo "</div></div><p class='mut'>Menampilkan ".count($list)." hewan".($hb?" • Habitat $hb":'').($tg?" • $tg":'')."</p>";
  if (!$list) echo "<div class='panel'>Hewan tidak ditemukan 😢 Coba kata kunci lain atau <a href='".url('kategori')."'>lihat semua hewan</a>.</div>";
  echo "<div class='list'>"; $j = 0;
  foreach ($list as $id=>$a)
    echo "<div class='item' data-id='".h($id)."' style='--i:".($j++)."'><div class='th'>".foto($id)."</div><div class='tx'><b>".h($a[0])."</b> ".lencana($a[1])."<p>".h($a[7])."</p></div><a class='btn sm' href='".url('detail',['id'=>$id])."'>Detail</a></div>";
  echo "</div>"; tutup();
}
elseif ($p === 'detail') {
  $id = $_GET['id'] ?? '';
  if (!isset($A[$id])) { header('Location: '.url('kategori')); exit; }
  $a = $A[$id]; $k = array_keys($A); $i = array_search($id, $k);
  $prev = $k[($i+count($k)-1)%count($k)]; $next = $k[($i+1)%count($k)];
  $file = asset('audio', $id, ['mp3','ogg','wav']);
  $noimg = strpos(foto($id), '<img') === false ? ' noimg' : '';
  buka($a[0],'kategori');
  echo "<a class='mut' href='".url('kategori')."'>‹ Kembali</a><h1 class='ctr'>Detail Hewan</h1><div class='tabs'>";
  foreach ($A as $tid=>$t) echo "<a class='chip ".($tid===$id?'on':'')."' href='".url('detail',['id'=>$tid])."'>".h($t[0])."</a>";
  echo "</div><div class='detail'><div>
  <div class='stage ".strtolower($a[1])." a-".h($id)."' id='stage'><div class='scene'></div>
    <div class='fig$noimg' id='fig' tabindex='0' role='button' aria-label='Klik ".h($a[0])." untuk melihat aksinya'>
      <div class='roam'><div class='shadow'></div><div class='idle'><div class='hov'>".foto($id)."</div></div></div></div></div>
  <p class='hint'>👆 Pencet hewannya, lihat dia bergerak dan bersuara!</p>
  <button class='btn wide' id='snd' data-id='".h($id)."' data-file='".h($file)."'>🔊 Dengarkan Suara ".h($a[0])."</button></div>
  <div class='panel'><h2>".h($a[0])."</h2><div>".implode(' ', array_map(fn($t)=>"<span class='b'>".h($t)."</span>", $a[2]))."</div><p>".h($a[7])."</p>
  <div class='info'><b>📍 Habitat</b><br>".h($a[4])."</div><div class='info'><b>🍽️ Makanan</b><br>".h($a[5])."</div><div class='info'><b>👀 Ciri-ciri</b><br>".h($a[6])."</div>
  <div class='nav2'><a class='btn out' href='".url('detail',['id'=>$prev])."'>‹ Sebelumnya</a><a class='btn' href='".url('detail',['id'=>$next])."'>Selanjutnya ›</a></div>
  <a class='btn out wide' href='".url('kuis',['aksi'=>'mulai'])."'>🎯 Lihat Kuis Evaluasi</a></div></div>";
  tutup();
}
elseif ($p === 'kuis') {
  buka('Kuis Evaluasi','kuis'); $Q = $_SESSION['q']; $n = count($Q['s']);
  echo "<div class='quiz'>";
  if ($Q['i'] >= $n) {
    $sk = $Q['skor'];
    echo "<h1>Hasil Kuis</h1><div class='panel ctr'><div class='score'>$sk / $n</div><div style='font-size:2rem'>".($sk?str_repeat('⭐',$sk):'🌱')."</div>
    <p>".($sk>=4?'Luar biasa!':($sk>=2?'Bagus, terus belajar!':'Ayo coba lagi, kamu pasti bisa!'))."</p>
    <a class='btn' href='".url('kuis',['aksi'=>'mulai'])."'>🔁 Ulangi Kuis</a> <a class='btn out' href='".url('home')."'>Beranda</a> <a class='btn out' href='".url('kategori')."'>Jelajahi Hewan</a></div>";
  } else {
    $s = $Q['s'][$Q['i']]; $a = $A[$s['id']]; $jw = $Q['a'];
    echo "<h1>Kuis Tebak Hewan</h1><p class='mut'>Pilih jawaban yang paling tepat.</p><div class='panel'>
    <div class='row'><span class='b'>Pertanyaan ".($Q['i']+1)." dari $n</span><span class='b b-udara'>Skor $Q[skor]</span></div>
    <div class='qrow'><div class='th lg'>".foto($s['id'])."</div><h3>Hewan manakah yang memiliki ciri: ".h($a[6])."?</h3></div><form method='post' class='opts'>";
    foreach ($s['o'] as $i=>$oid) {
      $c = ''; if ($jw !== null) { if ($oid === $s['id']) $c = 'ok'; elseif ($i === $jw) $c = 'bad'; }
      echo "<button name='pilih' value='$i' class='opt $c' ".($jw!==null?'disabled':'').">".h($A[$oid][0])."</button>";
    }
    echo "</form>";
    if ($jw !== null) {
      $ok = $s['o'][$jw] === $s['id'];
      echo "<div class='fb ".($ok?'ok':'bad')."'>".($ok?'⭐ Benar! Hebat sekali!':'🤔 Kurang tepat. Jawaban benar: <b>'.h($a[0]).'</b>')."</div>
      <a class='btn' href='".url('kuis',['aksi'=>'lanjut'])."'>".($Q['i']+1<$n?'Lanjut ›':'Lihat Hasil')."</a>";
    }
    echo "</div>";
  }
  echo "<script>window.QUIZ_OK=".(isset($ok)&&$ok?'1':'0').";</script></div>"; tutup();
}
elseif ($p === 'tentang') {
  buka('Tentang','tentang');
  echo "<h1>Tentang</h1><div class='panel'><p>Website edukasi interaktif untuk anak usia 4–8 tahun dalam mengenal hewan: habitat, makanan, ciri fisik, dan suara. Dibuat untuk mata kuliah Teknologi Multimedia.</p>
  <h3>Credits</h3><p class='mut'>Isi tabel ini untuk setiap aset eksternal: nama berkas, pembuat, tautan sumber, lisensi, tanggal unduh, perubahan.</p></div>";
  tutup();
}
else {
  buka('Beranda','home');
  echo "<form class='search' method='get'><input type='hidden' name='p' value='kategori'><input name='q' placeholder='Cari hewan favoritmu… (mis. Anjing, Kuda, Lumba-lumba)'><button class='btn'>Cari</button></form>
  <section class='hero'><div><span class='b'>✨ Belajar sambil bermain</span><h1>Kenali Dunia Hewan Secara Interaktif!</h1>
  <p>Anak-anak dapat mengenal habitat, makanan, ciri-ciri, dan suara hewan lewat tampilan yang menyenangkan.</p>
  <a class='btn' href='".url('kategori')."'>Mulai Belajar</a> <a class='btn out' href='".url('kuis',['aksi'=>'mulai'])."'>Coba Kuis</a></div>
  <div class='duo'><div class='th lg'>".foto('anjing')."</div><div class='th lg'>".foto('kucing')."</div></div></section>
  <h2>Pilih Habitat</h2><div class='grid3'>";
  foreach ($HAB as $k=>$e) {
    $c = count(array_filter($A, fn($a)=>$a[1]===$k));
    echo "<a class='hab' href='".url('kategori',['habitat'=>$k])."'><span>$e</span><b>$k</b><small>$c hewan</small></a>";
  }
  echo "</div><h2>Hewan Populer</h2><div class='grid4'>"; $i = 0;
  foreach ($A as $id=>$a) echo kartu($id, $i++);
  echo "</div>"; tutup();
}
