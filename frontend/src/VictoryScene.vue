<script setup>
import OutcomeScene from './OutcomeScene.vue'
import RahaGuide from './RahaGuide.vue'

defineProps({ stage: Number, caption: String })
const colors = ['#ff6c7f','#ffcf33','#1fb9af','#9960d9']
</script>
<template>
  <OutcomeScene :scene="'win-'+stage" :caption="caption">
    <!-- A safe place to sleep and fruit for the night -->
    <g v-if="stage===1">
      <path d="M75 282L114 126L216 73L313 140L357 282Z" fill="#b57758" stroke="#925339" stroke-width="8"/>
      <path d="M134 280Q191 45 293 280Z" fill="#4a3340"/>
      <path d="M510 274V104" stroke="#834629" stroke-width="28"/>
      <circle cx="500" cy="126" r="95" fill="#388a57"/>
      <circle cx="484" cy="103" r="77" fill="#73bd4e"/>
      <g v-for="i in 5" :key="i" :transform="'translate('+(326+i*20)+' '+(246+(i%2)*17)+')'">
        <g class="pick" :style="{'--dx':(105-i*7)+'px','--dy':(-104-i%3*35)+'px',animationDelay:(i*.48)+'s'}">
          <circle r="19" fill="#ff4c42" stroke="#b53b28" stroke-width="4"/>
          <path d="M-5-17q-3-18 17-11q0 12-17 11" fill="#307b43"/>
          <circle cx="-7" cy="-6" r="5" fill="#ffb5a2"/>
        </g>
      </g>
      <use href="#basket" transform="translate(386 333) scale(1.3)"/>
    </g>
    <!-- Cutting a branch -->
    <g v-else-if="stage===2">
      <path d="M170 283H342" stroke="#80452c" stroke-width="39"/>
      <g class="cut">
        <path d="M354 283H564L595 247" stroke="#80452c" stroke-width="39" fill="none"/>
        <ellipse cx="355" cy="283" rx="9" ry="19" fill="#ffc771"/>
      </g>
      <g transform="translate(365 259)">
        <g class="chop"><use href="#axe" transform="rotate(-78) translate(0 73) scale(1.6)"/></g>
      </g>
      <g v-for="i in 7" :key="i" :transform="'translate(348 260) rotate('+(i*24-96)+')'">
        <path class="chip" d="M0 0l6-14" stroke="#ffda8b" stroke-width="9"/>
      </g>
    </g>
    <!-- Cooking over the fire -->
    <g v-else-if="stage===3">
      <ellipse cx="349" cy="308" rx="169" ry="40" fill="#fcab3d" class="glow"/>
      <path d="M235 298L461 321M239 323L465 296" stroke="#824126" stroke-width="27"/>
      <g class="flames">
        <path d="M352 314Q233 312 278 191L303 242Q324 215 344 160Q378 217 392 235L420 194Q462 315 352 314" fill="#ff5932"/>
        <path d="M343 314Q273 312 340 234Q367 265 384 246Q405 307 343 314" fill="#ffdc40"/>
      </g>
      <path d="M214 308L242 205H455L484 308" fill="none" stroke="#4d3940" stroke-width="14"/>
      <path d="M227 122H465Q449 211 347 209Q241 209 227 122Z" fill="#664350"/>
      <ellipse cx="346" cy="122" rx="120" ry="21" fill="#ffad41" stroke="#925142" stroke-width="9"/>
      <g v-for="i in 5" :key="i" :transform="'translate('+(245+i*34)+' 122)'">
        <circle class="steam" :style="{animationDelay:i*.32+'s'}" r="11" fill="#fffbed"/>
      </g>
    </g>
    <!-- A flock stays close to the house -->
    <g v-else-if="stage===4">
      <path d="M159 217H599M159 242H599" stroke="#995229" stroke-width="13"/>
      <path v-for="i in 8" :key="i" :d="'M'+(120+i*58)+' 185v85'" stroke="#c07338" stroke-width="15"/>
      <g v-for="i in 3" :key="i" :transform="'translate('+(640-i*142)+' 298) scale(-1.1 1.1)'">
        <g class="arrive" :style="{animationDelay:(i-1)*.52+'s'}"><use href="#sheep"/></g>
      </g>
      <use href="#jar" transform="translate(361 358) scale(.74)"/>
      <ellipse class="milk" cx="361" cy="289" rx="19" ry="5" fill="white"/>
    </g>
    <!-- Rain and sprouting grain -->
    <g v-else-if="stage===5">
      <path d="M150 343L192 260H543L594 343Z" fill="#955434"/>
      <g v-for="i in 5" :key="i" :transform="'translate('+(129+i*80)+' 300)'">
        <ellipse cy="3" rx="16" ry="9" fill="#ffcf43"/>
        <path class="drop" d="M0-187q-22 26 0 29q22-3 0-29" fill="#268fce" :style="{animationDelay:i*.16+'s'}"/>
        <g class="grow" :style="{animationDelay:1+i*.36+'s'}"><use href="#crop" transform="scale(1.15 1.5)"/></g>
      </g>
    </g>
    <!-- Settling by a field, then forming a village -->
    <g v-else-if="stage===6 || stage===7">
      <path d="M599 184Q477 247 573 321T425 425" fill="none" stroke="#38b8df" stroke-width="58"/>
      <path class="flow" d="M599 184Q477 247 573 321T425 425" fill="none" stroke="#cef8ff" stroke-width="7" stroke-dasharray="31 39"/>
      <g v-for="(x,i) in (stage===6?[303]:[303,180,445])" :key="x" :transform="'translate('+x+' '+(i?262:214)+')'">
        <g :class="{build:stage===6||i}" :style="{animationDelay:(i*.92+.28)+'s'}"><use href="#home"/></g>
      </g>
      <path d="M165 340H481L457 288H210Z" fill="#ac673c"/>
      <g v-for="i in 5" :key="i" :transform="'translate('+(160+i*54)+' 322) scale(.65)'">
        <use href="#crop"/>
      </g>
      <g v-if="stage===7" class="meet"><use href="#helper" color="#0a8984" transform="translate(349 338) scale(.72)"/></g>
    </g>
    <!-- Store the harvest under cover -->
    <g v-else-if="stage===8">
      <path d="M180 144H530V310H180Z" fill="#64383a" stroke="#a86432" stroke-width="17"/>
      <path d="M146 153L206 66H506L567 153Z" fill="#f3b537" stroke="#98512a" stroke-width="8"/>
      <path v-for="i in 13" :key="i" :d="'M'+(182+i*25)+' 75l'+(i-7)*7+' 69'" stroke="#ffdc80" stroke-width="11"/>
      <g v-for="i in 3" :key="i" :transform="'translate('+(139+i*108)+' 294) scale(.85)'">
        <g class="shelter" :style="{animationDelay:i*.6+'s'}"><use href="#grain"/><use href="#basket"/></g>
      </g>
      <path class="shower" v-for="i in 28" :key="i" :d="'M'+(i*47%632)+' -50l-9 24'" stroke="#3b9eda" stroke-width="5" :style="{animationDelay:(3+i%7*.16)+'s'}"/>
    </g>
    <!-- Each craft contributes something different -->
    <g v-else-if="stage===9">
      <g v-for="(item,i) in ['crop','jar','axe']" :key="item" :transform="'translate('+(210+i*150)+' 255)'">
        <use href="#helper" :color="colors[i]"/>
        <g transform="translate(6 96)"><g class="build" :style="{animationDelay:(i*.94+.5)+'s'}"><use :href="'#'+item"/></g></g>
      </g>
    </g>
    <!-- Round wheels roll along the road -->
    <g v-else-if="stage===10">
      <path d="M143 319H615" stroke="#ad7445" stroke-width="10"/>
      <g class="roll">
        <use href="#helper" transform="translate(146 311) skewX(-10)" color="#138687"/>
        <path d="M170 245H236" stroke="#7f4228" stroke-width="14"/>
        <g v-for="x in [267,369]" :key="x" :transform="'translate('+x+' 220) scale(.82)'"><use href="#grain"/><use href="#basket"/></g>
        <path d="M203 202H437L418 257H220Z" fill="#c4763b" stroke="#834324" stroke-width="7"/>
        <path d="M219 224H420" stroke="#f8ac52" stroke-width="8"/>
        <g v-for="x in [252,384]" :key="x" :transform="'translate('+x+' 279)'">
          <g class="spin" stroke="#713918" stroke-width="8" fill="#ffd47f">
            <circle r="36"/><path d="M-34 0H34M0-34V34M-24-24L24 24M24-24L-24 24"/>
            <circle r="10" fill="#fff2b1"/>
          </g>
        </g>
      </g>
    </g>
    <!-- Trade grain for a pot -->
    <g v-else-if="stage===11">
      <use href="#helper" x="525" y="284" color="#248e9b"/>
      <path d="M130 343H590" stroke="#8f4e29" stroke-width="13"/>
      <g class="give"><use href="#grain" x="205" y="327"/><use href="#basket" x="205" y="327"/></g>
      <g class="receive"><use href="#jar" x="488" y="326"/></g>
    </g>
    <!-- Both neighbourhoods get a turn -->
    <g v-else-if="stage===12">
      <use href="#home" x="162" y="220"/><use href="#home" x="544" y="220"/>
      <path d="M0 61H640" stroke="#2aa9de" stroke-width="50"/>
      <path d="M339 60V171L227 330M339 171L466 330" fill="none" stroke="#ab6844" stroke-width="45"/>
      <path d="M339 60V171" stroke="#2aa9de" stroke-width="36"/>
      <g v-for="(x,i) in [227,466]" :key="x">
        <path :d="'M339 171L'+x+' 330'" class="fill" :style="{animationDelay:(i*1.9+.3)+'s'}" stroke="#2aa9de" stroke-width="35"/>
        <g :transform="'translate('+(i?534:168)+' 351)'"><g class="grow" :style="{animationDelay:(i*1.9+1)+'s'}"><use href="#crop"/></g></g>
      </g>
    </g>
    <RahaGuide :level="stage" reaction="joy"/>
    <g v-for="i in 16" :key="i" :transform="'translate('+(36*i)+' '+(70+i*73%216)+')'">
      <path class="spark" :style="{animationDelay:(.08*i+2.55)+'s'}" d="M0-17L5-4L17 0L5 4L0 17L-5 4L-17 0L-5-4Z" :fill="colors[i%4]" stroke="#fff9cc" stroke-width="3"/>
    </g>
  </OutcomeScene>
