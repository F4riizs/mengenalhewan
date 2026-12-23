<?php
/* Hewan air: paus bungkuk dan lumba-lumba hidung botol.
   Tubuh bersegmen berantai: bd (kepala) > s1 > s2 > fl (sirip ekor/fluke), bergelombang naik-turun
   seperti mamalia laut sungguhan (ekor bergerak vertikal, bukan menyamping seperti ikan). */

/* ---------------------------- PAUS (paus bungkuk) ---------------------------- */
function hewan_paus(){
  $defs = grad('wA', [[0, '#1f2c3a'], [.45, '#34495e'], [.62, '#5a7088'], [.72, '#dfe6ea'], [1, '#b9c6ce']], 0, 112, 0, 204, true)
        . grad('wP', [[0, '#eef2f4'], [1, '#aebcc6']], 0, 0, 1, 1)
        . grad('wF', [[0, '#26364a'], [1, '#3e5670']], 0, 0, 1, 0)
        . "<clipPath id='wC§'><path d='M22 150 C24 132 50 118 90 116 C130 114 170 118 210 124 L210 196 C170 200 130 202 96 196 C60 190 30 176 22 160Z'/></clipPath>";
  $tub = ''; foreach ([[40,132],[52,126],[66,121],[82,118],[98,117],[34,142],[46,166],[60,172]] as [$x, $y]) $tub .= "<circle cx='$x' cy='$y' r='2.4'/>";
  $body = "<g data-p='bd' style='transform-origin:200px 160px'>"
    // sirip dada jauh
    .part('fin2', 132, 182, "<path d='M128 180 C150 196 176 214 206 224 C196 228 180 226 166 220 C150 212 136 200 126 188Z' fill='#9aaab6' opacity='.8'/>")
    // rantai segmen tubuh
    .part('s1', 200, 160,
       part('s2', 286, 160,
         part('fl', 348, 161,
            "<path d='M344 155 C358 149 374 135 392 127 C397 133 393 146 385 156 C393 164 397 176 392 185 C374 179 358 169 344 167Z' fill='url(#wF§)'/>"
           ."<path d='M352 160 C366 152 380 142 390 134 M352 162 C366 168 380 176 390 182' stroke='#0f1a26' stroke-opacity='.5' stroke-width='1.2' fill='none'/>"
           ."<path d='M386 156 l6 -3 l-2 6Z' fill='#e2e8ec' opacity='.6'/>")
        .vol('M280 138 C304 143 330 149 354 154 L354 168 C330 172 304 178 280 184Z', 'url(#wA§)', 0, 0)
        ."<path d='M300 146 C318 150 334 154 352 157' stroke='#0f1a26' stroke-opacity='.3' stroke-width='2' fill='none'/>")
      .vol('M194 122 C230 125 262 131 292 139 L292 183 C262 189 230 195 194 198Z', 'url(#wA§)', 0, 0)
      ."<path d='M252 130 C258 122 268 118 276 120 C274 126 272 132 270 134Z' fill='#26364a'/>"
      ."<g fill='#e6ecef' opacity='.35'><ellipse cx='236' cy='150' rx='6' ry='3'/><ellipse cx='256' cy='146' rx='4' ry='2'/><ellipse cx='222' cy='160' rx='3' ry='2'/></g>")
    // kepala & dada
    .vol('M22 150 C24 132 50 118 90 116 C130 114 170 118 210 124 L210 196 C170 200 130 202 96 196 C60 190 30 176 22 160Z', 'url(#wA§)', 0, 0)
    ."<path d='M60 124 C110 116 160 118 205 126' stroke='#8fa6bc' stroke-opacity='.35' stroke-width='5' fill='none' stroke-linecap='round'/>"
    ."<g clip-path='url(#wC§)'>"
      ."<path d='M30 170 C80 186 140 196 212 196 M34 176 C84 192 140 200 212 200 M38 182 C88 196 140 204 212 204 M42 166 C90 180 150 190 212 190 M48 162 C96 174 156 184 212 184' stroke='#7a8a96' stroke-width='1.3' fill='none' opacity='.7'/>"
      ."<g fill='#1a2632' opacity='.75'>$tub</g>"
      ."<g fill='#f2f4f2' opacity='.55'><circle cx='42' cy='170' r='2'/><circle cx='47' cy='174' r='1.6'/><circle cx='52' cy='171' r='1.8'/><circle cx='38' cy='166' r='1.4'/></g>"
    ."</g>"
    ."<path d='M24 158 C46 166 76 172 112 172' stroke='#0f1a26' stroke-width='2' fill='none' stroke-linecap='round'/>"
    .part('jw', 112, 170, "<path d='M28 162 C50 170 80 176 112 174 L112 178 C80 180 50 174 28 164Z' fill='#0f1a26' opacity='.0'/>")
    ."<path d='M118 116 C124 114 130 114 134 116' stroke='#0f1a26' stroke-width='2' stroke-linecap='round'/>"
    .mataR(118, 162, 'M112 162.5 C113.5 159 118 158 122.5 160 C122 164 118 166 114 165Z', 'irisD', 2.6)
    ."<path d='M110 158 C114 155 120 155 125 157' stroke='#0f1a26' stroke-width='1.2' fill='none' opacity='.6'/>"
    // semburan dari lubang napas
    .part('sp', 132, 114, "<g fill='#e6f6ff' opacity='.9'><path d='M132 114 C124 96 126 78 132 62 C138 78 140 96 132 114Z'/><circle cx='120' cy='70' r='7'/><circle cx='144' cy='66' r='8'/><circle cx='132' cy='52' r='7'/><circle cx='110' cy='86' r='5'/><circle cx='154' cy='82' r='5'/><circle cx='126' cy='40' r='4'/><circle cx='140' cy='42' r='5'/></g>")
    // sirip dada panjang (ciri paus bungkuk)
    .part('fin', 124, 180,
       "<path d='M118 176 C140 194 170 216 214 236 C220 240 218 246 210 246 C180 240 148 222 124 198 C116 190 114 182 118 176Z' fill='url(#wP§)'/>"
      ."<path d='M118 176 C140 194 170 216 214 236' stroke='#5a6e80' stroke-width='1.4' fill='none'/>"
      ."<g fill='#56697a' opacity='.6'><circle cx='140' cy='196' r='2'/><circle cx='160' cy='210' r='2.4'/><circle cx='182' cy='222' r='2'/><circle cx='200' cy='232' r='1.8'/></g>"
      ."<path d='M130 192 C150 206 176 222 206 238' stroke='#c2ccd4' stroke-width='1' fill='none'/>")
  ."</g>";
  return [$defs, $body];
}

