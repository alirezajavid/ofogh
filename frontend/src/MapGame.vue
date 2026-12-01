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
const map = ref(null)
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
      <TehranMap ref="map" :key="attempt.run" :origin="attempt.origin" :target="attempt.target" reveal-target-nearby
                 :selection="selection" :zoom="15" @ready="startTimer"
                 @unavailable="error = 'نقشه بارگذاری نشد. به فهرست مرحله‌ها برگرد و دوباره امتحان کن.'"
                 @pick="point => { if (ready && !result) selection = point }" />
      <div v-if="result" class="panel stack" role="status">
        <h2>آفرین! مقصد رو پیدا کردی.</h2>
        <p>{{ fa((result.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(result.points) }} امتیاز</p>
        <q-btn v-if="nextStage() && !nextStage().locked" color="primary" label="مرحله بعد" :disable="busy" @click="prepare(nextStage())" />
        <q-btn v-else color="primary" label="برگشت به مرحله‌ها" :disable="busy" @click="showStages" />
      </div>
      <div v-else class="fields">
        <q-btn outline color="primary" label="نمایش مبدا" @click="map.resetView()" />
        <q-btn color="primary" label="مقصد همین‌جاست" :disable="!ready || !selection" :loading="busy" @click="finish" />
      </div>
    </section>
  </main>
</template>
