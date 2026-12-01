<script setup>
defineProps({ effect: { type: String, required: true } })

const balloons = [
  { color: '#f06574', x: '6%', drift: '9vw', delay: '0s', duration: '3s' },
  { color: '#448de1', x: '22%', drift: '-8vw', delay: '.25s', duration: '3.2s' },
  { color: '#efb63b', x: '35%', drift: '6vw', delay: '.1s', duration: '2.7s' },
  { color: '#8f6cd6', x: '47%', drift: '-5vw', delay: '.55s', duration: '2.9s' },
  { color: '#2ca083', x: '58%', drift: '9vw', delay: '.35s', duration: '3.3s' },
  { color: '#ed8b42', x: '68%', drift: '-7vw', delay: '.15s', duration: '2.8s' },
  { color: '#d958a1', x: '79%', drift: '7vw', delay: '.6s', duration: '2.75s' },
  { color: '#36a6c1', x: '91%', drift: '-9vw', delay: '.3s', duration: '3.15s' },
  { color: '#e85648', x: '10%', drift: '-6vw', delay: '.65s', duration: '2.7s' },
  { color: '#4e67cb', x: '18%', drift: '9vw', delay: '.9s', duration: '2.95s' },
  { color: '#ed74ae', x: '30%', drift: '-7vw', delay: '.75s', duration: '2.8s' },
  { color: '#3eae6d', x: '41%', drift: '6vw', delay: '.85s', duration: '2.95s' },
  { color: '#c99529', x: '52%', drift: '-10vw', delay: '.65s', duration: '3.1s' },
  { color: '#6f83dc', x: '63%', drift: '8vw', delay: '1s', duration: '2.75s' },
  { color: '#ef7460', x: '75%', drift: '-6vw', delay: '.8s', duration: '2.7s' },
  { color: '#a65ac1', x: '88%', drift: '5vw', delay: '.95s', duration: '2.85s' },
]
const runnerColors = ['#e35586', '#7156cf', '#289e87', '#e48b35', '#3e83c8']
const rainbowColors = ['#e65b6c', '#f69155', '#f7ca4f', '#69ba7b', '#56bcd0', '#6a81d9', '#a379cf']

function rainbowArc(index) {
  const radius = 92 - index * 9
  return `M ${110 - radius} 105 a ${radius} ${radius} 0 0 1 ${2 * radius} 0`
}
</script>

<template>
  <div class="celebration" aria-hidden="true">
    <template v-if="effect === 'balloons'">
      <span v-for="balloon in balloons" :key="balloon.color" class="balloon" :style="{
        '--color': balloon.color, '--x': balloon.x, '--drift': balloon.drift,
        '--delay': balloon.delay, '--duration': balloon.duration,
      }"></span>
    </template>
    <template v-else-if="effect === 'runners'">
      <div v-for="index in 15" :key="index" class="runner" :style="{
        '--shirt': runnerColors[(index - 1) % runnerColors.length],
        '--delay': ((index - 1) * .14) + 's', '--lane': (((index - 1) % 3) * 2.45) + 'rem',
      }">
        <svg viewBox="0 0 64 76">
          <path fill="#523143" d="M22 29C13 13 24 6 36 7c12 1 17 10 14 22l10 8c-5 5-11 5-16 0l-4-10Z"/>
          <path class="runner-limb runner-back" d="m38 50 9 10 8-2m-19-20 12 3 6-7"/>
          <path class="runner-limb runner-front" d="m33 50-8 9 2 9m2-30-10 6-7-6"/>
          <path fill="var(--shirt)" d="m27 33 12-1 6 21H22Z"/>
          <circle cx="32" cy="21" r="13" fill="#f3bd9e"/>
          <path fill="#523143" d="M18 20C17 8 28 5 38 8c6 2 8 7 8 14l-10-9c-4 5-10 7-18 7Z"/>
          <circle cx="25" cy="23" r="1.5" fill="#342b3b"/>
          <path d="M24 28q4 4 8 0" fill="none" stroke="#984e59" stroke-width="1.5" stroke-linecap="round"/>
          <path d="m41 12 5-5v8Zm0 0-5-5v8Z" fill="var(--shirt)"/>
        </svg>
      </div>
    </template>
    <svg v-else-if="effect === 'sun'" class="sun" viewBox="0 0 120 120">
      <path d="M60 6v10m0 88v10M6 60h10m88 0h10M22 22l7 7m62 62 7 7m0-76-7 7M29 91l-7 7"
            fill="none" stroke="#f7ad28" stroke-width="7" stroke-linecap="round"/>
      <circle cx="60" cy="60" r="37" fill="#ffdb58" stroke="#f4ad31" stroke-width="3"/>
      <circle cx="46" cy="53" r="4" fill="#59412d"/>
      <circle class="sun-open-eye" cx="74" cy="53" r="4" fill="#59412d"/>
      <path class="sun-wink" d="M69 54q5-6 10 0" fill="none" stroke="#59412d" stroke-width="3" stroke-linecap="round"/>
      <path d="M49 66q11 13 22 0" fill="none" stroke="#834b3c" stroke-width="3" stroke-linecap="round"/>
      <ellipse cx="39" cy="64" rx="6" ry="3" fill="#f28e68"/>
      <ellipse cx="81" cy="64" rx="6" ry="3" fill="#f28e68"/>
    </svg>
    <div v-else-if="effect === 'rainbow'" class="rainbow">
      <svg viewBox="0 0 220 124" class="rainbow-arch">
        <path v-for="(color, index) in rainbowColors" :key="color" :d="rainbowArc(index)"
              :stroke="color" fill="none" stroke-width="9.5" />
        <path d="M7 111a9 9 0 0 1 11-8 12 12 0 0 1 23 0 8 8 0 0 1 2 16H13a8 8 0 0 1-6-8Zm165 0a9 9 0 0 1 11-8 12 12 0 0 1 23 0 8 8 0 0 1 2 16h-30a8 8 0 0 1-6-8Z"
              fill="#fff5fd" stroke="#dcc9ee" stroke-width="1.5"/>
      </svg>
    </div>
  </div>