/* ---------------------------- LUMBA-LUMBA (hidung botol) ---------------------------- */
function hewan_lumba_lumba(){
  $defs = grad('lA', [[0, '#3e5566'], [.42, '#6a8394'], [.6, '#9fb3c0'], [.7, '#e9eef1'], [1, '#d6dfe5']], 0, 118, 0, 184, true)
        . grad('lF', [[0, '#3a5060'], [1, '#56707f']], 0, 0, 1, 0);
  $body = "<g data-p='bd' style='transform-origin:200px 150px'>"
    .part('fin2', 112, 170, "<path d='M110 168 C122 178 134 190 142 204 C132 202 120 192 108 176Z' fill='#4a6272'/>")
    .part('s1', 200, 150,
       part('s2', 296, 151,
         part('fl', 347, 152,
            "<path d='M344 148 C356 142 370 130 388 122 C394 128 390 140 380 150 C390 160 394 172 388 178 C370 170 356 160 344 156Z' fill='url(#lF§)'/>"
           ."<path d='M350 151 C364 144 376 136 386 128 M350 153 C364 160 376 166 386 172' stroke='#1e2e3a' stroke-opacity='.4' stroke-width='1' fill='none'/>")
        .vol('M290 132 C312 137 332 143 352 147 L352 157 C332 159 312 165 290 170Z', 'url(#lA§)', 0, 0))
      .vol('M194 119 C230 119 268 125 300 133 L300 169 C268 175 230 181 194 182Z', 'url(#lA§)', 0, 0)
      // sirip punggung melengkung
      ."<path d='M206 121 C214 110 228 92 252 80 C248 92 246 106 252 124 C238 122 222 121 206 121Z' fill='#3e5566'/>"
      ."<path d='M212 120 C222 108 236 94 250 84' stroke='#8aa2b2' stroke-opacity='.4' stroke-width='1.5' fill='none'/>")
    .vol('M28 156 C34 150 46 148 56 146 C62 132 80 124 104 122 C140 118 172 118 205 120 L205 180 C172 184 136 184 106 178 C84 174 64 168 50 164 C40 162 30 160 28 156Z', 'url(#lA§)', 0, 0)
    ."<path d='M58 146 C70 134 88 128 108 126' stroke='#c8d6de' stroke-opacity='.4' stroke-width='4' fill='none' stroke-linecap='round'/>"
    ."<path d='M76 150 C96 142 120 140 150 146 C130 152 104 156 76 150Z' fill='#3e5566' opacity='.25'/>"
    .part('jw', 62, 160, "<path d='M30 158 C40 162 52 164 64 162 C56 168 44 168 34 164Z' fill='#cfdbe2'/>")
    ."<path d='M29 156.5 C38 159 50 161 62 160.5 C66 160 69 158 70 156' stroke='#1e2e3a' stroke-width='1.6' fill='none' stroke-linecap='round'/>"
    ."<path d='M112 121 C115 119 119 119 121 121' stroke='#1e2e3a' stroke-width='1.8' stroke-linecap='round'/>"
    .mataR(84, 147, 'M78.5 147.5 C80 144 84.5 143 88.5 145 C88 149 84.5 151 80.5 150Z', 'irisD', 2.6)
    ."<path d='M78 144 C82 141 88 141 92 143' stroke='#1e2e3a' stroke-width='1' fill='none' opacity='.6'/>"
    .part('fin', 104, 170,
       "<path d='M100 168 C114 178 128 190 136 206 C138 210 134 212 130 210 C118 202 106 190 98 176Z' fill='url(#lF§)'/>"
      ."<path d='M102 172 C114 182 124 192 132 204' stroke='#8aa2b2' stroke-opacity='.4' stroke-width='1' fill='none'/>")
  ."</g>";
  return [$defs, $body];
}
