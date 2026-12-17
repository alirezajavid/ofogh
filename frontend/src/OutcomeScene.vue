<script setup>
defineProps({ scene: String, caption: String })
</script>
<template>
<svg viewBox="0 0 640 400" role="img" :aria-label="caption" :data-scene="scene"
     stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="storySky" x2="0" y2="1">
      <stop stop-color="#6fd1ed"/><stop offset="1" stop-color="#fff7cf"/>
    </linearGradient>
    <g id="home">
      <rect x="-65" y="-92" width="130" height="92" rx="8" fill="#ffdb9a" stroke="#ad653d" stroke-width="5"/>
      <path d="M-78-84L-48-135H49L78-84Z" fill="#ed754a" stroke="#ad5031" stroke-width="5"/>
      <path d="M-63-99H63" stroke="#ffb965" stroke-width="10"/>
      <path d="M-44 0V-39a20 20 0 0 1 40 0V0" fill="#784336"/>
      <rect x="14" y="-61" width="33" height="31" rx="4" fill="#59cad4" stroke="#925034" stroke-width="5"/>
    </g>
    <g id="kid">
      <path d="M-10-44L-21-5M9-42L22-5" stroke="#593336" stroke-width="13"/>
      <path d="M-20-85L-30-29H30L21-85Z" fill="currentColor" stroke="#553540" stroke-width="4"/>
      <path d="M-21-49H23" stroke="#ffd65d" stroke-width="9"/>
      <circle cy="-111" r="44" fill="#522e3a"/>
      <ellipse cx="4" cy="-105" rx="38" ry="36" fill="#ffc28a"/>
      <path d="M-38-101Q-43-151 0-151Q40-151 43-116Q12-124 6-135Q-2-110-38-101" fill="#522e3a"/>
      <path d="M-32-137Q-2-159 30-140" stroke="currentColor" stroke-width="10" fill="none"/>
      <path d="M-7-107v6M22-107v6" stroke="#442c35" stroke-width="8"/>
      <path v-if="$slots.default" d="M-1-91q10 15 20 0" stroke="#803e30" stroke-width="4" fill="none"/>
      <path v-else d="M2-84q7-10 15 0M-16-114l9-5M29-114l-8-5" stroke="#803e30" stroke-width="4" fill="none"/>
      <circle cx="-19" cy="-94" r="5" fill="#f5896d"/>
    </g>
    <g id="helper">
      <use href="#kid"/>
      <path d="M-18-70l-19 20M20-69l23 18" stroke="#ec9a67" stroke-width="13"/>
    </g>
    <g id="basket" stroke="#99542b" stroke-width="5">
      <path d="M-56-55L-42 0H42L56-55Z" fill="#ec9943"/>
      <path d="M-45-38H45M-42-20H42M-26-52L-20-2M0-51V-3M26-52L20-2" stroke="#ffcf77"/>
      <rect x="-60" y="-64" width="120" height="15" rx="6" fill="#f4be65"/>
    </g>
    <g id="grain">
      <ellipse v-for="i in 28" :key="i" :cx="(i*41)%88-44" :cy="-61-(i*7)%28" rx="8" ry="6" fill="#ffdb52" stroke="#c88721" stroke-width="2"/>
    </g>
    <g id="crop" fill="#42944e" stroke="#2c7948" stroke-width="3">
      <path d="M0 0V-70" stroke-width="7"/>
      <path d="M0-24Q-36-16-37-52Q-4-55 0-24M0-38Q4-72 34-65Q36-32 0-38"/>
      <path d="M0-77v-30M-10-97L0-87L11-97M-10-83L0-73L11-83" fill="none" stroke="#ffbe30" stroke-width="10"/>
    </g>
    <g id="jar" stroke="#914832" stroke-width="5">
      <path d="M-26 0Q-63-49-23-74L-27-94H27L23-74Q63-49 26 0Z" fill="#df754d"/>
      <path d="M-37-49L-20-35L0-49L20-35L37-49" fill="none" stroke="#ffdb83" stroke-width="9"/>
      <ellipse cy="-94" rx="29" ry="7" fill="#70392d"/>
    </g>
    <g id="axe">
      <path d="M0 0L0-93" stroke="#7b492a" stroke-width="13"/>
      <path d="M-41-105L14-96L13-70L-41-62Q-54-85-41-105" stroke="#454859" stroke-width="5" fill="#8b9fad"/>
      <path d="M-10-95L10-70M-9-72L9-95" stroke="#ffd882" stroke-width="5"/>
    </g>
    <g id="sheep">
      <path d="M-24-36V0M25-35V0" stroke="#653e3e" stroke-width="10"/>
      <ellipse cy="-44" rx="51" ry="37" fill="#fffaf0" stroke="#d4b68c" stroke-width="4"/>
      <ellipse cx="45" cy="-51" rx="24" ry="27" fill="#724647"/>
      <ellipse cx="27" cy="-74" rx="17" ry="8" fill="#724647"/>
      <circle cx="51" cy="-57" r="5" fill="#fff"/>
    </g>
    <g id="trouble" stroke="#fff4cc" stroke-width="6">
      <path d="M0 0V-23M15 5l13-18M-15 5l-13-18"/>
    </g>
    <g id="water">
      <path d="M-10 0Q30-19 80 0T170 0T260 0T350 0T440 0T530 0T620 0T710 0V260H-10Z" fill="#32b5e3" stroke="#c2fbff" stroke-width="7"/>
      <path class="stream" d="M-90 42H710M-60 93H690M-90 142H710" stroke="#adf1ff" stroke-width="8" stroke-dasharray="54 47"/>
    </g>
    <g id="hills">
      <path d="M-20 247L185 68L309 187L429 49L660 246Z" fill="#7694a7"/>
      <path d="M122 123L185 68L240 121L194 109L168 129L153 110ZM360 128L429 49L511 119L454 108L425 127L399 101Z" fill="#fffdf3"/>
    </g>
  </defs>
  <rect width="640" height="400" fill="url(#storySky)"/>
  <g :class="{sunset:['stored','far-field','bread'].includes(scene)}">
    <circle cx="529" cy="69" r="54" fill="#fff3ac"/><circle cx="529" cy="69" r="42" fill="#ffcf49"/>
  </g>
  <path class="cloud" d="M34 92Q4 59 50 53Q77 1 118 37Q153 30 157 64Q205 65 178 92Z" fill="#fff"/>
  <use href="#hills"/>
  <path d="M0 179Q80 136 304 195Q495 127 640 180V400H0" fill="#63b486"/>
  <path d="M0 212Q200 148 443 207Q540 180 640 205V400H0" fill="#b9dd73"/>
  <path d="M0 308Q329 260 640 307V397H0" fill="#edc184"/>
  <path d="M10 348H164M250 370H350M430 340H610" stroke="#d3a168" stroke-width="9"/>

  <slot v-if="$slots.default"/>
  <!-- Heavy cart and two helpers -->
  <g v-else-if="scene==='square-cart' || scene==='brick-cart'">
    <path d="M55 316H589" stroke="#b18651" stroke-width="9"/>
    <g class="strain">
      <g v-for="(x,i) in [70,166]" :key="x" :transform="'translate('+x+' 314)'">
        <g transform="skewX(-11)">
          <use href="#kid" :color="i?'#dd585a':'#148888'"/>
          <path d="M-9-70L60-79M20-55L61-59" stroke="#f3a66f" stroke-width="14"/>
          <path d="M-39-114Q-60-91-39-88Q-25-91-39-114" fill="#4fcafa" stroke="#fff" stroke-width="3"/>
        </g>
      </g>
      <g transform="translate(397 252)">
        <use v-for="x in [-97,0,97]" :key="x" href="#grain" :x="x" y="-52"/>
        <use v-for="x in [-97,0,97]" :key="x" href="#basket" :x="x" y="-52"/>
        <path d="M-154-74H157L144-2H-146Z" fill="#b46538" stroke="#763c24" stroke-width="7"/>
        <path d="M-140-51H145M-136-25H140" stroke="#ed9d52" stroke-width="10"/>
        <path d="M-155-102V0" stroke="#6b3f2a" stroke-width="11"/>
        <g v-for="x in [-90,90]" :key="x" :transform="'translate('+x+' 28)'">
          <g v-if="scene==='square-cart'" class="jam">
            <rect x="-34" y="-34" width="68" height="68" rx="2" fill="#f7bf62" stroke="#823e24" stroke-width="7"/>
            <path d="M-29-14H29M-29 14H29" stroke="#bb6c30" stroke-width="4"/>
            <circle r="10" fill="#743f30"/>
          </g>
          <g v-else fill="#d95a39" stroke="#8f442b" stroke-width="5">
            <rect x="-41" y="-30" width="82" height="30"/><rect x="-46" width="92" height="31"/>
          </g>
        </g>
      </g>
    </g>
    <g class="puff" fill="#fff0b8"><circle cx="259" cy="307" r="12"/><circle cx="236" cy="313" r="7"/><circle cx="439" cy="314" r="13"/></g>
    <use class="pulse" href="#trouble" x="555" y="286"/>
  </g>

  <g v-else-if="scene==='sandbank' || scene==='flood'">
    <use href="#water" y="235"/>
    <ellipse cx="315" cy="295" rx="204" ry="56" fill="#ffda91"/>
    <use v-if="scene==='flood'" href="#home" transform="translate(316 295) scale(1.42)"/>
    <g v-else>
      <path d="M169 306L236 255H438L477 307Z" stroke="#8f4934" stroke-width="6" fill="#f79e54"/>
      <rect x="350" y="245" width="79" height="34" rx="15" fill="#fff3df"/>
      <use href="#helper" color="#e25462" x="272" y="267"/>
    </g>
    <g class="rise"><use href="#water" y="257"/></g>
  </g>
  <g v-else-if="scene==='bare-peak'">
    <path d="M-20 400L236 185H382L670 400" fill="#7b809b"/>
    <path d="M151 256L236 185H382L478 250L366 232L312 262L264 223Z" fill="white"/>
    <g class="shiver"><use href="#helper" x="307" y="200" color="#e15569"/></g>
    <path class="wind" d="M110 100H264Q305 90 272 63M47 140H187M364 116H519Q554 115 533 98" fill="none" stroke="white" stroke-width="8"/>
  </g>

  <g v-else-if="scene==='blunt' || scene==='wicker'">
    <use href="#helper" x="112" y="310" color="#eb6161"/>
    <path d="M196 297L529 275M419 281L508 231" stroke="#7c4428" stroke-width="34"/>
    <path d="M201 290L518 269" stroke="#c17c40" stroke-width="9"/>
    <g transform="translate(354 270)">
      <g v-if="scene==='blunt'" class="knock"><path d="M0 0L-75-139" stroke="#743e25" stroke-width="27"/><path d="M0-7L-70-139" stroke="#e39451" stroke-width="12"/></g>
      <g v-else class="snag"><use href="#basket" transform="rotate(18) scale(1.4)"/></g>
      <use href="#trouble" class="pulse" x="47" y="-25"/>
    </g>
  </g>
  <g v-else-if="scene==='dry' || scene==='scorch'">
    <path d="M75 310H560L526 375H113Z" fill="#ae633a"/>
    <g v-if="scene==='dry'" transform="translate(437 310)">
      <g class="wilt"><use href="#crop" transform="scale(1.5)"/></g>
      <path class="appear" d="M-25 3l-43 15 13 13-27 21M20 6l30 19-9 18" fill="none" stroke="#632d28" stroke-width="8"/>
    </g>
    <g :transform="scene==='dry'?'translate(222 303)':'translate(320 304)'">
      <path d="M-72-9L72 4M-72 4L72-9" stroke="#653928" stroke-width="20"/>
      <g class="fire">
        <path d="M0 0Q-94 1-49-91L-27-56Q-4-89-11-151Q95-48 38-9Z" fill="#ef552e"/>
        <path d="M0 0Q-47-10-12-47L-5-27L13-73Q49-4 0 0" fill="#ffda40"/>
      </g>
      <g v-if="scene==='scorch'">
        <rect x="-112" y="-107" width="224" height="19" rx="8" fill="#574044"/>
        <ellipse v-for="i in 6" :key="i" class="burn" :cx="i*33-116" cy="-119" rx="15" ry="10"/>
        <g class="smoke" fill="#786466"><circle cy="-163" r="20"/><circle cx="-24" cy="-191" r="24"/></g>
      </g>
    </g>
  </g>
  <g v-else-if="scene==='hunt' || scene==='herd'">
    <use href="#home" x="85" y="214"/>
    <g :class="scene==='hunt'?'flee':'migrate'">
      <use v-for="i in (scene==='hunt'?1:3)" :key="i" href="#sheep" :x="177+i*106" :y="247+i%2*34"/>
    </g>
    <g :class="scene==='hunt'?'chase':'follow'">
      <use href="#helper" color="#268885" x="172" y="315"/>
      <path v-if="scene==='hunt'" d="M233 164Q301 219 233 268Z" stroke="#885432" stroke-width="7" fill="none"/>
      <use v-else href="#basket" transform="translate(130 272) scale(.66)"/>
    </g>
    <g transform="translate(83 343)">
      <path d="M-44-51H44L32 0H-32Z" fill="#b46b33" stroke="#763d31" stroke-width="4"/>
      <ellipse cy="-51" rx="44" ry="12" fill="#58382d" stroke="#ffcd84" stroke-width="6"/>
      <use class="pulse" href="#trouble" y="-77"/>
    </g>
  </g>
  <g v-else-if="['flour','stored','wet-grain','bread'].includes(scene)">
    <path d="M80 306L133 236H527L574 306Z" fill="#b37449"/>
    <g v-if="scene==='flour'">
      <ellipse cx="227" cy="292" rx="124" ry="35" fill="#767280"/>
      <use href="#grain" x="224" y="332" class="vanish"/>
      <g class="grind"><ellipse cx="222" cy="238" rx="85" ry="38" fill="#9799a5" stroke="#605b67" stroke-width="7"/></g>
      <path class="appear" d="M337 317Q381 294 425 236Q449 206 480 252L559 317Z" fill="#fff9df" stroke="#cead74" stroke-width="6"/>
    </g>
    <g v-else-if="scene==='bread'">
      <use href="#basket" x="324" y="314" transform="translate(-65 -64) scale(1.2)"/>
      <g v-for="i in 3" :key="i" :style="{animationDelay:(i*.68)+'s'}" class="eaten">
        <ellipse cx="325" :cy="235-i*32" rx="88" ry="21" fill="#ffc365" stroke="#ad5e2a" stroke-width="6"/>
        <path :d="'M283 '+(226-i*32)+'l12 16m24-16 12 16m24-16 12 16'" stroke="#c57a37" stroke-width="6"/>
      </g>
      <g class="winter"><rect width="640" height="400" fill="#acdaff" opacity=".35"/>
        <circle v-for="i in 45" :key="i" :cx="(83*i)%640" :cy="(i*53)%384" r="6" fill="white"/>
      </g>
    </g>
    <g v-else-if="scene==='stored'">
      <use href="#grain" transform="translate(167 297) scale(1.45)"/><use href="#basket" transform="translate(167 297) scale(1.45)"/>
      <path d="M300 298L332 228H516L574 298Z" fill="#874928"/>
      <path d="M340 291l19-56m64 56v-56m85 56-20-56" stroke="#bf7640" stroke-width="9"/>
      <use class="pulse" href="#trouble" x="428" y="210"/>
    </g>
    <g v-else>
      <ellipse class="puddle" cx="320" cy="293" rx="154" ry="30" fill="#62bee0"/>
      <use v-for="x in [227,320,413]" :key="x" href="#grain" :x="x" y="340"/>
      <path d="M128 113Q63 44 175 51Q210-14 297 44Q374-15 445 60Q557 51 515 113Z" fill="#637592"/>
      <g class="rain"><path v-for="i in 34" :key="i" :d="'M'+(141+i*59%370)+' '+(102+(i*i*13+i*23)%143)+'l-8 22'" stroke="#4387c3" stroke-width="6"/></g>
    </g>
  </g>
  <g v-else-if="['far-field','moving','apart'].includes(scene)">
    <use href="#home" x="82" y="207"/>
    <path d="M88 225Q379 186 493 293" stroke="#ffdfaa" stroke-width="33" fill="none"/>
    <path d="M88 225Q379 186 493 293" stroke="#965429" stroke-width="5" stroke-dasharray="7 18" fill="none"/>
    <g v-if="scene==='apart'">
      <use href="#home" x="551" y="199"/>
      <use href="#helper" x="445" y="311" color="#ec6168"/>
      <path class="call" d="M393 202q-19-23 0-48m-22 60q-32-37 0-72m-26 83q-43-48 0-94" stroke="#fff4af" stroke-width="7" fill="none"/>
      <use v-for="x in [155,242,331]" :key="x" href="#grain" :x="x" y="384"/>
      <use href="#basket" x="527" y="349"/>
    </g>
    <g v-else>
      <path v-if="scene==='far-field'" d="M124 230L250 71L366 230Z" fill="#778b99"/>
      <g :class="scene==='moving'?'leave':'journey'">
        <use href="#helper" color="#c7405a" x="214" y="302"/>
        <use v-if="scene==='moving'" href="#basket" x="264" y="262"/>
        <use v-else href="#jar" transform="translate(251 290) scale(.57)"/>
      </g>
      <g v-for="x in [409,478,545]" :key="x" :transform="'translate('+x+' 322)'">
        <g class="wilt"><use href="#crop"/></g>
      </g>
    </g>
  </g>
  <g v-else-if="scene==='farmers' || scene==='makers'">
    <g v-for="(x,i) in [93,225,357]" :key="x" :transform="'translate('+x+' 302)'">
      <use href="#helper" :color="['#cd5064','#0a8483','#8554bc'][i]"/>
      <g class="work"><use :href="scene==='farmers'?'#crop':'#axe'" transform="translate(54 -3) scale(.72)"/></g>
    </g>
    <g v-if="scene==='farmers'">
      <g class="tip"><use href="#jar" x="505" y="299"/></g>
      <path class="appear" d="M513 211l11 30-7 12 21 27" stroke="#6b342f" stroke-width="7" fill="none"/>
    </g>
    <g v-else>
      <use href="#basket" x="521" y="302"/>
      <use class="pulse" href="#trouble" x="521" y="202"/>
    </g>
  </g>
  <g v-else-if="scene==='handle' || scene==='shards'">
    <use href="#helper" transform="translate(99 325) scale(1.36)" color="#e65168"/>
    <g class="refuse"><use href="#helper" transform="translate(524 309) scale(1.35)" color="#138687"/></g>
    <use href="#jar" x="435" y="349"/>
    <g transform="translate(457 72)">
      <circle cx="23" cy="74" r="10" fill="white"/>
      <ellipse rx="87" ry="61" fill="white"/>
      <use href="#grain" y="51"/><use href="#basket" y="51"/>
    </g>
    <g class="offer">
      <g v-if="scene==='handle'" transform="translate(229 242) rotate(32)">
        <path d="M0-58V58" stroke="#8c4629" stroke-width="27"/><path d="M-4-56V56" stroke="#dd9241" stroke-width="11"/>
      </g>
      <g v-else transform="translate(227 270)">
        <use href="#jar"/>
        <path d="M-18-91L6-56L-5-36L20-10" fill="none" stroke="#682d22" stroke-width="6"/>
        <path class="leak" d="M18-12Q50 2 44 55" stroke="#43bdee" stroke-width="9" stroke-dasharray="10 13" fill="none"/>
      </g>
    </g>
  </g>
  <g v-else-if="scene==='one-bank' || scene==='dam'">
    <use href="#home" x="98" y="246"/><use href="#home" x="544" y="246"/>
    <path d="M-10 66H650" stroke="#288ed3" stroke-width="65"/>
    <path class="stream" d="M-60 66H750" stroke="#bceffb" stroke-width="9" stroke-dasharray="53 48"/>
    <path d="M320 77V186L196 341M320 186L444 341" fill="none" stroke="#8f6044" stroke-width="53"/>
    <path :d="scene==='dam'?'M320 72V135':'M320 72V186L196 341'" fill="none" stroke="#35bcea" stroke-width="44"/>
    <path class="channel" :d="scene==='dam'?'M320 72V135':'M320 72V186L196 341'" fill="none" stroke="#c9fcff" stroke-width="8" stroke-dasharray="23 27"/>
    <g :transform="scene==='dam'?'translate(320 133)':'translate(371 247) rotate(-35)'">
      <g class="snag"><rect v-for="i in 3" :key="i" x="-54" :y="-49+i*17" width="108" height="17" rx="4" fill="#d77640" stroke="#7f422e" stroke-width="4"/></g>
    </g>
    <g v-for="x in [55,124,505,575]" :key="x" :transform="'translate('+x+' 357)'">
      <g :class="{wilt:scene==='dam'||x>320}"><use href="#crop"/></g>
    </g>
  </g>
