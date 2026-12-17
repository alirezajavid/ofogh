<script setup>
defineProps({ level: Number, reaction: String })
</script>
<template>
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
</template>
<style scoped>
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
.blink{animation:blink 4s infinite}
@keyframes blink{0%,94%,100%{transform:scaleY(1)}97%{transform:scaleY(.05)}}
.blink{transform-box:fill-box;transform-origin:center}
@media(prefers-reduced-motion:reduce){.jump,.tremble,.blink{animation:none}}
</style>
