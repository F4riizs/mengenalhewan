<?php
/* Hewan ternak: ayam jago, kuda (bay), sapi (Holstein). */

/* ---------------------------- AYAM (ayam jago) ---------------------------- */
function hewan_ayam(){
  $BODY = 'M150 160 C150 136 170 122 196 124 C220 126 240 128 258 126 C272 126 280 136 278 150 C276 176 262 200 238 212 C214 222 186 220 168 208 C156 198 150 180 150 160Z';
  $defs = grad('yB', [[0, '#8a2c10'], [.5, '#a8431a'], [1, '#5e1d0a']], 0, 120, 0, 220, true)
        . grad('yH', [[0, '#f7c25a'], [.6, '#e58a1f'], [1, '#b85512']])
        . grad('yT', [[0, '#1d3b33'], [.5, '#0e1f1c'], [1, '#2a5a4a']], 0, 0, 1, 1)
        . grad('yC', [[0, '#ff4a3a'], [1, '#c8121a']])
        . grad('yL', [[0, '#f5c842'], [1, '#d99a1a']], 0, 0, 1, 0)
        . "<clipPath id='yCb§'><path d='$BODY'/></clipPath>";
  $kaki = fn($c, $toe) => part($c.'u', 214, 206,
      vol('M203 198 C198 214 201 228 210 234 L225 232 C230 220 230 206 225 198Z', '#7a2a10', .3, .3)
     .rumbai(203, 220, 226, 222, 5, 6, 95, '#8e3514', 3)
     .part($c.'l', 216, 232,
        "<path d='M213 232 L221 232 L219.5 274 L214.5 274Z' fill='url(#yL§)'/>"
       ."<path d='M214 240 h6 M214 247 h6 M214 254 h6 M214 261 h5 M214 268 h5' stroke='#b8801a' stroke-width='.9'/>"
       ."<path d='M220 256 l5 -1' stroke='#d9a12a' stroke-width='2.6' stroke-linecap='round'/>"
       ."<g stroke='$toe' stroke-width='4' stroke-linecap='round' fill='none'><path d='M217 273 L196 280 M217 273 L207 284 M217 273 L234 282 M217 273 L224 268'/></g>"
       ."<g stroke='#6a4a10' stroke-width='1.4' stroke-linecap='round'><path d='M196 280 l-3 1 M207 284 l-2 2 M234 282 l3 1'/></g>"), 'fz');

  $body = bayang(215, 80)
  ."<g data-p='bd' style='transform-origin:215px 200px'>"
    ."<g transform='translate(-14 -2)' opacity='.85'>".$kaki('lf', '#d99a1a')."</g>"
    // ekor bulu sabit hijau-hitam berkilau
    .part('t1', 262, 134,
       "<path d='M258 132 C270 96 296 70 326 66 C340 66 346 76 340 86 C326 82 306 92 292 112 C284 124 276 134 270 140Z' fill='url(#yT§)'/>"
      ."<path d='M262 136 C282 110 312 100 338 106 C352 112 356 128 348 138 C338 124 316 118 296 128 C284 134 274 142 266 146Z' fill='url(#yT§)'/>"
      ."<path d='M264 142 C286 130 316 132 336 146 C348 156 348 172 338 178 C332 160 312 150 292 152 C282 154 274 154 266 154Z' fill='#13302a'/>"
      ."<path d='M266 150 C282 150 300 160 308 178 C312 190 306 196 300 192 C298 178 286 166 270 160Z' fill='url(#yT§)'/>"
      ."<path d='M262 132 C274 104 298 80 324 72 M266 138 C290 116 318 110 340 116 M268 146 C292 138 316 144 332 158' stroke='#4fa58a' stroke-opacity='.55' stroke-width='1.6' fill='none'/>"
      ."<path d='M300 80 C312 74 326 72 336 76 M318 108 C330 108 340 112 346 120' stroke='#9be3c6' stroke-opacity='.4' stroke-width='2' fill='none' stroke-linecap='round'/>", 'fz')
    // badan
    ."<g class='fz'>".vol($BODY, 'url(#yB§)', .5, .45)
    ."<path d='M152 170 C154 196 172 214 200 218 C176 210 160 190 156 166Z' fill='#2a1408' opacity='.55'/>"
    .bulu(31, [214, 170, 58, 40], 160, 9, 15, [['#3a1206', .35], ['#d9723a', .35]], 1, .3, 'yCb§')
    .rumbai(232, 128, 270, 132, 7, 26, 100, 'url(#yH§)', 32)."</g>"
    // sayap
    .part('wn', 186, 150,
       vol('M180 150 C200 138 236 140 252 156 C258 172 246 190 226 194 C206 196 186 186 178 172 C176 164 176 156 180 150Z', '#7a2a10', .45, .35)
      ."<path d='M196 150 C214 146 236 150 248 160 C238 156 214 154 196 156Z' fill='#c4612a' opacity='.6'/>"
      ."<path d='M222 188 C236 186 248 178 254 166 C256 176 250 188 236 194 C230 196 224 194 222 188Z' fill='#24110a' opacity='.85'/>"
      ."<path d='M200 168 C216 172 234 172 250 166 M206 178 C220 182 234 182 246 176 M214 186 C226 188 236 188 244 184' stroke='#2a1206' stroke-opacity='.55' stroke-width='1.3' fill='none'/>"
      ."<path d='M226 192 L232 160 M234 190 L240 160 M242 186 L246 162' stroke='#0d0603' stroke-opacity='.45' stroke-width='1'/>", 'fz')
    .$kaki('ln', 'url(#yL§)')
    // leher (bulu hackle) + kepala
    .part('nk', 188, 150,
       "<g class='fz'>".vol('M170 152 C160 134 152 116 150 100 C150 90 160 84 170 86 C182 90 190 104 196 120 C204 138 202 154 192 164Z', 'url(#yH§)', .35, .5)
      .rumbai(176, 104, 202, 150, 8, 22, 120, 'url(#yH§)', 33)
      .rumbai(160, 120, 178, 158, 6, 18, 110, '#e8962a', 34)
      .bulu(51, [176, 126, 16, 26], 50, 12, 105, [['#9a4a10', .4], ['#ffe08a', .45]], .9, .2)."</g>"
      .part('hd', 158, 96,
         part('cm', 152, 76, "<path d='M134 80 C130 70 134 64 138 68 C137 59 143 56 146 63 C147 54 154 52 156 60 C158 52 165 52 166 61 C170 56 176 60 172 69 C176 68 178 74 172 78 C160 80 146 82 134 80Z' fill='url(#yC§)'/><path d='M140 70 C146 66 156 64 166 66' stroke='#fff' stroke-opacity='.3' stroke-width='1.4' fill='none'/>")
        .vol('M168 92 C168 80 160 72 150 72 C140 72 132 80 132 90 C132 98 138 106 148 108 C160 108 168 102 168 92Z', 'url(#yH§)', .35, .5)
        ."<path d='M140 82 C146 82 152 86 156 94 C150 98 142 98 136 94Z' fill='#e2433a' opacity='.85'/>"
        ."<ellipse cx='158' cy='96' rx='4' ry='5' fill='#f3ece0'/>"
        .part('wt', 140, 98, "<path d='M137 97 C132 104 132 116 139 119 C146 117 147 105 144 97Z' fill='url(#yC§)'/><path d='M138 102 C137 108 138 113 140 116' stroke='#fff' stroke-opacity='.3' stroke-width='1' fill='none'/>")
        .mataR(146, 87, 'M141.5 87 C142.5 83.5 146 82.5 150 84 C149.8 88.5 147 91 143.5 90.2Z', 'irisO', 2.6)
        ."<path d='M134 85 C128 86 121 89 118 93 C124 93.5 130 93.5 134 94Z' fill='#e9b25a'/><path d='M134 85 C128 86 121 89 118 93' stroke='#a8741e' stroke-width='.8' fill='none'/>"
        .part('bk', 134, 95, "<path d='M134 94 L120 94.5 C124 97.5 130 98.5 134 97.5Z' fill='#cf9240'/>")
        ."<circle cx='130' cy='88' r='.8' fill='#6a4410'/>"
      )
    )
  ."</g>";
  return [$defs, $body];
}

