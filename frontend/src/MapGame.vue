<script setup>
import { onMounted, ref } from 'vue'
import TehranMap from './TehranMap.vue'
import { api, fa } from './api'

const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null)
const stage = ref(null)
const attempt = ref(null)
const selection = ref(null)
const result = ref(null)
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
const ready = ref(false)
const busy = ref(false)
const error = ref('')

async function perform(work) {
  if (busy.value) return
  busy.value = true
  error.value = ''
  try { await work() } catch (err) { error.value = err.message }
  finally { busy.value = false }
}

onMounted(() => perform(async () => {
  await api('/session')
  player.value = await api(path + '/map')
}))

function prepare(level) {
  perform(async () => {
    const data = await api(path + '/map/levels/' + level.id, {})
    stage.value = level
    ready.value = false
    selection.value = result.value = null
    attempt.value = data
  })
}

async function startTimer() {
  const run = attempt.value.run
  try {
    await api(path + '/map/runs/' + run + '/start', {})
    if (attempt.value?.run === run) ready.value = true
  } catch (err) {
    if (attempt.value?.run === run) error.value = err.message
  }
}

function finish() {
  if (!selection.value || !ready.value) return
  perform(async () => {
    const [lat, lng] = selection.value
    const response = await api(path + '/map/runs/' + attempt.value.run + '/finish', { lat, lng })
    if (!response.found) {
      error.value = 'این‌جا مقصد نیست. آدرس رو دوباره بخون و یک نقطه دیگه انتخاب کن.'
      return
    }
    result.value = response
    player.value = await api(path + '/map')
  })
}

function showStages() {
  stage.value = attempt.value = null
  selection.value = result.value = null
  ready.value = false
  error.value = ''
}

function nextStage() {
  const index = player.value.levels.findIndex(level => level.id === stage.value.id)
  return player.value.levels[index + 1]
}
</script>

<template>
  <main class="layout">
    <header class="bar">
      <h1 class="q-ma-none">نقشه‌خوانی</h1>
      <q-btn v-if="attempt" flat label="مرحله‌ها" :disable="busy" @click="showStages" />
      <q-btn v-else flat label="بازگشت" :to="path" />
    </header>
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <q-spinner v-if="!player && !error" size="2rem" />
    <section v-else-if="player && !attempt" class="stack">
      <h2>سلام، {{ player.nickname }}!</h2>
      <p v-if="!player.levels.length" class="panel">معلم هنوز مرحله‌ای برای کلاس تعریف نکرده.</p>
      <article v-for="(level, index) in player.levels" :key="level.id" class="panel stack">
        <h2>مرحله {{ fa(index + 1) }} · {{ level.destination }}</h2>
        <p v-if="level.record">بهترین زمان: {{ fa((level.record.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(level.record.points) }} امتیاز</p>
        <p v-if="level.locked">با کامل کردن مرحله قبلی باز می‌شود.</p>
        <q-btn v-else color="primary" :label="level.record ? 'بازی دوباره' : 'شروع مرحله'" :disable="busy" @click="prepare(level)" />
      </article>
    </section>
    <section v-else-if="attempt" class="stack">
      <div class="panel">
        <h2>{{ attempt.destination }}</h2>
        <p>{{ attempt.address }}</p>
        <p>از نقطه آبی شروع کن. به محدوده مقصد که رسیدی، زوم کن تا پرچم قرمز رو ببینی.</p>
      </div>
      <TehranMap :key="attempt.run" :origin="attempt.origin" :target="attempt.target" reveal-target-nearby
                 :selection="selection" :zoom="15" @ready="startTimer"
                 @unavailable="error = 'نقشه بارگذاری نشد. به فهرست مرحله‌ها برگرد و دوباره امتحان کن.'"
                 @pick="point => { if (ready && !result) selection = point }" />
      <div v-if="result" class="panel stack destination-success" role="status">
        <h2>آفرین! مقصد رو پیدا کردی.</h2>
        <p>{{ fa((result.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(result.points) }} امتیاز</p>
        <q-btn v-if="nextStage() && !nextStage().locked" color="primary" label="مرحله بعد" :disable="busy" @click="prepare(nextStage())" />
        <q-btn v-else color="primary" label="برگشت به مرحله‌ها" :disable="busy" @click="showStages" />
      </div>
      <q-btn v-else color="primary" label="مقصد همین‌جاست" :disable="!ready || !selection" :loading="busy" @click="finish" />
    </section>
    <div v-if="result" class="balloon-celebration" aria-hidden="true">
      <span v-for="balloon in balloons" :key="balloon.color" class="balloon" :style="{
        '--color': balloon.color, '--x': balloon.x, '--drift': balloon.drift,
        '--delay': balloon.delay, '--duration': balloon.duration,
      }"></span>
    </div>
  </main>
</template>

<style scoped>
.destination-success { animation: destination-arrival .35s ease-out }
.balloon-celebration {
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
@keyframes destination-arrival {
  from { opacity: .35; transform: translateY(.75rem) }
  to { opacity: 1; transform: translateY(0) }
}
@keyframes balloon-rise {
  from { transform: translate3d(0, 0, 0) rotate(-8deg) }
  to { transform: translate3d(var(--drift), calc(-100vh - 8rem), 0) rotate(12deg) }
}
@media (prefers-reduced-motion: reduce) {
  .balloon-celebration { display: none }
  .destination-success { animation: none }
}
</style>