</svg>
</template>
<style scoped>
svg{width:100%;display:block;animation:open .24s ease-out}
.cloud{animation:drift 5s linear both}
.pulse,.shiver,.strain,.work,.jam,.knock,.refuse,.tip,.wilt,.fire,.puddle,.puff{transform-box:fill-box;transform-origin:center bottom}
.strain{animation:push 1.4s ease-in-out 3}
.jam{animation:catchCorner 1.4s ease-in-out 3}
.puff{animation:dust 1.4s ease-out 3 both}
.pulse{animation:signal 1.4s ease-in-out 3 both}
.stream,.channel,.leak{animation:flow 1.3s linear infinite}
.channel{animation-duration:.7s}
.rise{animation:tide 3s ease-in-out both}
.wind{animation:gust 1.3s linear infinite}
.shiver{animation:cold .21s linear infinite}
.knock{animation:strike 1.1s ease-in-out 4}
.snag{animation:drop 1.6s ease-out both}
.wilt{animation:droop 2.8s .25s ease-in-out both}
.fire{animation:flame .43s infinite alternate}
.burn{animation:char 2.5s both}
.smoke{animation:smoke 1.4s 1s 3 both}
.appear,.winter{animation:open 1s 1.5s both}
.winter{animation-delay:2.6s}
.vanish{animation:open 1.3s .25s reverse both}
.flee{animation:run 1.9s .35s ease-in both}
.migrate{animation:run 4.8s linear both}
.chase{animation:follow 2s .4s both}
.follow{animation:follow 4s both}
.journey{animation:walk 3.8s ease-in-out both}
.leave{animation:depart 3.8s ease-in-out both}
.sunset{animation:set 4s ease-in-out both}
.grind{animation:mill .55s 5 alternate ease-in-out}
.eaten{animation:eat .5s both}
.puddle{animation:spread 2.5s both}
.rain{animation:shower .52s linear infinite}
.call{animation:signal 1.3s ease-out infinite}
.work{animation:swing 1s ease-in-out 4}
.tip{animation:fall 1.8s ease-in both}
.refuse{animation:no .52s 1.6s 3}
.offer{animation:returnGift 4s ease-in-out both}
@keyframes open{from{opacity:0}to{opacity:1}}
@keyframes drift{to{transform:translateX(65px)}}
@keyframes push{0%,100%{transform:translateX(-4px)}40%,62%{transform:translateX(13px) skewX(-2deg)}}
@keyframes catchCorner{40%,62%{transform:translateY(-5px) rotate(10deg)}}
@keyframes dust{0%,37%{opacity:0;transform:scale(.3)}45%{opacity:1}90%,100%{opacity:0;transform:translate(-23px,-23px) scale(1.35)}}
@keyframes signal{0%,25%,100%{opacity:.15}45%,68%{opacity:1}}
@keyframes flow{to{stroke-dashoffset:-101}}
@keyframes tide{from{transform:translateY(112px)}to{transform:translateY(-12px)}}
@keyframes gust{from{transform:translateX(-300px)}to{transform:translateX(580px)}}
@keyframes cold{25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}
@keyframes strike{0%,100%{transform:translateY(-90px) rotate(-23deg)}55%{transform:none}68%{transform:translateY(-30px)}}
@keyframes drop{0%{transform:translateY(-104px)}45%{transform:none}61%{transform:translateY(-20px)}85%{transform:none}}
@keyframes droop{to{transform:skewX(-18deg) scaleY(.53);filter:sepia(1) saturate(1.6)}}
@keyframes flame{to{transform:scale(.89,1.14)}}
@keyframes char{from{fill:#fff388}to{fill:#3a2925}}
@keyframes smoke{from{opacity:0}25%{opacity:.65}to{opacity:0;transform:translate(31px,-92px)}}
@keyframes run{25%{transform:translate(90px,-15px)}50%{transform:translate(180px,0)}75%{transform:translate(256px,-14px)}to{transform:translate(390px,0)}}
@keyframes follow{25%{transform:translate(36px,-12px)}50%{transform:translate(78px,0)}75%{transform:translate(118px,-10px)}to{transform:translate(160px,0)}}
@keyframes walk{from{transform:translate(-128px,-67px)}50%{transform:translate(-15px,12px)}to{transform:translate(112px,6px)}}
@keyframes depart{from{transform:translateX(91px)}to{transform:translateX(-298px)}}
@keyframes set{to{transform:translate(-282px,140px)}}
@keyframes mill{from{transform:translateX(-40px)}to{transform:translateX(32px)}}
@keyframes eat{to{opacity:0;transform:translateY(-36px)}}
@keyframes spread{from{transform:scaleX(.05)}}
@keyframes shower{to{transform:translate(-15px,52px)}}
@keyframes swing{50%{transform:rotate(21deg)}}
@keyframes fall{to{transform:translateX(21px) rotate(23deg)}}
@keyframes no{25%{transform:rotate(-5deg)}75%{transform:rotate(5deg)}}
@keyframes returnGift{0%,100%{transform:none}38%,60%{transform:translateX(130px)}}
@media(prefers-reduced-motion:reduce){
  svg,svg *{animation:none}
  .wilt{transform:scaleY(.5);filter:sepia(1)}
  .burn{fill:#3a2925}
  .vanish,.eaten{opacity:0}
  .flee{transform:translateX(222px)}
  .migrate{transform:translateX(64px)}
}
</style>
