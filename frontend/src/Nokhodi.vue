<script setup>
defineProps({ tired:Boolean })
</script>
<template>
  <svg :class="{tired}" viewBox="0 0 124 110" role="img" aria-label="نخودی، گربهٔ نارنجی" fill="#ff9c31" stroke="#823916" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round">
    <ellipse cx="62" cy="102" rx="36" ry="5" fill="#235472" opacity=".16" stroke="none"/>
    <g class="tail" fill="none">
      <path d="M75 91Q106 99 105 74Q103 61 114 60" stroke-width="17"/>
      <path d="M75 91Q106 99 105 74Q103 61 114 60" stroke="#ff9c31" stroke-width="12"/>
      <path d="M75 91Q106 99 105 74Q103 61 114 60" stroke="#d65b19" stroke-dasharray="0 17 4 9 4 40" stroke-linecap="butt" stroke-width="12"/>
      <path d="M109 62Q111 60 114 60" stroke="#fff1ce" stroke-width="12"/>
    </g>
    <path d="M43 58Q20 97 43 100H81Q104 96 81 58Z"/>
    <ellipse cx="62" cy="85" rx="15" ry="15" fill="#fff3d4" stroke="none"/>
    <path d="M41 63Q62 75 83 63L82 73Q62 84 42 73Z" fill="#28bead"/>
    <circle cx="62" cy="78" r="6" fill="#ffe556" stroke-width="2"/>
    <path d="M62 81v2" stroke-width="2"/>
    <g fill="#fff2d6">
      <path d="M33 98C32 87 53 86 55 98Q56 104 44 103Q33 104 33 98Z"/>
      <path d="M69 98C69 87 90 87 91 98Q92 104 80 103Q69 104 69 98Z"/>
    </g>
    <path d="M41 102v-3m6 3v-3m30 3v-3m6 3v-3" stroke-width="1.6"/>
    <path d="M23 32L24 9Q25 2 32 6L47 16Q62 12 77 16L93 6Q100 2 100 10L101 33C117 64 85 72 62 72S7 64 23 32Z"/>
    <g stroke="none">
      <path d="M30 26L30 12L42 19ZM94 26V12L82 19Z" fill="#ff9785"/>
      <path d="M48 17Q55 39 55 16M59 16Q62 42 66 16M70 16Q70 39 77 17M21 39L33 44L20 45M21 51L32 51L23 56M103 39L91 44L104 45M103 51L92 51L101 56" fill="#d95a16"/>
      <path d="M28 59Q36 46 50 51Q62 44 74 51Q88 46 96 59C82 74 42 74 28 59Z" fill="#fff1cf"/>
      <g fill="#ff8170"><ellipse cx="35" cy="53" rx="7" ry="4"/><ellipse cx="89" cy="53" rx="7" ry="4"/></g>
      <path v-if="tired" d="M37 39L50 43L37 47M87 39L74 43L87 47" fill="none" stroke="#3c2230" stroke-width="4"/>
      <g v-else fill="#3c2230">
        <ellipse cx="44" cy="42" rx="6.8" ry="8.6"/><circle cx="46" cy="39" r="2.6" fill="white"/>
        <g class="eye"><ellipse cx="80" cy="42" rx="6.8" ry="8.6"/><circle cx="82" cy="39" r="2.6" fill="white"/></g>
      </g>
    </g>
    <path class="wink" d="M73 44Q80 37 87 44" fill="none" stroke="#3c2230" stroke-width="4"/>
    <path class="tongue" d="M56 56Q56 69 63 68Q69 68 68 56Z" fill="#ff7192" stroke-width="1.8"/>
    <path d="M52 54Q55 61 62 54Q69 61 72 54M62 54V51" fill="none"/>
    <path d="M58 49Q62 47 66 49L62 53Z" fill="#de5960" stroke-width="2"/>
    <path d="M30 51L11 48M30 56L13 60M94 51L113 48M94 56L111 60" fill="none" stroke-width="1.8"/>
  </svg>
</template>
<style scoped>
svg { display:block; overflow:visible }
.tail { transform-origin:76px 91px; animation:wag 1.55s ease-in-out infinite alternate }
.eye { transform-origin:80px 42px; animation:blink 5.2s infinite }
.wink { opacity:0; animation:wink 5.2s infinite }
.tongue { transform-origin:62px 56px; transform:scaleY(0); animation:taste 7.4s infinite }
.tired .wink { animation:none; opacity:0 }
.tired .tongue { animation:none; transform:scaleY(1.15) }
@keyframes wag { from { transform:rotate(0deg) } to { transform:rotate(54deg) } }
@keyframes blink { 0%,38%,45%,100% { transform:scaleY(1) } 40%,43% { transform:scaleY(0) } }
@keyframes wink { 0%,38%,45%,100% { opacity:0 } 40%,43% { opacity:1 } }
@keyframes taste { 0%,64%,76%,100% { transform:scaleY(0) } 67%,73% { transform:scaleY(1) } }
@media (prefers-reduced-motion:reduce) { .tail,.eye,.wink,.tongue { animation:none } }
</style>