</template>
<style scoped>
.pick{animation:pick 1s ease-in both}
.chop{animation:chop 1s ease-in-out 3}
.cut{animation:cut .7s 2.64s both}
.chip{animation:chip 1s ease-out 3 both}
.glow,.flames,.grow,.build,.spark{transform-box:fill-box;transform-origin:center bottom}
.glow,.flames{animation:flicker .55s ease-in-out infinite alternate}
.steam{animation:steam 1.65s ease-out infinite both}
.arrive{animation:arrive 2.2s ease-out both}
.milk{animation:appear .5s 3.2s both}
.drop{animation:drop 1s ease-in both}
.grow{animation:grow 1.4s ease-out both}
.build{animation:build .96s ease-out both}
.flow{animation:flow 1.1s linear infinite}
.meet{animation:meet 1s 2.8s both}
.shelter{animation:shelter 1.25s both}
.shower{animation:shower .55s linear 2 both}
.roll{animation:roll 4.1s ease-in-out both}
.spin{animation:spin 4.1s ease-in-out both}
.give{animation:give 3.3s .4s ease-in-out both}
.receive{animation:receive 3.3s .4s ease-in-out both}
.fill{stroke-dasharray:210;animation:fill 1.1s ease-in both}
.spark{transform-origin:center;animation:spark 1.12s both}
@keyframes pick{from{transform:translate(var(--dx),var(--dy))}80%{transform:translateY(6px)}}
@keyframes chop{0%,100%{transform:rotate(44deg) translateY(-96px)}65%{transform:none}}
@keyframes cut{to{transform:translate(24px,32px)}}
@keyframes chip{0%,62%{opacity:0}65%{opacity:1}100%{opacity:0;transform:translateY(-83px)}}
@keyframes flicker{to{transform:scale(1.13,.84)}}
@keyframes steam{0%{opacity:0}28%{opacity:.9}100%{opacity:0;transform:translate(14px,-99px)}}
@keyframes arrive{from{transform:translateX(-430px)}60%{transform:translate(-80px,-13px)}}
@keyframes appear{from{opacity:0}}
@keyframes drop{0%{opacity:0}20%,85%{opacity:1}100%{transform:translateY(158px);opacity:0}}
@keyframes grow{from{transform:scale(.04,.02)}75%{transform:scale(1.05,1.1)}}
@keyframes build{from{opacity:0;transform:translateY(-70px) scale(.5)}70%{transform:scale(1.1,.9)}}
@keyframes flow{to{stroke-dashoffset:-70}}
@keyframes meet{from{transform:translateX(141px)}}
@keyframes shelter{from{opacity:0;transform:translate(235px,92px)}}
@keyframes shower{0%,100%{opacity:0}25%,75%{opacity:1}to{transform:translate(-48px,153px)}}
@keyframes roll{from{transform:translateX(-85px)}to{transform:translateX(162px)}}
@keyframes spin{from{transform:rotate(-124deg)}to{transform:rotate(238deg)}}
@keyframes give{50%{transform:translate(140px,-155px)}to{transform:translateX(283px)}}
@keyframes receive{50%{transform:translate(-140px,0)}to{transform:translateX(-283px)}}
@keyframes fill{from{stroke-dashoffset:210}to{stroke-dashoffset:0}}
@keyframes spark{0%,100%{opacity:0;transform:scale(.1)}40%{opacity:1;transform:scale(1.2) rotate(45deg)}}
@media(prefers-reduced-motion:reduce){
  *{animation:none!important}
  .chip,.drop,.shower,.steam{display:none}
  .spark{opacity:.6;transform:scale(.58)}
  .cut{transform:translate(24px,32px)}
  .give{transform:translateX(283px)}
  .receive{transform:translateX(-283px)}
}
</style>