</template>

<style scoped>
.celebration {
  position: fixed;
  inset: 0;
  z-index: 20;
  overflow: hidden;
  pointer-events: none;
  direction: ltr;
}
.balloon {
  position: absolute;
  left: var(--x);
  bottom: -7rem;
  width: clamp(2rem, 8vw, 3.2rem);
  height: clamp(2.5rem, 10vw, 4rem);
  border-radius: 50% 50% 48% 48%;
  background: radial-gradient(ellipse at 34% 27%, #ffffffb0 0%, transparent 32%), var(--color);
  box-shadow: inset -.25rem -.35rem .7rem #0002;
  animation: balloon-rise var(--duration) linear var(--delay) both;
}
.balloon::before, .balloon::after { content: ''; position: absolute; left: 50%; transform: translateX(-50%) }
.balloon::before {
  top: calc(100% - .05rem);
  border: .22rem solid transparent;
  border-bottom-color: var(--color);
}
.balloon::after {
  top: calc(100% + .35rem);
  width: .3rem;
  height: 1.65rem;
  border-left: 1px solid #576072;
  border-radius: 50%;
}
@keyframes balloon-rise {
  from { transform: translate3d(0, 0, 0) rotate(-8deg) }
  to { transform: translate3d(var(--drift), calc(-100vh - 8rem), 0) rotate(12deg) }
}

.runner {
  position: absolute;
  left: 100%;
  bottom: calc(12% + var(--lane));
  width: clamp(3rem, 11vw, 4.7rem);
  animation: run-across 2.45s linear var(--delay) both;
}
.runner svg { display: block; width: 100%; animation: runner-bob .25s ease-in-out var(--delay) 10 alternate }
.runner-limb {
  fill: none;
  stroke: #633b57;
  stroke-width: 4.5;
  stroke-linecap: round;
  stroke-linejoin: round;
  transform-origin: 50% 62%;
  animation: running-stride .25s ease-in-out var(--delay) 10 alternate;
}
.runner-back { animation-direction: alternate-reverse; opacity: .8 }
.sun {
  position: absolute;
  top: 0;
  left: 50%;
  width: clamp(5rem, 22vw, 9rem);
  animation: sun-visit 3.2s ease-in-out both;
}
.sun-open-eye { animation: sun-blink 3.2s linear both }
@keyframes run-across {
  from { transform: translateX(1rem) }
  to { transform: translateX(calc(-100vw - 100% - 1rem)) }
}
@keyframes runner-bob { to { transform: translateY(-.33rem) } }
@keyframes running-stride {
  from { transform: rotate(-13deg) }
  to { transform: rotate(14deg) }
}
@keyframes sun-visit {
  0% { transform: translate(-50%, -110%) rotate(-12deg) }
  32%, 65% { transform: translate(-50%, 23vh) rotate(0) }
  100% { transform: translate(calc(-50% - 65vw), -110%) rotate(-28deg) }
}
@keyframes sun-blink {
  0%, 41%, 52%, 100% { opacity: 1 }
  42%, 51% { opacity: 0 }
}
@keyframes sun-wink {
  0%, 41%, 52%, 100% { opacity: 0 }
  42%, 51% { opacity: 1 }
}
.sun-wink { animation: sun-wink 3.2s linear both }
.rainbow {
  position: absolute;
  top: 26%;
  left: 50%;
  width: min(81vw, 21rem);
  transform: translateX(-50%);
}
.rainbow-arch { display: block; width: 100%; animation: rainbow-appear 4s ease-in-out both }
@keyframes rainbow-appear {
  0% { clip-path: inset(0 100% 0 0); transform: scale(1); opacity: 1 }
  35%, 75% { clip-path: inset(0); transform: scale(1); opacity: 1 }
  100% { clip-path: inset(0); transform: scale(0); opacity: 0 }
}
@media (prefers-reduced-motion: reduce) {
  .celebration { display: none }
}
</style>
