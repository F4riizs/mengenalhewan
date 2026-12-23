<?php
/* Hewan darat: anjing (golden retriever), kucing, ayam, kuda, sapi.
   Kaki memakai 2 sendi: <nama>u (atas, sendi bahu/pinggul) berisi <nama>l (bawah, sendi pergelangan/hock).
   fn = kaki depan dekat, ff = depan jauh, hn = belakang dekat, hf = belakang jauh. */

/* ---------------------------- ANJING (Golden Retriever) ---------------------------- */
function hewan_anjing(){
  $TOR = 'M170 118 C210 114 262 120 292 124 C312 127 326 136 330 152 C334 170 326 186 312 194 C298 200 284 196 268 198 C240 202 205 206 178 208 C156 209 138 200 131 184 C126 170 127 152 136 138 C145 126 156 120 170 118Z';
  $HEAD = 'M132 84 C130 66 116 56 100 56 C88 56 80 62 76 70 C66 76 50 82 38 88 C30 91 27 98 30 104 C33 108 38 109 44 109 C56 112 72 114 88 112 C98 116 104 122 112 124 C124 120 132 110 134 100 C136 94 135 88 132 84Z';
  $defs = grad('dA', [[0, '#b4742f'], [.3, '#d49b52'], [.7, '#e4b86f'], [1, '#d7a05a']], 0, 100, 0, 290, true)
        . grad('dF', [[0, '#93592a'], [1, '#bd8341']], 0, 100, 0, 290, true)
        . grad('dE', [[0, '#a86a2c'], [.55, '#8c5321'], [1, '#c08546']])
        . grad('dC', [[0, '#f3d9a2'], [1, '#ddb26c']])
        . grad('dT', [[0, '#f6dfae'], [1, '#e2b46c']])
        . "<clipPath id='dCb§'><path d='$TOR'/></clipPath><clipPath id='dCh§'><path d='$HEAD'/></clipPath>";

  // kaki depan: lengan bawah (sendi bahu) + telapak (sendi pergelangan)
  $fu = fn($f, $s) => vol('M136 172 C131 198 134 228 137 254 L157 254 C159 230 162 200 165 174 C157 168 144 168 136 172Z', $f, .12, .35)
        . rumbai(160, 196, 157, 246, 6, 9, 12, 'url(#dT§)', $s, .95)
        . "<path d='M144 186 C143 210 144 232 146 250' stroke='#7a4518' stroke-opacity='.22' stroke-width='2' fill='none'/>";
  $fl = fn($f) => vol('M137 251 L157 251 C157 262 158 270 159 276 C161 283 153 286 141 286 C129 286 124 282 128 278 C132 274 136 266 137 251Z', $f, .3, .1)
        . "<path d='M134 280 v4 M141 280 v5 M148 280 v5' stroke='#5e3412' stroke-opacity='.5' stroke-width='1.2'/>";
  // kaki belakang: paha (sendi pinggul) + metatarsus (sendi hock)
  $hu = fn($f, $s) => vol('M268 148 C260 176 266 206 280 224 C288 234 296 242 302 252 L320 246 C317 228 318 206 326 184 C330 164 318 146 300 144 C286 143 274 144 268 148Z', $f, .12, .4)
        . rumbai(326, 186, 320, 240, 7, 11, 4, 'url(#dT§)', $s, .95)
        . "<path d='M278 168 C280 196 290 220 306 240' stroke='#7a4518' stroke-opacity='.22' stroke-width='2.4' fill='none'/>";
  $hl = fn($f) => vol('M300 249 L320 245 C317 260 314 271 312 278 C311 284 302 286 292 286 C282 286 279 281 285 278 C293 272 298 262 300 249Z', $f, .3, .1)
        . "<path d='M288 281 v4 M294 281 v5 M300 281 v4' stroke='#5e3412' stroke-opacity='.5' stroke-width='1.2'/>";
  $helai = [['#93582a', .3], ['#f7dba0', .38], ['#b97a37', .3]];

  $body = bayang(225, 128)
  ."<g data-p='bd' style='transform-origin:230px 180px'>"
    // kaki jauh (lebih gelap, sedikit bergeser)
    ."<g transform='translate(18 -4)'>".part('ffu', 150, 178, $fu('url(#dF§)', 3).part('ffl', 147, 252, $fl('url(#dF§)')), 'fz')."</g>"
    ."<g transform='translate(-24 -4)'>".part('hfu', 298, 160, $hu('url(#dF§)', 5).part('hfl', 310, 248, $hl('url(#dF§)')), 'fz')."</g>"
    // ekor berbulu lebat (2 segmen)
    .part('t1', 322, 140,
       rumbai(322, 150, 358, 154, 6, 15, 88, 'url(#dT§)', 11)
      .vol('M314 131 C330 134 346 138 360 140 L358 156 C344 156 330 152 318 148Z', 'url(#dA§)', .4, .5)
      .part('t2', 358, 148,
         rumbai(357, 156, 392, 136, 6, 15, 78, 'url(#dT§)', 12)
        .vol('M356 139 C368 140 380 136 390 128 C395 125 398 132 394 137 C384 148 370 156 357 157Z', 'url(#dA§)', .35, .5)
        .bulu(13, [374, 142, 14, 7], 16, 8, -25, $helai)), 'fz')
    // badan
    ."<g class='fz'>"
    .rumbai(176, 204, 292, 196, 13, 13, 92, 'url(#dT§)', 21)    // rumbai perut
    .rumbai(160, 207, 129, 176, 7, 11, 145, 'url(#dT§)', 22)    // rumbai dada
    .vol($TOR, 'url(#dA§)', .6, .55)
    .bulu(31, [230, 160, 94, 42], 320, 15, 8, $helai, .8, .18, 'dCb§')
    ."<path d='M182 126 C222 122 266 128 304 136' stroke='#fff0c8' stroke-opacity='.32' stroke-width='6' fill='none' stroke-linecap='round'/>"
    ."<path d='M270 152 C276 172 292 186 312 192' stroke='#6e3c14' stroke-opacity='.16' stroke-width='7' fill='none' stroke-linecap='round'/>"
    ."<path d='M150 150 C146 168 150 186 160 198' stroke='#6e3c14' stroke-opacity='.14' stroke-width='6' fill='none' stroke-linecap='round'/>"
    ."</g>"
    // kaki dekat
    .part('hnu', 298, 160, $hu('url(#dA§)', 7).bulu(41, [296, 188, 22, 30], 46, 10, 78, $helai).part('hnl', 310, 248, $hl('url(#dA§)')), 'fz')
    .part('fnu', 150, 178, $fu('url(#dA§)', 9).bulu(42, [149, 212, 10, 30], 28, 9, 92, $helai).part('fnl', 147, 252, $fl('url(#dA§)')), 'fz')
    // leher + kepala
    .part('nk', 160, 150,
       "<g class='fz'>"
      .rumbai(134, 178, 108, 112, 8, 10, 172, 'url(#dT§)', 24)
      .vol('M134 178 C122 154 112 128 106 104 L142 74 C160 86 178 104 188 126 C178 150 158 168 134 178Z', 'url(#dA§)', .45, .5)
      .bulu(51, [146, 128, 26, 34], 64, 11, 112, $helai)."</g>"
      ."<g transform='translate(8 -20)'>"
      .part('hd', 122, 98,
         "<path d='M44 108 C60 113 80 114 96 110 L98 124 C80 130 58 126 46 118Z' fill='#3d1416'/>"
        .part('jw', 94, 112,
           vol('M40 107 C52 112 72 115 92 110 C98 114 100 120 96 124 C84 128 64 126 52 121 C44 118 39 113 40 107Z', 'url(#dC§)', .5, .3)
          .part('tg', 62, 114, "<path d='M50 112 C60 115 70 115 78 113 C78 120 74 129 66 131 C58 131 53 124 50 112Z' fill='#de5f6e'/><path d='M50 112 C60 115 70 115 78 113 C78 120 74 129 66 131 C58 131 53 124 50 112Z' fill='url(#shd)' opacity='.45'/><path d='M64 116 C64 121 64 125 65 129' stroke='#a33a49' stroke-width='1.4' fill='none'/><ellipse cx='59' cy='121' rx='4' ry='2' fill='#fff' opacity='.28'/>"))
        ."<g class='fz'>".vol($HEAD, 'url(#dA§)', .45, .6)."</g>"
        ."<path d='M76 72 C64 78 50 84 38 89 C32 93 31 101 35 106 C46 110 62 112 80 111 C88 100 86 86 76 72Z' fill='#efca8c' opacity='.7'/>"
        .bulu(61, [102, 84, 28, 22], 80, 7, fn($x, $y) => 200 - ($y - 86) * 1.2, [['#93582a', .35], ['#fde4ad', .5]], .9, .2, 'dCh§')
        ."<path d='M70 73 C76 69 84 69 92 72' stroke='#6e3c14' stroke-opacity='.4' stroke-width='3' fill='none' stroke-linecap='round'/>"
        ."<path d='M77 70 C73 74 69 78 65 80' stroke='#6e3c14' stroke-opacity='.25' stroke-width='2' fill='none'/>"
        .mataR(81, 80, 'M72.5 80.5 C75 75.5 82 74.2 89 77.4 C87.6 82.6 81 85.4 75 83.6Z', 'irisB', 3.7)
        ."<path d='M25 94 C25 88 31 84.5 37.5 85.5 C43 86.5 45.5 91.5 44.5 97 C43.5 102 38.5 104.5 32.5 103.5 C27.5 102.5 25 99 25 94Z' fill='#231512'/>"
        ."<path d='M28 97 C30 95.5 32 96 33 98.5 M36.5 98.5 C38 96 40.5 96 42 97.5' stroke='#000' stroke-width='1.6' fill='none' stroke-linecap='round'/>"
        ."<ellipse cx='33' cy='89' rx='4.5' ry='2.2' fill='#fff' opacity='.3'/>"
        ."<path d='M35 104 C37 107 40 108 44 108.5 C56 111.5 72 113.5 88 111.5' stroke='#4a2410' stroke-width='1.8' fill='none' stroke-linecap='round'/>"
        ."<g fill='#5a2e14' opacity='.55'><circle cx='46' cy='101' r='.9'/><circle cx='50' cy='103' r='.9'/><circle cx='54' cy='101.5' r='.9'/><circle cx='49' cy='98.5' r='.8'/></g>"
        // telinga menjuntai
        .part('er', 114, 70,
           "<g class='fz'>"
          .rumbai(128, 100, 112, 124, 5, 7, 100, '#b67a36', 25)
          .vol('M106 66 C116 62 128 66 130 78 C133 94 130 110 122 120 C116 126 108 124 105 116 C101 102 101 84 106 66Z', 'url(#dE§)', .45, .4)
          .bulu(71, [117, 94, 9, 24], 32, 9, 100, [['#5e3412', .45], ['#e3ab62', .5]])."</g>")
      )
      ."</g>"
    )
  ."</g>";
  return [$defs, $body];
}

