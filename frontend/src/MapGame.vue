<script setup>
import { onMounted, ref } from 'vue'
import TehranMap from './TehranMap.vue'
import MapCelebration from './MapCelebration.vue'
import { api, fa } from './api'

const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null)
const stage = ref(null)
const attempt = ref(null)
const map = ref(null)
const result = ref(null)
const celebrationEffects = ['balloons', 'runners', 'sun', 'rainbow']
const celebration = ref(null)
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
    result.value = null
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
  if (!map.value || !ready.value || result.value) return
  perform(async () => {
    const { lat, lng } = map.value.getCenter()
    const response = await api(path + '/map/runs/' + attempt.value.run + '/finish', { lat, lng })
    if (!response.found) {
      error.value = 'تاکسی هنوز به مقصد نرسیده. نقشه رو کمی دیگه جابه‌جا کن.'
      return
    }
    const choices = celebrationEffects.filter(effect => effect !== celebration.value)
    celebration.value = choices[Math.floor(Math.random() * choices.length)]
    result.value = response
    player.value = await api(path + '/map')
  })
}

function showStages() {
  stage.value = attempt.value = null
  result.value = null
  ready.value = false
  error.value = ''
}

function nextStage() {
  const index = player.value.levels.findIndex(level => level.id === stage.value.id)
  return player.value.levels[index + 1]
}
</script>

<template>
  <main class="layout child-layout">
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
        <p>نقشه رو جابه‌جا کن تا تاکسی به مقصد برسه. وقتی نزدیک شدی، زوم کن تا پرچم قرمز رو ببینی.</p>
      </div>
      <div class="taxi-map">
        <TehranMap ref="map" :key="attempt.run" :origin="attempt.origin" :target="attempt.target" reveal-target-nearby
                   :zoom="15" @ready="startTimer"
                   @unavailable="error = 'نقشه بارگذاری نشد. به فهرست مرحله‌ها برگرد و دوباره امتحان کن.'" />
        <div class="taxi-cursor" aria-hidden="true">
          <svg viewBox="0 0 74 42">
            <path d="M7 25l4-8 9-2 8-10h23l10 12 7 3 2 10H6Z" fill="#ffce39" stroke="#483b32" stroke-width="2.1" stroke-linejoin="round"/>
            <path d="m25 16 6-7h17l6 8H24Z" fill="#d2eaf5" stroke="#483b32" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M39 9v8m-9 4v7m14-7v7" stroke="#875221" stroke-width="1.2"/>
            <path d="M36 5V2h11v3" fill="#fff3ab" stroke="#483b32" stroke-width="1.6"/>
            <path d="M9 22h7m45 0h6" stroke="#fff9d1" stroke-width="2" stroke-linecap="round"/>
            <path d="M21 21h4m4 0h4m4 0h4m4 0h4m4 0h4" stroke="#483b32" stroke-width="1.5"/>
            <circle cx="19" cy="31" r="6" fill="#453e43" stroke="#fff" stroke-width="1.4"/>
            <circle cx="57" cy="31" r="6" fill="#453e43" stroke="#fff" stroke-width="1.4"/>
            <circle cx="19" cy="31" r="2" fill="#bcc5cf"/><circle cx="57" cy="31" r="2" fill="#bcc5cf"/>
          </svg>
        </div>
      </div>
      <div v-if="result" class="panel stack destination-success" role="status">
        <h2>آفرین! مقصد رو پیدا کردی.</h2>
        <p>{{ fa((result.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(result.points) }} امتیاز</p>
        <q-btn v-if="nextStage() && !nextStage().locked" color="primary" label="مرحله بعد" :disable="busy" @click="prepare(nextStage())" />
        <q-btn v-else color="primary" label="برگشت به مرحله‌ها" :disable="busy" @click="showStages" />
      </div>
      <q-btn v-else color="primary" label="مقصد همین‌جاست" :disable="!ready" :loading="busy" @click="finish" />
    </section>
    <MapCelebration v-if="result" :key="attempt.run" :effect="celebration" />
  </main>
</template>

<style scoped>
.destination-success { animation: destination-arrival .35s ease-out }
.taxi-map { position: relative }
.taxi-cursor {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 3.4rem;
  z-index: 1;
  pointer-events: none;
  transform: translate(-50%, -97%);
}
.taxi-cursor svg { display: block; width: 100%; filter: drop-shadow(0 1px 2px #26323b85) }
.taxi-cursor::after {
  content: '';
  position: absolute;
  left: 50%;
  top: 100%;
  width: .45rem;
  height: .45rem;
  border: 2px solid #fff;
  border-radius: 50%;
  background: #4a3c2b;
  transform: translate(-50%, -50%);
}
@keyframes destination-arrival {
  from { opacity: .35; transform: translateY(.75rem) }
  to { opacity: 1; transform: translateY(0) }
}
@media (prefers-reduced-motion: reduce) {
  .destination-success { animation: none }
}
</style>