/* ---------------------------- KUDA (kuda bay: badan cokelat, surai & kaki bawah hitam) ---------------------------- */
function hewan_kuda(){
  $TOR = 'M178 108 C210 106 250 114 280 110 C300 107 318 110 326 124 C334 140 330 160 318 172 C304 184 284 184 264 184 C236 186 204 188 182 188 C160 188 144 180 138 164 C132 148 136 130 148 118 C156 110 166 108 178 108Z';
  $NECK = 'M140 172 C124 142 106 106 96 78 L124 50 C146 68 170 90 190 116 C180 142 162 160 140 172Z';
  $HEAD = 'M120 44 C110 36 96 38 90 46 C82 58 72 74 64 86 C58 94 57 103 63 108 C69 112 78 110 84 104 C92 98 100 92 108 86 C118 80 128 70 126 58 C125 52 123 47 120 44Z';
  $defs = grad('hA', [[0, '#5e2f15'], [.4, '#8a4a22'], [.8, '#a8622f'], [1, '#7a4020']], 0, 40, 0, 200, true)
        . grad('hF', [[0, '#4a2410'], [1, '#6e3a1c']], 0, 40, 0, 200, true)
        . grad('hP', [[0, '#5a2e16'], [.35, '#241410'], [1, '#121010']], 0, 225, 0, 285, true)
        . grad('hM', [[0, '#1a1512'], [1, '#0a0807']], 0, 0, 1, 1)
        . "<clipPath id='hCb§'><path d='$TOR'/></clipPath><clipPath id='hCh§'><path d='$HEAD'/></clipPath>";
  $fu = fn($f) => vol('M138 168 C134 190 138 212 141 232 L157 232 C160 212 164 190 166 170 C156 164 146 164 138 168Z', $f, .15, .4)
        . "<path d='M146 180 C147 198 149 214 150 228' stroke='#2a1408' stroke-opacity='.25' stroke-width='2' fill='none'/>";
  $fl = fn() => "<path d='M141 229 L157 229 C156 246 155 258 155 266 C156 272 158 276 158 279 L140 279 C141 274 142 270 142 266 C142 256 141 244 141 229Z' fill='url(#hP§)'/>"
        . "<ellipse cx='149' cy='231' rx='9' ry='5' fill='#3a1e10'/>"
        . "<path d='M137.5 278 L160.5 278 L163 287 L135 287Z' fill='#2b2622'/><path d='M138 281 L162 281' stroke='#4a4440' stroke-width='1'/>"
        . "<path d='M150 240 C151 252 151 262 152 270' stroke='#5a4a40' stroke-opacity='.4' stroke-width='1.4' fill='none'/>";
  $hu = fn($f) => vol('M268 126 C260 158 270 188 286 208 C292 218 296 228 298 240 L314 238 C314 224 316 206 322 184 C330 158 326 132 304 124 C288 120 274 122 268 126Z', $f, .15, .45)
        . "<path d='M280 150 C284 176 294 198 306 222' stroke='#2a1408' stroke-opacity='.25' stroke-width='2.6' fill='none'/>";
  $hl = fn() => "<path d='M298 236 L314 236 C312 250 310 262 310 268 C310 274 311 277 312 279 L295 279 C296 276 297 272 297 268 C297 258 298 248 298 236Z' fill='url(#hP§)'/>"
        . "<ellipse cx='306' cy='238' rx='9' ry='5' fill='#3a1e10'/>"
        . "<path d='M292.5 278 L314.5 278 L317 287 L290 287Z' fill='#2b2622'/><path d='M293 281 L316 281' stroke='#4a4440' stroke-width='1'/>";
  $helai = [['#3a1a08', .28], ['#c47a42', .3]];

  $body = bayang(230, 125)
  ."<g data-p='bd' style='transform-origin:230px 160px'>"
    ."<g transform='translate(16 -4)'>".part('ffu', 150, 172, $fu('url(#hF§)').part('ffl', 149, 230, $fl()))."</g>"
    ."<g transform='translate(-24 -4)'>".part('hfu', 296, 140, $hu('url(#hF§)').part('hfl', 306, 237, $hl()))."</g>"
    // ekor panjang hitam (2 segmen)
    .part('t1', 324, 118,
       "<path d='M318 112 C334 110 344 124 346 144 C348 164 344 184 338 200 L322 202 C326 182 326 162 322 144 C320 132 316 122 316 116Z' fill='url(#hM§)'/>"
      .part('t2', 330, 198,
         "<path d='M322 196 L340 196 C340 214 338 232 332 248 C328 258 320 262 316 254 C320 238 322 218 322 196Z' fill='url(#hM§)'/>"
        ."<path d='M326 200 C327 220 325 238 320 252 M332 200 C333 220 331 238 327 250 M337 200 C337 218 335 232 331 244' stroke='#4a4038' stroke-opacity='.5' stroke-width='.9' fill='none'/>")
      ."<path d='M324 120 C334 132 338 150 336 172 M330 118 C340 134 342 152 340 176' stroke='#4a4038' stroke-opacity='.5' stroke-width='.9' fill='none'/>")
    // badan
    ."<g class='fz'>".vol($TOR, 'url(#hA§)', .55, .55)
    ."<path d='M190 116 C226 112 268 118 312 116' stroke='#e0a06a' stroke-opacity='.28' stroke-width='6' fill='none' stroke-linecap='round'/>"
    ."<path d='M156 128 C150 146 152 166 162 180 M270 128 C272 150 284 168 306 176' stroke='#2a1206' stroke-opacity='.18' stroke-width='6' fill='none' stroke-linecap='round'/>"
    ."<path d='M200 176 C226 172 252 172 276 176' stroke='#2a1206' stroke-opacity='.14' stroke-width='5' fill='none' stroke-linecap='round'/>"
    .bulu(31, [232, 146, 88, 36], 220, 9, 4, $helai, .6, .1, 'hCb§')."</g>"
    .part('hnu', 296, 140, $hu('url(#hA§)').part('hnl', 306, 237, $hl()))
    .part('fnu', 150, 172, $fu('url(#hA§)').part('fnl', 149, 230, $fl()))
    // leher + kepala + surai
    .part('nk', 170, 150,
       "<g class='fz'>".vol($NECK, 'url(#hA§)', .4, .5)
      ."<path d='M118 64 C134 86 152 108 168 128' stroke='#e0a06a' stroke-opacity='.22' stroke-width='5' fill='none' stroke-linecap='round'/>"
      ."<path d='M112 90 C120 116 132 140 146 160' stroke='#2a1206' stroke-opacity='.2' stroke-width='6' fill='none' stroke-linecap='round'/>"
      .bulu(51, [140, 110, 22, 34], 70, 8, 60, $helai, .6, .1)."</g>"
      .part('mn', 150, 80,
         "<path d='M122 46 C140 60 162 82 188 110 C192 118 186 124 180 120 C182 132 176 136 170 128 C170 138 162 140 158 130 C156 140 148 140 146 128 C142 136 134 134 136 122 C130 128 124 120 128 110 C120 112 118 102 124 96 C116 94 116 82 122 78 C114 72 116 58 122 46Z' fill='url(#hM§)'/>"
        ."<path d='M124 52 C134 70 144 90 152 118 M134 56 C146 74 158 94 166 122 M146 66 C158 82 170 100 178 118' stroke='#5a5048' stroke-opacity='.5' stroke-width='1' fill='none'/>")
      .part('hd', 120, 60,
         part('er2', 110, 44, "<path d='M104 44 C104 34 106 26 110 20 C114 28 116 36 114 46Z' fill='url(#hF§)'/>")
        .part('jw', 80, 104, "<path d='M66 104 C70 108 78 109 84 105 C82 109 77 112 71 111 C67 110 65 107 66 104Z' fill='#4a2614'/>")
        ."<g class='fz'>".vol($HEAD, 'url(#hA§)', .4, .55)."</g>"
        ."<path d='M106 76 C112 82 118 76 122 66 C120 74 116 82 108 88Z' fill='#2a1206' opacity='.25'/>"
        ."<path d='M98 44 C100 50 96 60 88 70 C80 80 72 90 66 98 C70 98 74 96 78 92 C86 82 94 70 100 60 C104 54 104 48 102 44Z' fill='#f2ece4' opacity='.92'/>"
        ."<path d='M58 98 C58 92 62 88 68 88 C74 89 78 94 78 100 C76 108 68 112 62 108 C59 106 58 102 58 98Z' fill='#3a2218' opacity='.85'/>"
        ."<path d='M62 95 C64 92 68 92 70 95 C70 98 66 100 63 98Z' fill='#120806'/>"
        ."<path d='M64 106 C70 108 76 106 80 102' stroke='#120806' stroke-width='1.2' fill='none'/>"
        .bulu(61, [102, 66, 16, 20], 40, 6, 120, $helai, .6, .1, 'hCh§')
        .mataR(102, 58, 'M95 59 C97 53.5 103.5 52 109.5 55 C108.5 60.5 103 63.5 97.5 62Z', 'irisD', 3.6)
        ."<path d='M94.5 57 C98 52 104 51 110 53.5' stroke='#1a0c06' stroke-width='1.4' fill='none'/>"
        ."<path d='M108 50 l3 -3 M106 49 l2 -4' stroke='#1a0c06' stroke-width='.8'/>"
        .part('er', 118, 44, vol('M112 44 C112 34 115 24 120 17 C125 26 126 36 122 46Z', 'url(#hA§)', .3, .4)."<path d='M115 42 C115 34 117 27 120 22 C122 30 122 37 120 44Z' fill='#2a1206' opacity='.4'/>")
        ."<path d='M112 42 C106 46 100 52 98 58 C104 52 110 48 116 46Z' fill='url(#hM§)'/>"
      )
    )
  ."</g>";
  return [$defs, $body];
}

