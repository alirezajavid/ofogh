<script setup>
defineProps({ level: Number, reaction: String })
</script>
<template>
<svg viewBox="0 0 640 400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="svSky" x2="0" y2="1"><stop stop-color="#6bd7f6"/><stop offset="1" stop-color="#fff4cc"/></linearGradient>
    <linearGradient id="svGrass" x2="0" y2="1"><stop stop-color="#d9ed79"/><stop offset="1" stop-color="#78c770"/></linearGradient>
    <g id="svTree">
      <ellipse rx="39" ry="9" fill="#438956" opacity=".35"/>
      <path d="M0 0V-56" stroke="#975834" stroke-width="14"/>
      <path d="M-34-38Q-54-56-29-79Q-21-115 5-110Q31-108 33-80Q61-33 20-30Q-20-24-34-38" fill="#228566"/>
      <ellipse cy="-76" rx="31" ry="35" fill="#4ab957"/><ellipse cx="-8" cy="-88" rx="20" ry="19" fill="#a2dc4f"/>
      <circle v-for="i in 3" :key="i" :cx="i*19-39" :cy="-49-i%2*20" r="7" fill="#ff5742"/>
    </g>
    <g id="svHome" stroke="#984f32" stroke-width="3" stroke-linejoin="round">
      <ellipse rx="54" ry="10" fill="#7ba647" stroke="none"/>
      <rect x="-41" y="-62" width="82" height="62" rx="6" fill="#ffe4a8"/>
      <path d="M17 0V-60H41V0" fill="#e89c62" stroke="none"/>
      <path d="M-51-53L-30-84H25L50-53Z" fill="#ec7045"/><path d="M-43-64H39" stroke="#ffac59" stroke-width="6"/>
      <path d="M-29 0V-22a12 12 0 0 1 24 0V0" fill="#764234"/>
      <rect x="6" y="-38" width="19" height="18" rx="4" fill="#55cfc1"/>
    </g>
  </defs>
  <rect width="640" height="240" fill="url(#svSky)"/>
  <g transform="translate(508 64)">
    <circle r="49" fill="#ffef93" opacity=".55"/><circle r="37" fill="#ffdc56"/>
    <path d="M-14-6v4M14-6v4M-6 7q6 8 12 0" fill="none" stroke="#9e5429" stroke-width="5" stroke-linecap="round"/>
  </g>
  <path class="cloud" fill="white" opacity=".9" d="M52 67q-20-23 13-27q23-51 57-10q33-7 32 19q36 8 12 18ZM293 89q-15-17 10-22q16-39 49-6q30-2 34 28Z"/>
  <path d="M0 162L82 81L135 132L220 43Q230 34 241 46L359 160L420 92L497 161L600 69L650 126V240H0" fill="#79b8bb"/>
  <path d="M183 82L220 43Q230 34 241 46L281 86L242 73L225 88L211 72Z" fill="#fffdf3"/>
  <path d="M0 152Q130 94 336 164Q489 100 640 129V248H0" fill="#52b885"/>
  <path d="M0 178Q190 121 385 168Q550 136 640 168V400H0" fill="url(#svGrass)"/>
  <path d="M389 155C558 182 594 194 510 262S528 363 626 420" fill="none" stroke="#ffe49c" stroke-width="72"/>
  <path d="M389 155C558 182 594 194 510 262S528 363 626 420" fill="none" stroke="#39c4e7" stroke-width="57"/>
  <path class="water" d="M389 155C558 182 594 194 510 262S528 363 626 420" fill="none" stroke="#9dffff" stroke-width="5" stroke-dasharray="25 48" stroke-linecap="round"/>
  <g v-for="(x,i) in [26,164,293,606,565,608,106,372,239]" :key="x" :transform="'translate('+x+' '+[193,174,159,236,319,360,370,211,361][i]+') scale('+(i%3+3)/6+')'"><use href="#svTree"/></g>
  <path d="M-12 251L7 160L59 102L134 116L183 239Z" fill="#b77955" stroke="#845041" stroke-width="6" stroke-linejoin="round"/>
  <path d="M7 160L59 102L134 116L86 141L48 132Z" fill="#f3bd82"/>
  <path d="M30 245Q36 159 88 159Q131 161 139 242Z" fill="#523542"/>
  <!-- Birds, painted rock, riverbank and animal tracks -->
  <g class="birds" fill="none" stroke="#396076" stroke-width="3" stroke-linecap="round">
    <path d="M377 42q9-2 14 7q4-9 13-7M411 30q6-2 10 5q5-7 11-5M345 30q7-2 10 5q5-7 11-5"/>
  </g>
  <path d="M64 147l6-9 24 6 8-11m-29 9-4 10m18-8 1 10m12-16 9-1m-8-2-4-7m4 7 4-6" fill="none" stroke="#794233" stroke-width="3" stroke-linecap="round"/>
  <g v-for="(x,i) in [17,470,585,556,157,559,329,459,246,625,277,386]" :key="'tuft'+x" :transform="'translate('+x+' '+[268,244,251,340,376,193,263,361,197,288,389,378][i]+')'">
    <path d="M0 0q-15-3-15-13q11 2 15 13q0-17 10-20q2 15-10 20" fill="#339a58"/>
    <circle v-if="i%2" cy="-12" r="6" fill="#ff7c89"/><circle v-if="i%2" cy="-12" r="2.8" fill="#ffeb84"/>
  </g>
  <g v-for="x in [464,567]" :key="x" :transform="'translate('+x+' '+(x===464?269:293)+')'">
    <path d="M0 0l-4-35M5 0l6-28" stroke="#528c40" stroke-width="4"/>
    <path d="M-4-29l-2-12M10-25l2-10" stroke="#9e5533" stroke-width="7" stroke-linecap="round"/>
    <ellipse rx="15" ry="7" fill="#75888a"/><ellipse cx="-4" cy="-3" rx="9" ry="4" fill="#b0bdb4"/>
  </g>
  <g transform="translate(497 309) rotate(68)">
    <g class="fish"><path d="M-13 0q14-18 29 0q-14 16-29 0l-10 7V-7Z" fill="#ff974b"/><circle cx="8" cy="-2" r="2" fill="#453031"/></g>
  </g>
  <g v-if="level<7" transform="translate(291 207)">
    <ellipse cy="28" rx="43" ry="8" fill="#6fb951"/>
    <g stroke="#854930" fill="none" stroke-width="6" stroke-linecap="round">
      <path d="M-23 27l5-25M20 27L16 0M-8 27V0M31 27L22 0"/>
      <path d="M-20-45l-15-20m8 10-11-2M-14-46l10-17m-4 7 9-3" stroke-width="4"/>
    </g>
    <path d="M22-12q16-14 15-5l-7 14" fill="#fff4dd"/>
    <ellipse rx="33" ry="18" fill="#c77c42"/>
    <path d="M-27 4L-32-37L-14-37L-7 9" fill="#c77c42"/>
    <path d="M-30-37q-26-19-24-3l19 11M-15-40q23-18 19-1l-14 14" fill="#ae613c"/>
    <ellipse cx="-25" cy="-30" rx="19" ry="20" fill="#e69a54"/>
    <ellipse cx="-38" cy="-21" rx="14" ry="10" fill="#ffdd9e"/>
    <circle cx="-49" cy="-24" r="5" fill="#492d31"/><circle cx="-28" cy="-33" r="4" fill="#352836"/>
    <path d="M-2-6h1m11 5h1m6-7h1" stroke="#ffe8b1" stroke-linecap="round" stroke-width="6"/>
  </g>
  <g v-if="level<5" fill="#a88e53">
    <path v-for="i in 5" :key="i" :transform="'translate('+(219+i*21)+' '+(348-i*17+i%2*9)+') rotate(35)'" d="M-2 0q-10-2-2-11ZM2 0q10-2 2-11Z"/>
  </g>
  <g v-if="level>=1" class="pop">
    <path d="M157 239h51l-9 24h-33Z" fill="#b76631"/>
    <circle v-for="i in 5" :key="i" :cx="156+i*9" :cy="235-i%2*6" r="7" fill="#ef4740"/>
  </g>
  <g v-if="level>=2" transform="translate(153 293) rotate(26)">
    <g class="pop" stroke-linejoin="round">
      <path d="M0 25V-35" stroke="#824226" stroke-width="10" stroke-linecap="round"/>
      <path d="M-25-35L10-31L13-15L-25-10Q-33-22-25-35Z" fill="#687888" stroke="#414555" stroke-width="3"/>
      <path d="M-25-33L-17-20L-25-12Q-31-22-25-33" fill="#cce4dd"/>
      <path d="M-6-32L5-15M5-32L-6-14" stroke="#fdd799" stroke-width="4"/>
    </g>
  </g>
  <g v-if="level>=3" transform="translate(124 237)">
    <path d="M-27 4L24-4M25 5L-23-4" stroke="#83482f" stroke-width="9" stroke-linecap="round"/>
    <path class="flame" d="M0 0Q-30-5-13-34L-10-19Q3-38-2-53Q37-8 0 0" fill="#ff6a30"/>
    <path d="M0 0Q-14-4 3-27Q16-5 0 0" fill="#ffdf4a"/>
  </g>
  <g v-if="level>=12" class="pop" fill="#f1b265" stroke="#ac613e" stroke-width="4">
    <path d="M183 157V101H450V157Z"/>
    <path v-for="x in [182,292,402]" :key="x" :transform="'translate('+x+' 0)'" d="M0 154V72H12V84H21V72H32V84H41V72H53V154Z"/>
    <path d="M319 72V24l48 12-48 13" fill="#ef4355"/>
    <path d="M311 129v-19h16v19Z" fill="#754034"/>
  </g>
  <g v-for="([x,y,s],i) in [[392,191,.84],[221,200,.8],[308,183,.72],[273,242,.8],[440,229,.75]]" :key="x" :transform="'translate('+x+' '+y+') scale('+s+')'">
    <use v-if="level>=[6,7,7,9,12][i]" class="pop" href="#svHome"/>
  </g>
  <g v-if="level>=8" transform="translate(358 214)" stroke-linejoin="round">
    <g class="pop">
      <ellipse cy="35" rx="57" ry="8" fill="#699b43"/>
      <rect x="-48" y="-25" width="96" height="57" rx="4" fill="#59372e" stroke="#8e5029" stroke-width="7"/>
      <path d="M-59-19L-40-48H40L59-19Z" fill="#f3b537" stroke="#965127" stroke-width="4"/>
      <path v-for="i in 9" :key="i" :d="'M'+((i-5)*10)+' -43l'+(i-5)*2+' 21'" stroke="#ffdf77" stroke-width="5"/>
      <g v-for="x in [-21,21]" :key="x" :transform="'translate('+x+' 0)'">
        <path d="M-17 4Q0-17 17 4" fill="#ffda59"/>
        <path d="M0 5V-15M0-4L-8-10M0-8L8-14" stroke="#ffdd57" stroke-width="5" stroke-linecap="round"/>
        <path d="M-19 4H19L14 27H-14Z" fill="#ce773a" stroke="#ffca71" stroke-width="3"/>
        <path d="M-16 12H16M-14 19H14" stroke="#ffdb8d" stroke-width="3"/>
      </g>
    </g>
  </g>
  <g v-if="level>=5" class="pop">
    <path d="M196 268H385L426 341H164Z" fill="#be743a" stroke="#ebaa5a" stroke-width="9" stroke-linejoin="round"/>
    <g v-for="n in 24" :key="n" :transform="'translate('+(199+(n-1)%8*26)+' '+(280+Math.floor((n-1)/8)*24)+')'">
      <path d="M0 0V-24M0-8L-8-16M0-14L8-21" stroke-width="6" stroke-linecap="round" :stroke="level>=8?'#ffe15a':'#9fe550'"/>
    </g>
  </g>
  <g v-if="level>=4" transform="translate(192 346)">
    <path d="M-18 17v16M15 17v16" stroke="#603a37" stroke-width="8" stroke-linecap="round"/>
    <ellipse rx="35" ry="24" fill="#fff5df"/><ellipse cx="26" cy="-6" rx="18" ry="20" fill="#6d4543"/>
    <circle cx="31" cy="-10" r="4" fill="white"/><ellipse cx="14" cy="-24" rx="13" ry="6" fill="#704032"/>
  </g>
  <g v-if="level>=11" transform="translate(411 324)">
    <path d="M-47 0V-81H47V0" stroke="#884a37" fill="none" stroke-width="8"/>
    <rect x="-58" y="-25" width="116" height="36" rx="6" fill="#b16441"/>
    <path v-for="i in 5" :key="i" :transform="'translate('+(i*24-84)+' 0)'" d="M0-86h24v25a12 12 0 0 1-24 0Z" :fill="i%2?'#f05056':'#fff3cf'"/>
    <path v-for="x in [-30,0,30]" :key="x" :transform="'translate('+x+' -22)'" d="M-8 0Q-19-11-6-19L-9-26H9L6-19Q19-11 8 0Z" fill="#ffab61" stroke="#974835" stroke-width="2"/>
  </g>
  <g v-if="level>=10" transform="translate(299 358)">
    <g class="cart" stroke="#774431" stroke-width="4" stroke-linejoin="round">
      <path d="M-68 3L-108-7" stroke-width="8" stroke-linecap="round"/>
      <path v-for="x in [-39,0,39]" :key="x" :transform="'translate('+x+' -12)'" d="M-18 0Q-25-24-6-30L-11-38H10L6-30Q25-20 18 0Z" fill="#ffda79"/>
      <path d="M-73-21H73L60 8H-60Z" fill="#c17438"/>
      <path d="M-66-11H67" stroke="#ffb060"/>
      <g v-for="x in [-38,38]" :key="x" :transform="'translate('+x+' 10)'">
        <g class="wheel">
          <circle r="21" fill="#ffcd80" stroke-width="6"/>
          <path d="M-19 0H19M0-19V19M-13-13L13 13M13-13L-13 13"/>
          <circle r="6" fill="#e7a656"/>
        </g>
      </g>
    </g>
  </g>
  <g v-if="reaction==='scared'" class="storm">
    <rect width="640" height="400" fill="#252350" opacity=".29"/>
    <path d="M56 100C12 98 18 45 63 50C70 3 142 6 147 47C199 32 217 98 171 100Z" fill="#54577f" stroke="#babee2" stroke-width="5"/>
    <path class="bolt" d="M115 73L70 139H99L78 189L151 114H119L148 73Z" fill="#ffdb4d" stroke="#fff9cd" stroke-width="6" stroke-linejoin="round"/>
  </g>
  <!-- Child guide -->
  <g transform="translate(78 327)" stroke-linecap="round">
    <ellipse cy="53" rx="52" ry="10" fill="#529456"/>
    <g :class="{jump:reaction==='joy', tremble:reaction==='scared'}">
    <g v-if="reaction==='joy'" fill="#ffdf32" stroke="#fff8d2" stroke-width="3">
      <path v-for="(pos,i) in ['-49 -96','11 -111','56 -70']" :key="i" :transform="'translate('+pos+')'" d="M0-15L5-5L16-4L8 4L10 15L0 10L-10 15L-8 4L-16-4L-5-5Z"/>
    </g>
    <path :d="reaction==='joy' ? 'M-28 44L-15 25M27 44L16 25' : 'M-15 48V25M16 48V25'" stroke="#713e36" stroke-width="15"/>
    <g v-if="level<6">
      <path d="M-24-9L-38 39L-23 34L-13 43L-1 35L10 43L20 34L35 39L24-9Z" fill="#e39744" stroke="#783e27" stroke-width="4"/>
      <path d="M-24-6L23 22M-23 22L22-6" stroke="#76422a" stroke-width="6"/>
      <path d="M-24 0Q-18 15-11 6Q-2 23 5 8Q18 14 24 0" fill="#ffe5ab"/>
      <path d="M-24 27l4-3m11 5 3-4m14 4 3-2m10-2 3 3" stroke="#7e4627" stroke-width="6"/>
    </g>
    <path v-else d="M-21-8L-34 36H34L20-8Z" fill="#ee5066" stroke="#913946" stroke-width="4"/>
    <path v-if="reaction!=='scared'" :d="reaction==='joy' ? 'M-23 4L-54-29M23 4L54-29' : 'M-23 3L-41 22M22 6L46-9'" stroke="#ffb57b" stroke-width="13"/>
    <circle cy="-38" r="46" fill="#542f38"/><circle cx="-38" cy="-69" r="19" fill="#542f38"/>
    <ellipse cy="-30" rx="39" ry="34" fill="#ffbf89"/>
    <path d="M-41-42Q-28-97 38-59L42-37Q21-41 9-57Q-5-39-41-42" fill="#542f38"/>
    <path d="M-37-65Q0-91 35-64" :stroke="level<6?'#bc6c36':'#19c9bb'" stroke-width="9" fill="none"/>
    <g v-if="level<6" transform="translate(-32 -68) rotate(-35)" fill="#fff2cb">
      <rect x="-12" y="-3" width="24" height="6"/>
      <g v-for="x in [-11,11]" :key="x"><circle :cx="x" cy="-3" r="4"/><circle :cx="x" cy="3" r="4"/></g>
    </g>
    <g v-if="reaction==='joy'">
      <path d="M-24-28q8-15 16 0M8-28q8-15 16 0" fill="none" stroke="#402a31" stroke-width="5"/>
      <path d="M-12-17H12Q0 6-12-17" fill="#a02a48"/>
    </g>
    <g v-else-if="reaction==='scared'">
      <g v-for="x in [-16,16]" :key="x">
        <ellipse :cx="x" cy="-31" rx="10" ry="12" fill="white"/>
        <circle :cx="x" cy="-33" r="5" fill="#402a31"/>
      </g>
      <ellipse cy="-13" rx="6" ry="7" fill="#64273c"/>
      <path d="M-33-52l-6 7M-2-45l-8 4M2-45l8 4" stroke="#402a31" stroke-width="3"/>
      <path d="M38-52Q20-28 39-30Q54-30 38-52" fill="#70dafa" stroke="white" stroke-width="2"/>
      <path d="M-25 6L-32-14M25 6L32-14" stroke="#ffb57b" stroke-width="13"/>
    </g>
    <g v-else>
    <g class="blink" fill="#402a31"><ellipse v-for="x in [-16,16]" :key="x" :cx="x" cy="-30" rx="5" ry="8"/></g>
    <path d="M-8-16q8 11 16 0" fill="none" stroke="#942e36" stroke-width="4"/>
    </g>
    <path d="M-28-19h4M24-19h4" stroke="#f88471" stroke-width="6"/>
    </g>
  </g>
