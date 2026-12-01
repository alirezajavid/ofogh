<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { api, fa } from './api'

const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null)
const round = ref(null)
const question = ref(null)
const duration = 10000
const remaining = ref(0)
const input = ref('')
const feedback = ref(null)
const error = ref('')
const busy = ref(false)
let timer, transition

function clearTimers() {
  cancelAnimationFrame(timer)
  clearTimeout(transition)
}
onUnmounted(clearTimers)
onMounted(async () => {
  await perform(async () => {
    await api('/session')
    player.value = await api(path)
  })
})
async function perform(work) {
  if (busy.value) return
  busy.value = true
  error.value = ''
  try { await work() } catch (err) { error.value = err.message }
  finally { busy.value = false }
}
async function next() {
  const data = await api(path + '/next', { round: round.value })
  feedback.value = null
  input.value = ''
  if (data.finished) {
    round.value = null
    question.value = null
    return
  }
  question.value = data
  const budget = Math.min(duration, Math.max(0, Number(data.remaining_ms) || 0))
  const deadline = performance.now() + budget
  remaining.value = budget

  function tick() {
    remaining.value = Math.max(0, deadline - performance.now())
    if (remaining.value === 0 && !busy.value) {
      submit(null)
      return
    }
    timer = requestAnimationFrame(tick)
  }
  timer = requestAnimationFrame(tick)
}
function start() {
  perform(async () => {
    round.value = (await api(path + '/start', {})).round
    await next()
  })
}
function press(value) {
  if (!question.value || feedback.value || busy.value || !remaining.value) return
  if (value === 'back') {
    input.value = input.value.slice(0, -1)
  } else if (input.value.length < 2) {
    input.value += value
    if (input.value.length === 2) submit(Number(input.value))
  }
}
function submit(answer) {
  perform(async () => {
    clearTimers()
    feedback.value = await api(path + '/answer', { round: round.value, question: question.value.id, answer })
    player.value.score = feedback.value.score
    transition = setTimeout(() => perform(next), feedback.value.improved ? 2400 : 1500)
  })
}
function stop() {
  perform(async () => {
    clearTimers()
    await api(path + '/stop', { round: round.value })
    round.value = question.value = feedback.value = null
  })
}
function retry() {
  perform(async () => { clearTimers(); await next() })
}
</script>

<template>
  <main class="layout player child-layout">
    <header class="bar"><div class="brand"><span class="brand-symbol">ا</span><strong>افق</strong></div>
      <strong v-if="player" class="score">{{ fa(player.score) }} امتیاز</strong>
    </header>
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <q-spinner v-if="!player && !error" size="2rem" />
    <section v-else-if="player && !round" class="panel stack game-start">
      <h1>سلام، {{ player.nickname }}!</h1>
      <h2>بازی جدول ضرب</h2>
      <p>برای هر سؤال ۱۰ ثانیه وقت داری. هر پاسخ درست یک امتیاز دارد.</p>
      <q-btn color="primary" label="شروع بازی ضرب" :loading="busy" @click="start" />
      <q-btn unelevated color="secondary" label="آزمایشگاه ریاضی 🧪" :to="path + '/lab'" />
      <q-btn outline color="primary" label="نقشه‌خوانی" :to="path + '/map'" />
    </section>
    <section v-else-if="round" class="stack">
      <div class="split">
        <q-btn flat label="توقف بازی" :disable="busy" @click="stop" />
        <span v-if="question">سؤال {{ fa(question.position) }} از ۵۸</span>
      </div>
      <q-btn v-if="error" color="primary" label="ادامه بازی" :disable="busy" @click="retry" />
      <template v-if="question">
        <div v-if="!feedback" class="timer-track" role="progressbar" aria-label="زمان باقی‌مانده"
             :aria-valuemax="duration" :aria-valuenow="Math.ceil(remaining)">
          <div class="timer-fill" :style="{ width: (remaining / duration * 100) + '%' }" />
        </div>
        <div class="panel game-question" :class="feedback?.outcome" aria-live="polite">
          <p v-if="!feedback">{{ fa(Math.ceil(remaining / 1000)) }} ثانیه</p>
          <div class="equation" dir="ltr">{{ fa(question.factor) }} × {{ fa(question.multiplier) }}</div>
          <p v-if="feedback?.improved" class="feedback">آفرین، پیشرفت کردی! این بار این ضرب رو درست جواب دادی. داری یادش می‌گیری! 🌟</p>
          <p v-else-if="feedback?.outcome === 'correct'" class="feedback">آفرین! یک امتیاز گرفتی ⭐</p>
          <p v-else-if="feedback" class="feedback">{{ feedback.outcome === 'timeout' ? 'وقت این سؤال تموم شد.' : 'اشکالی نداره، دوباره تمرینش می‌کنیم.' }} جواب {{ fa(feedback.product) }} بود.</p>
          <p v-else class="answer" dir="ltr" aria-label="پاسخ وارد شده">{{ input ? Array.from(input, digit => fa(digit)).join('') : 'ــ' }}</p>
        </div>
        <div class="keypad" dir="ltr">
          <button v-for="digit in [1,2,3,4,5,6,7,8,9]" :key="digit" :disabled="busy || !!feedback" @click="press(digit)">{{ fa(digit) }}</button>
          <button class="zero" :disabled="busy || !!feedback" @click="press(0)">۰</button>
          <button aria-label="پاک کردن رقم" :disabled="busy || !!feedback" @click="press('back')">⌫</button>
        </div>
      </template>
    </section>
  </main>
</template>
