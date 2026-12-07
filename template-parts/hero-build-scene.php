<?php
/** Original vector construction animation; conceptual, not a client drawing. @package Denson_Construction */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="build-scene" id="heroBuildScene">
 <div class="build-scene__top"><span><i></i> <?php esc_html_e( 'THE ART OF BUILDING', 'denson-construction' ); ?></span><span>DETROIT, MI ↗</span></div>
 <svg class="build-scene__drawing" viewBox="0 0 640 560" role="img" aria-labelledby="buildSceneTitle buildSceneDesc">
  <title id="buildSceneTitle"><?php esc_html_e( 'From a first line to a new beginning', 'denson-construction' ); ?></title>
  <desc id="buildSceneDesc"><?php esc_html_e( 'An animated isometric home assembles from architectural lines, structural walls and illuminated windows. Conceptual illustration, not a client project.', 'denson-construction' ); ?></desc>
  <defs>
   <pattern id="buildGrid" width="40" height="40" patternUnits="userSpaceOnUse" patternTransform="matrix(1 .5 -1 .5 320 230)"><path d="M40 0H0V40" fill="none" stroke="#ffffff" stroke-opacity=".1"/></pattern>
   <linearGradient id="buildFront" x2="0" y2="1"><stop stop-color="#f5eef1"/><stop offset="1" stop-color="#c3bbc3"/></linearGradient>
   <linearGradient id="buildSide" x2="1" y2="1"><stop stop-color="#944564"/><stop offset="1" stop-color="#482638"/></linearGradient>
   <linearGradient id="buildGlass" x2="1" y2="1"><stop stop-color="#f0c9a8"/><stop offset="1" stop-color="#ae6c72"/></linearGradient>
  </defs>
  <ellipse cx="330" cy="439" rx="226" ry="58" fill="#000" opacity=".2"/>
  <path d="M0 180H640V560H0Z" fill="url(#buildGrid)"/>
  <g class="build-scene__orbit" fill="none" stroke="#e46a9d" stroke-opacity=".35"><ellipse cx="320" cy="395" rx="275" ry="130" stroke-dasharray="5 9"/></g>
  <g stroke-linejoin="round">
   <path class="build-scene__base" d="M108 381 344 259 561 368 325 493Z" fill="#35333e" stroke="#78707c"/>
   <g class="build-scene__frame" fill="none" stroke="#ddafc5" stroke-width="3">
    <path d="M170 465V257L330 175 505 262V469L330 383Z M330 175V383 M210 237V445 M250 216V424 M290 196V403 M374 197V405 M418 219V427 M462 241V449 M170 327 330 245 505 332 M170 397 330 315 505 402"/>
   </g>
   <g class="build-scene__walls">
    <path d="M170 257 330 175 330 383 170 465Z" fill="url(#buildFront)"/>
    <path d="M330 175 505 262 505 469 330 383Z" fill="url(#buildSide)"/>
    <path d="M170 257 170 465 330 383 505 469 505 262" fill="none" stroke="#eee3eb" stroke-opacity=".4"/>
    <path d="M195 304 239 282 239 352 195 374Z M255 274 302 250 302 321 255 345Z" fill="#222935" stroke="#7f7887" stroke-width="5"/>
    <path class="build-scene__windows" d="M195 304 239 282 239 352 195 374Z M255 274 302 250 302 321 255 345Z" fill="url(#buildGlass)"/>
    <path d="M355 269 476 329 476 418 355 359Z" fill="#1b202a" stroke="#9b6c81" stroke-width="5"/>
    <path class="build-scene__windows" d="M359 274 472 331 472 412 359 356Z" fill="url(#buildGlass)"/>
    <path d="M398 293V376 M438 313V396 M218 293V363 M278 263V333" stroke="#403b49" stroke-width="4"/>
    <path d="M267 384 302 366 302 397 267 415Z" fill="#473b47"/>
   </g>
   <g class="build-scene__roof"><path d="M153 246 330 155 523 251 345 344Z" fill="#e5dde5" stroke="#fff" stroke-opacity=".6"/><path d="M153 246V262L345 358V344Z" fill="#a69ba9"/><path d="M345 344 523 251V267L345 358Z" fill="#706271"/><path d="M208 245 331 183 467 251 345 315Z" fill="#34323f" stroke="#b18b9e"/><path d="M240 246 345 299 M272 230 377 283 M304 214 409 267 M258 270 380 209 M302 292 424 231" stroke="#797282" stroke-width="2"/></g>
   <g class="build-scene__lines" fill="none" stroke="#ff8dbd" stroke-width="1.5"><path pathLength="1" d="M170 465V257L330 175 505 262V469L330 383 170 465 330 547M170 257 345 344 505 262M330 175V383M108 381 344 259 561 368 325 493Z"/></g>
   <g class="build-scene__crane" fill="none" stroke="#e989b1" stroke-width="2"><path d="M107 362V96H474M84 362H132M107 96 183 50 320 96M107 124H334M133 97V124M171 97V124M209 97V124M247 97V124M285 97V124M107 160 130 184 107 208 130 232 107 256 130 280 107 304M130 124V362"/><g class="build-scene__hook"><path d="M420 97V196q0 16 12 10"/><path d="M406 97H433" stroke-width="7"/></g></g>
   <g fill="none" stroke="#c2acbb" stroke-width="1" opacity=".6"><path d="M147 487 319 576M147 478V496M320 559V577M530 280 556 293 556 457M548 289 564 297M548 453 564 461"/></g>
  </g>
  <path class="build-scene__scan" d="M125 310 330 205 545 312 330 420Z" fill="#ff8dbd" fill-opacity=".07" stroke="#ff8dbd" stroke-opacity=".5"/>
  <g class="build-scene__spark" fill="#ff92c1"><circle cx="330" cy="155" r="5"/><circle cx="505" cy="262" r="4"/><circle cx="170" cy="465" r="4"/></g>
 </svg>
 <div class="build-scene__timeline" aria-hidden="true"><span>01 / PLAN</span><span>02 / BUILD</span><span>03 / FINISH</span><div><i></i></div></div>
 <div class="build-scene__note"><span><?php esc_html_e( 'FROM FIRST LINE TO FINISHING TOUCH', 'denson-construction' ); ?></span><span><?php esc_html_e( 'Conceptual illustration', 'denson-construction' ); ?></span></div>
 <div class="build-scene__bottom"><div><strong><?php echo esc_html( dcs_opt( 'hero_badge_num' ) ); ?></strong><span><?php echo esc_html( dcs_opt( 'hero_badge_label' ) ); ?></span></div><button type="button" id="heroBuildToggle" aria-pressed="false"><?php esc_html_e( 'Pause animation', 'denson-construction' ); ?></button></div>
</div>