</svg>
</template>
<style scoped>
svg{width:100%;display:block;overflow:hidden}
.jump{animation:hop 1s ease-in-out;transform-origin:0 50px}
@keyframes hop{
  12%{transform:scale(1.09,.86)}
  38%{transform:translateY(-65px) rotate(-6deg)}
  62%{transform:scale(1.08,.88)}
  79%{transform:translateY(-28px) rotate(5deg)}
  94%{transform:scale(1.03,.96)}
}
.tremble{animation:shake .16s ease-in-out .1s 5}
@keyframes shake{25%{transform:translate(-5px,3px) rotate(-3deg)}75%{transform:translate(5px,3px) rotate(3deg)}}
.storm{animation:clearStorm 1s ease-out both}
@keyframes clearStorm{0%,55%{opacity:1}100%{opacity:0}}
.bolt{animation:strike .65s ease-out both}
@keyframes strike{0%{opacity:0}15%,60%{opacity:1}100%{opacity:0}}
.birds{animation:drift 6s ease-in-out infinite alternate}
.fish{animation:swim 3s ease-in-out infinite alternate}
.cart{animation:roll 1.6s ease-out}
.wheel{animation:spin 1.6s ease-out}
@keyframes swim{to{transform:translateX(-17px)}}
@keyframes roll{from{transform:translateX(132px)}}
@keyframes spin{from{transform:rotate(360deg)}}
.cloud{animation:drift 9s ease-in-out infinite alternate}
.water{animation:flow 3s linear infinite}
.flame,.pop,.blink{transform-box:fill-box;transform-origin:center}
.flame{animation:flicker .38s infinite alternate;transform-origin:bottom}
.pop{animation:grow .55s ease-out}
.blink{animation:blink 4s infinite}
@keyframes blink{0%,94%,100%{transform:scaleY(1)}97%{transform:scaleY(.05)}}
@keyframes grow{from{transform:scale(.3)}70%{transform:scale(1.12)}}
@keyframes flicker{to{transform:scale(.86,1.15)}}
@keyframes flow{to{stroke-dashoffset:-73}}
@keyframes drift{to{transform:translateX(40px)}}
@media(prefers-reduced-motion:reduce){svg *{animation:none!important}}
</style>