/* ---------------------------- SAPI (Holstein hitam-putih) ---------------------------- */
function hewan_sapi(){
  $TOR = 'M160 122 C200 116 250 120 296 116 C316 114 330 120 334 136 C338 156 332 178 318 194 C306 206 290 210 272 210 C240 212 204 214 178 212 C150 210 132 196 126 176 C120 156 126 136 140 128 C146 124 152 122 160 122Z';
  $HEAD = 'M102 96 C92 86 76 86 68 94 C60 104 54 122 48 138 C44 148 44 158 50 164 C58 170 70 168 78 162 C88 152 98 138 106 124 C112 114 110 102 102 96Z';
  $defs = grad('sA', [[0, '#e9e9ef'], [.5, '#fbfbfd'], [1, '#d4d4de']], 0, 110, 0, 230, true)
        . grad('sK', [[0, '#1a1a20'], [1, '#2c2c34']])
        . grad('sP', [[0, '#e9b4b5'], [1, '#c58a8e']])
        . "<clipPath id='sCb§'><path d='$TOR'/></clipPath><clipPath id='sCh§'><path d='$HEAD'/></clipPath>";
  $hitam = '#1c1c22';
  $fu = fn($f) => vol('M140 186 C137 204 139 222 141 240 L159 240 C161 222 163 204 166 188 C156 182 146 182 140 186Z', $f, .15, .35);
  $fl = fn($f) => vol('M141 237 L159 237 C158 250 158 262 158 270 L141 270 C141 260 141 250 141 237Z', $f, .3, .2)
        . "<path d='M139 268 L160 268 L162 284 L151 284 L150 276 L149 284 L137 284Z' fill='#2a2524'/><path d='M150 270 L150 284' stroke='#111' stroke-width='1'/>";
  $hu = fn($f) => vol('M276 140 C268 168 276 196 290 214 C294 222 296 230 298 240 L316 238 C316 224 318 206 324 186 C330 164 326 142 308 136 C294 132 282 134 276 140Z', $f, .15, .4);
  $hl = fn($f) => vol('M298 237 L316 236 C314 250 312 260 312 270 L296 270 C296 260 297 250 298 237Z', $f, .3, .2)
        . "<path d='M294 268 L314 268 L316 284 L305 284 L304 276 L303 284 L292 284Z' fill='#2a2524'/>";
  $helai = [['#9a9aa8', .22], ['#ffffff', .4]];

  $body = bayang(232, 132)
  ."<g data-p='bd' style='transform-origin:232px 180px'>"
    ."<g transform='translate(16 -3)'>".part('ffu', 152, 190, $fu('#c9c9d3').part('ffl', 150, 238, $fl('#c9c9d3')), 'fz')."</g>"
    ."<g transform='translate(-22 -3)'>".part('hfu', 300, 156, $hu('#c9c9d3')."<path d='M282 170 C290 160 304 158 316 166 C312 184 300 192 286 188Z' fill='$hitam' opacity='.9'/>".part('hfl', 306, 238, $hl('#c9c9d3')), 'fz')."</g>"
    .part('t1', 328, 126,
       "<path d='M326 124 C334 136 336 160 334 186' stroke='#e6e6ee' stroke-width='5' fill='none' stroke-linecap='round'/>"
      .part('t2', 334, 184,
         "<path d='M334 184 C334 200 332 214 330 226' stroke='#e6e6ee' stroke-width='4' fill='none' stroke-linecap='round'/>"
        ."<path d='M330 222 C324 232 322 246 328 256 C332 248 336 252 338 244 C340 234 336 226 330 222Z' fill='$hitam'/><path d='M328 230 L327 252 M332 230 L333 250' stroke='#4a4a52' stroke-width='.8'/>"))
    ."<path d='M262 204 C268 222 288 230 306 222 C312 214 310 204 306 198 Z' fill='url(#sP§)'/>"
    ."<path d='M272 222 l-1 8 M284 226 l0 8 M296 224 l1 7' stroke='#d98890' stroke-width='4' stroke-linecap='round'/>"
    ."<g class='fz'>".vol($TOR, 'url(#sA§)', .5, .3)
    ."<g clip-path='url(#sCb§)' fill='$hitam'>"
      ."<path d='M176 118 C196 112 222 116 236 128 C246 140 240 160 226 166 C212 172 196 166 186 156 C176 146 166 132 176 118Z'/>"
      ."<path d='M258 112 C284 108 320 112 340 124 L342 170 C330 176 314 172 304 160 C296 150 284 150 272 146 C258 140 250 124 258 112Z'/>"
      ."<path d='M196 184 C210 176 232 178 244 190 C252 200 248 214 236 220 L196 220 C186 210 186 194 196 184Z'/>"
      ."<path d='M120 150 C132 142 148 146 152 160 C156 174 148 190 134 192 Z'/>"
    ."</g>"
    ."<path d='M300 126 C306 120 316 120 320 126' stroke='#000' stroke-opacity='.25' stroke-width='3' fill='none'/>"
    ."<path d='M180 128 C178 150 182 174 192 192 M220 126 C218 150 222 176 232 196' stroke='#000' stroke-opacity='.06' stroke-width='6' fill='none'/>"
    .bulu(31, [232, 160, 96, 44], 200, 8, 8, $helai, .7, .1, 'sCb§')."</g>"
    .part('hnu', 300, 156, $hu('url(#sA§)')."<path d='M290 214 C296 206 308 204 316 210 C316 222 314 232 312 238 L298 238 C296 228 294 220 290 214Z' fill='$hitam' opacity='.95'/>".part('hnl', 306, 238, $hl('url(#sA§)')), 'fz')
    .part('fnu', 152, 190, $fu('url(#sA§)').part('fnl', 150, 238, $fl('url(#sA§)')), 'fz')
    .part('nk', 150, 150,
       "<g class='fz'>".vol('M134 184 C120 168 108 146 100 124 L118 98 C138 104 160 118 178 132 C176 156 160 176 134 184Z', 'url(#sA§)', .4, .3)
      ."<path d='M106 120 C114 104 132 100 150 110 C158 130 150 150 132 156 C118 150 108 136 106 120Z' fill='$hitam'/>"
      ."<path d='M130 182 C124 196 128 206 138 208 C140 196 138 188 134 182Z' fill='#ececf2'/>"
      .bulu(51, [140, 150, 22, 24], 40, 7, 120, $helai, .7)."</g>"
      ."<g transform='translate(-20 -30) scale(1.22)'>".part('hd', 104, 110,
         part('jw', 70, 162, "<path d='M50 162 C56 170 68 172 80 164 C78 172 70 178 60 176 C54 174 50 168 50 162Z' fill='#d4a0a6'/>")
        ."<g class='fz'>".vol($HEAD, 'url(#sK§)', .3, .35)
        ."<path d='M84 92 C80 104 72 120 64 136 C58 148 54 156 56 162 C62 152 70 138 78 124 C86 110 90 100 90 92Z' fill='#f6f6fa'/></g>"
        ."<path d='M42 153 C41 143 49 137 59 138 C69 139 77 147 76 157 C75 166 66 171 56 169 C47 167 43 161 42 153Z' fill='url(#sP§)'/>"
        ."<path d='M48 148 C50 144 54 144 56 147 C56 151 52 153 49 151Z M62 146 C64 143 68 144 69 147 C69 151 65 152 63 150Z' fill='#7a3a44'/>"
        ."<ellipse cx='56' cy='141' rx='5' ry='2' fill='#fff' opacity='.35'/>"
        .mataR(82, 112, 'M74.5 113 C76.5 107.5 83 106 89 109 C88 114.5 82.5 117.5 77 116Z', 'irisD', 3.6)
        ."<path d='M73 110 C78 105 85 104 90 106.5' stroke='#000' stroke-width='1.2' fill='none'/>"
        ."<path d='M76 109 l-2 -3 M80 107.5 l-1 -3.5 M84 107 l0 -3.5' stroke='#000' stroke-width='.7'/>"
        ."<path d='M92 92 C92 84 96 78 102 76 C102 80 100 86 100 94Z' fill='#efe3c4'/><path d='M96 80 C98 78 100 77 102 76 C102 78 101 80 100 82Z' fill='#7a6a50'/>"
        .part('er', 100, 104,
           vol('M98 104 C108 94 124 92 134 98 C128 108 114 112 98 110Z', 'url(#sK§)', .3, .3)
          ."<path d='M104 104 C112 98 122 97 128 99 C122 104 114 107 104 107Z' fill='#d48a94' opacity='.85'/>"
          ."<path d='M108 104 l14 -4 M110 106 l12 -3' stroke='#f4f4f8' stroke-width='.7' stroke-opacity='.6'/>")
        ."<path d='M118 104 l5 0 l1 8 l-7 0Z' fill='#f2c418' stroke='#b08a10' stroke-width='.6'/>"
      )."</g>"
    )
  ."</g>";
  return [$defs, $body];
}
