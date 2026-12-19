<?php
/* ---------------------------- KUCING (kucing belang/tabby) ---------------------------- */
function hewan_kucing(){
  $TOR = 'M165 150 C195 146 230 138 258 140 C282 142 304 150 312 168 C318 184 310 200 296 208 C280 214 262 214 244 214 C220 214 192 214 170 212 C152 210 140 200 137 186 C134 172 140 158 150 152 C155 150 160 150 165 150Z';
  $HEAD = 'M140 110 C140 94 128 85 113 85 C101 85 93 91 89 99 C85 105 81 111 79 117 C77 121 78 125 81 127 C83 131 85 135 89 139 C97 145 113 146 125 142 C135 138 142 124 140 110Z';
  $defs = grad('cA', [[0, '#8e7656'], [.45, '#b39a78'], [.8, '#d2bf9f'], [1, '#e3d5bb']], 0, 85, 0, 290, true)
        . grad('cF', [[0, '#76604a'], [1, '#a38c6c']], 0, 85, 0, 290, true)
        . "<clipPath id='kCb§'><path d='$TOR'/></clipPath><clipPath id='kCh§'><path d='$HEAD'/></clipPath>";
  $belang = '#3b2e22';
  $fu = fn($f) => vol('M146 178 C142 200 143 226 146 252 L160 252 C162 226 166 200 170 180 C162 174 152 174 146 178Z', $f, .12, .35)
        . "<path d='M145 206 h18 M145 222 h17 M146 238 h15' stroke='$belang' stroke-opacity='.55' stroke-width='3.2' stroke-linecap='round'/>";
  $fl = fn($f) => vol('M146 249 L160 249 C160 262 161 272 163 278 C165 284 156 286 146 286 C136 286 133 282 137 279 C141 275 145 266 146 249Z', $f, .25, .1)
        . "<path d='M140 281 v4 M146 281 v5 M152 281 v4' stroke='#5a4632' stroke-opacity='.5' stroke-width='1'/>";
  $hu = fn($f) => vol('M262 166 C256 190 262 214 276 228 C284 236 290 244 294 252 L310 248 C308 230 310 210 314 192 C316 176 306 162 290 160 C276 159 266 160 262 166Z', $f, .12, .4)
        . "<path d='M266 186 C280 182 296 182 312 186 M270 204 C284 200 298 202 310 206 M282 222 C292 220 300 222 308 226' stroke='$belang' stroke-opacity='.5' stroke-width='3.4' fill='none' stroke-linecap='round'/>";
  $hl = fn($f) => vol('M293 249 L310 246 C308 260 306 270 305 278 C304 284 296 286 288 286 C279 286 277 281 282 278 C288 272 292 262 293 249Z', $f, .25, .1);
  $helai = [['#4a3a2a', .3], ['#efe3cc', .35], ['#7d6548', .3]];
  $cincin = fn($d) => "<path d='$d' stroke='$belang' stroke-opacity='.6' stroke-width='4' fill='none' stroke-linecap='round'/>";

  $body = bayang(225, 110)
  ."<g data-p='bd' style='transform-origin:225px 190px'>"
    ."<g transform='translate(16 -3)'>".part('ffu', 158, 182, $fu('url(#cF§)').part('ffl', 153, 250, $fl('url(#cF§)')), 'fz')."</g>"
    ."<g transform='translate(-22 -3)'>".part('hfu', 288, 174, $hu('url(#cF§)').part('hfl', 302, 248, $hl('url(#cF§)')), 'fz')."</g>"
    // ekor tegak melengkung (3 segmen)
    .part('t1', 308, 160,
       vol('M300 154 C312 142 322 128 328 112 L343 117 C337 135 328 152 316 168Z', 'url(#cA§)', .3, .4)
      .$cincin('M314 140 l14 7 M322 126 l14 6')
      .part('t2', 336, 114,
         vol('M328 114 C332 98 333 84 331 70 L346 68 C349 84 348 100 344 118Z', 'url(#cA§)', .3, .4)
        .$cincin('M330 100 l15 2 M331 86 l15 0')
        .part('t3', 338, 70,
           vol('M331 72 C330 60 330 50 334 42 C337 36 344 38 346 44 C348 52 348 62 346 72Z', 'url(#cA§)', .3, .4)
          ."<path d='M331 58 l15 -1' stroke='$belang' stroke-opacity='.6' stroke-width='4' stroke-linecap='round'/>"
          ."<path d='M333 47 C336 40 343 40 346 46 L346 50 C342 46 337 46 333 50Z' fill='$belang' fill-opacity='.75'/>")), 'fz')
    // badan + belang makarel
    ."<g class='fz'>".vol($TOR, 'url(#cA§)', .55, .5)
    ."<g clip-path='url(#kCb§)' fill='none' stroke='$belang' stroke-linecap='round'>"
      ."<path d='M170 146 C182 150 260 136 312 158' stroke-width='9' stroke-opacity='.55'/>"
      ."<path d='M182 150 C178 166 182 182 190 196 M202 146 C196 164 200 184 210 200 M224 142 C218 162 222 184 232 204 M246 140 C240 160 244 182 254 202 M268 142 C262 160 266 180 276 198 M290 148 C284 164 288 180 298 194' stroke-width='5' stroke-opacity='.5'/>"
      ."<path d='M190 172 l6 4 M212 176 l6 3 M234 174 l6 4 M256 172 l6 3' stroke-width='3' stroke-opacity='.4'/></g>"
    ."<path d='M150 196 C176 210 230 214 296 206 C280 214 250 216 220 215 C190 214 162 210 150 196Z' fill='#efe4cf' opacity='.75'/>"
    .bulu(31, [228, 178, 84, 34], 300, 10, 6, $helai, .75, .15, 'kCb§')."</g>"
    .part('hnu', 288, 174, $hu('url(#cA§)').bulu(41, [288, 200, 20, 26], 40, 7, 80, $helai).part('hnl', 302, 248, $hl('url(#cA§)')), 'fz')
    .part('fnu', 158, 182, $fu('url(#cA§)').bulu(42, [155, 214, 9, 28], 24, 6, 92, $helai).part('fnl', 153, 250, $fl('url(#cA§)')), 'fz')
    // leher + kepala
    .part('nk', 162, 168,
       "<g class='fz'>".vol('M140 190 C132 170 126 150 126 134 L162 124 C172 134 180 146 184 160 C174 174 158 184 140 190Z', 'url(#cA§)', .4, .45)
      ."<path d='M136 182 C134 166 134 150 138 138' stroke='#efe4cf' stroke-width='9' stroke-opacity='.6' fill='none' stroke-linecap='round'/>"
      ."<path d='M150 130 C156 146 158 160 156 172 M162 128 C168 142 170 156 168 168' stroke='$belang' stroke-opacity='.45' stroke-width='4' fill='none' stroke-linecap='round'/>"
      .bulu(51, [154, 152, 20, 26], 50, 8, 115, $helai)."</g>"
      ."<g transform='translate(-24 -19) scale(1.2)'>".part('hd', 128, 118,
         part('er2', 104, 90, vol('M95 95 C96 82 99 70 104 60 C110 68 115 80 116 90Z', 'url(#cF§)', .3, .2)."<path d='M100 90 C101 80 103 72 105 66 C108 74 110 82 111 89Z' fill='#d79c8c' opacity='.7'/>")
        ."<path d='M84 126 C88 132 94 134 100 133 C98 138 92 140 87 138Z' fill='#5a3a30'/>"
        .part('jw', 98, 132, vol('M83 128 C88 134 96 136 104 134 C104 140 98 145 90 144 C85 142 82 136 83 128Z', '#e9dcc4', .4, .2))
        ."<g class='fz'>".vol($HEAD, 'url(#cA§)', .4, .55)."</g>"
        ."<g clip-path='url(#kCh§)' fill='none' stroke='$belang' stroke-linecap='round' stroke-opacity='.55'>"
          ."<path d='M104 87 C106 94 108 98 106 104 M114 86 C116 94 118 98 116 104 M124 88 C125 96 127 100 125 106' stroke-width='3'/>"
          ."<path d='M108 114 C116 112 126 114 134 120 M110 122 C118 122 126 126 132 132' stroke-width='2.6'/></g>"
        ."<path d='M80 118 C84 124 84 132 92 138 C100 142 110 140 116 134 C110 128 104 124 98 118 C92 114 84 114 80 118Z' fill='#efe4cf' opacity='.8'/>"
        .bulu(61, [114, 112, 22, 22], 70, 5, fn($x, $y) => 190 - ($y - 112) * .8, $helai, .7, .15, 'kCh§')
        .mataR(98, 106, 'M88.5 107 C90.5 100.5 98 98.6 106 101.6 C105.4 108.4 98.4 112.2 91.4 110.4Z', 'irisG', 4.9, 'slit')
        ."<path d='M88 104 C92 99 100 98 107 100.5' stroke='#2a2018' stroke-width='1.6' fill='none'/>"
        ."<path d='M77 117 C77 114 80 113 83 114 C84 116 83 119 80 121 C78 120 77 119 77 117Z' fill='#b06a62'/>"
        ."<path d='M80 121 C80 124 81 126 83 127 C86 128 89 127 91 126' stroke='#4a3026' stroke-width='1.3' fill='none' stroke-linecap='round'/>"
        ."<g fill='#4a3026' opacity='.6'><circle cx='87' cy='122' r='.7'/><circle cx='90' cy='120.5' r='.7'/><circle cx='91' cy='124' r='.7'/></g>"
        .part('er', 124, 92,
           vol('M112 92 C114 78 118 66 124 56 C132 66 136 80 136 96Z', 'url(#cA§)', .35, .4)
          ."<path d='M118 90 C120 80 122 72 125 65 C129 73 131 82 131 92Z' fill='#d89e8e' opacity='.75'/>"
          ."<path d='M120 86 l3 -10 M124 88 l2 -14 M128 89 l1 -12' stroke='#f5eee0' stroke-width='.8' stroke-opacity='.8'/>"
)
        .part('ks', 88, 122, "<g stroke='#fbf8f0' stroke-width='.9' stroke-linecap='round' fill='none' opacity='.95'><path d='M88 121 C70 114 54 112 40 114 M88 123 C70 121 54 122 42 126 M88 125 C72 127 58 132 46 138 M90 122 C78 112 66 106 56 104'/></g>")
        ."<path d='M98 98 C94 92 92 88 92 84 M102 97 C100 90 100 86 101 82' stroke='#fbf8f0' stroke-width='.7' fill='none' opacity='.8'/>"
      )."</g>"
    )
  ."</g>";
  return [$defs, $body];
}
