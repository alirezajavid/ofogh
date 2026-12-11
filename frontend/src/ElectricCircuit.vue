<script setup>
import { computed } from 'vue'
import { materials, lampStates } from './electricity'
import bulbOff from './assets/bulb-off.svg'
import bulbOn from './assets/bulb-on.svg'
import bulbNeutral from './assets/bulb-neutral.svg'
const props = defineProps({
  stage:Number, wireA:Boolean, wireB:Boolean, switchOn:Boolean, removed:Boolean,
  battery:{type:Number,default:0}, material:{type:Number,default:null},
  interactive:Boolean, showResult:{type:Boolean,default:true}, insulatedWire:Boolean
})
const emit = defineEmits(['toggle-wire'])
const lamps = computed(() => lampStates(props.stage, {...props, material:materials[props.material]}))
const wirePoints = computed(() => {
  const branch=props.stage===3
  const positions=props.stage===0?[[110,48],[229,48]]:props.stage===2?[[60,48],[255,48]]:branch?[[105,48],[109,108]]:[]
  return positions.map(([x,y],i)=>({x,y,index:i,connected:i===0?props.wireA:props.wireB,name:(branch?'شاخه ':'سیم ')+(i===0?'اول':'دوم')}))
})
const brightness = computed(() => props.stage===4&&props.battery===1?'#ffd11a':props.stage===2?'#f5e7ad':'#ffe66b')
function toggleWire(index){emit('toggle-wire',index)}
</script>
<template>
<svg viewBox="0 -22 320 232" :role="interactive?'group':'img'" :aria-label="interactive?'شبیه‌ساز مدار الکتریکی':'تصویر مدار برای تحلیل سؤال'" dir="ltr">
  <!-- The battery sits on the bottom edge; open gaps really break the drawn paths. -->
  <g fill="none" stroke="#67577d" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
    <path :d="stage===2?'M110 174 H32 V48 H46':'M110 174 H32 V48 H74'"/>
    <path v-if="stage!==3 && stage!==2" :d="stage===0&&!wireA?'M74 48 H100 M121 48 H138':'M74 48 H138'" />
    <path v-if="stage===0" :d="wireB?'M182 48 H288 V174 H210':'M182 48 H215 M243 48 H288 V174 H210'"/>
    <path v-if="stage===1" d="M182 48 H288 V86 M288 116 V174 H210"/>
    <path v-if="stage===1" :d="switchOn?'M288 86 V116':'M288 86 L267 111'"/>
    <path v-if="stage===2" :d="wireA?'M46 48 H88':'M46 48 H49 M71 48 H88'"/>
    <path v-if="stage===2" d="M132 48 H178"/>
    <path v-if="stage===2" :d="wireB?'M222 48 H288 V174 H210':'M222 48 H242 M267 48 H288 V174 H210'"/>
    <path v-if="stage===3" :d="wireA?'M74 48 H138':'M74 48 H95 M115 48 H138'"/>
    <path v-if="stage===3" d="M182 48 H288 V174 H210 M32 108 H85 M182 108 H288"/>
    <path v-if="stage===3" :d="wireB?'M85 108 H138':'M85 108 H99 M119 108 H138'"/>
    <path v-if="stage===4" d="M182 48 H288 V174 H210"/>
    <path v-if="stage===5" d="M182 48 H288 V102 H190 M130 102 H82 V143 H210 V174"/>
  </g>
  <g v-if="stage===1" fill="#67577d"><circle cx="288" cy="86" r="4"/><circle cx="288" cy="116" r="4"/></g>
  <g v-if="stage===5">
    <rect x="130" y="88" width="60" height="28" rx="8" :fill="material===null?'#fff':materials[material].conducts?'#b4c6de':'#dfb89f'" stroke="#67577d" stroke-dasharray="4 3"/>
    <g v-if="insulatedWire">
      <path d="M130 102H190" stroke="#dc9850" stroke-width="5" stroke-linecap="round"/>
      <path d="M143 102H177" stroke="#8c68ca" stroke-width="10" stroke-linecap="round"/>
    </g>
    <text v-else x="160" y="108" text-anchor="middle" font-size="17">{{material===null?'؟':materials[material].icon}}</text>
  </g>
  <g v-for="(pos,i) in stage===2?[[110,48],[200,48]]:stage===3?[[160,48],[160,108]]:[[160,48]]" :key="i" :transform="'translate('+pos[0]+' '+pos[1]+')'">
    <g v-if="!(removed && i===0 && (stage===2||stage===3))" :class="{ 'bulb-lit': lamps[i], 'bulb-bright': stage===4 && battery===1 }">
      <g v-if="showResult && lamps[i]" class="bulb-glow" aria-hidden="true">
        <ellipse cx="0" cy="-19" rx="29" ry="31" :fill="brightness" opacity=".33"/>
        <path d="M0 -52v-7 M-26 -45l-6 -6 M26 -45l6 -6 M-32 -22h-7 M32 -22h7 M-25 -5l-6 5 M25 -5l6 5" fill="none" stroke="#f4b52a" stroke-width="3" stroke-linecap="round"/>
      </g>
      <path d="M-22 0H-9 M9 0H22" stroke="#67577d" stroke-width="4" stroke-linecap="round"/>
      <image :href="showResult?(lamps[i]?bulbOn:bulbOff):bulbNeutral" x="-22" y="-44" width="44" height="57" aria-hidden="true"/>
    </g>
    <g v-else aria-hidden="true">
      <rect x="-19" y="-29" width="38" height="39" rx="13" fill="#fff9ee" stroke="#a98cbb" stroke-width="2" stroke-dasharray="4 5"/>
      <circle cx="-19" cy="0" r="3" fill="#67577d"/><circle cx="19" cy="0" r="3" fill="#67577d"/>
    </g>
  </g>
  <g v-for="point in interactive ? wirePoints : []" :key="point.index" :transform="'translate('+point.x+' '+point.y+')'"
     class="wire-target" :class="{connected:point.connected}" role="button" tabindex="0"
     :aria-label="(point.connected?'قطع ':'وصل ')+point.name" :aria-pressed="point.connected"
     @click="toggleWire(point.index)" @keydown.enter.prevent="toggleWire(point.index)" @keydown.space.prevent="toggleWire(point.index)">
    <title>{{(point.connected?'قطع ':'وصل ')+point.name}}</title>
    <rect x="-24" y="-24" width="48" height="48" rx="12" fill="transparent"/>
    <circle class="wire-ring" r="17" :fill="point.connected?'#d9f9e3':'#fff'" :stroke="point.connected?'#258253':'#a66bd9'" stroke-width="2.4"/>
    <path d="M-17 0H-7 M7 0H17" fill="none" :stroke="point.connected?'#258253':'#8051ae'" stroke-width="3.5" stroke-linecap="round"/>
    <circle cx="-7" cy="0" r="3.6" :fill="point.connected?'#258253':'#fff'" :stroke="point.connected?'#258253':'#8051ae'" stroke-width="2"/>
    <circle cx="7" cy="0" r="3.6" :fill="point.connected?'#258253':'#fff'" :stroke="point.connected?'#258253':'#8051ae'" stroke-width="2"/>
    <path v-if="point.connected" d="M-7 0H7" stroke="#258253" stroke-width="3"/>
    <path v-else d="M-4 -9H4 M0 -13V-5" stroke="#a66bd9" stroke-width="2" stroke-linecap="round"/>
  </g>
  <g v-if="stage===4 && battery!==0">
    <rect x="110" y="158" width="48" height="32" rx="5" fill="#9d71e7"/><rect x="162" y="158" width="48" height="32" rx="5" fill="#9d71e7"/>
    <text x="134" y="179" fill="white" text-anchor="middle" font-size="16">− +</text><text x="186" y="179" fill="white" text-anchor="middle" font-size="16">{{battery===2?'+ −':'− +'}}</text>
    <path d="M158 174 H162" stroke="#67577d" stroke-width="4"/>
  </g>
  <g v-else><rect x="110" y="158" width="100" height="32" rx="6" fill="#9d71e7"/><text x="124" y="179" fill="white" font-size="18">−</text><text x="190" y="179" fill="white" font-size="18">+</text><text x="160" y="178" fill="white" text-anchor="middle" font-size="12">1.5V</text></g>
</svg>
</template>
<style scoped>
svg { width:100%; max-height:290px; display:block; }
.wire-target { cursor:pointer; outline:none; touch-action:manipulation; }
.wire-target:focus-visible .wire-ring { stroke:#3e226b; stroke-width:4; }
.wire-target:active .wire-ring { fill:#e8d4ff; }
.bulb-glow { transform-box:fill-box; transform-origin:center; animation:bulb-shine 1.65s ease-in-out infinite alternate; }
.bulb-bright .bulb-glow { filter:drop-shadow(0 0 4px #ffc928); }
@keyframes bulb-shine { from { opacity:.58; } to { opacity:1; } }
@media(prefers-reduced-motion:reduce) { .bulb-glow { animation:none; } }
</style>
