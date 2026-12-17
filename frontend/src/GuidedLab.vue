<script setup>
import BackButton from './BackButton.vue'
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { api, fa } from './api'
import WorkshopBoard from './WorkshopBoard.vue'
import DivisionBoard from './DivisionBoard.vue'
import ChicoNote from './ChicoNote.vue'
import TeacherHint from './TeacherHint.vue'

const props = defineProps({ token: String, game: { type:String, default:'columns' } })
const workshop = computed(() => props.game !== 'columns')
const title = computed(() => ({factory:'کارخانه ضرب', estimate:'شهر تقریب',columns:'تقسیم ستونی'})[props.game])
const keypad = ref(null)
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null), question = ref(null)
const busy = ref(false), error = ref(''), hint = ref(''), misses = ref(0)
const limits = computed(() => workshop.value ? player.value?.workshops[props.game] : player.value?.columnLevels)
const levels = computed(() => Object.keys(limits.value || {}))
const count = skill => Number(player.value.progress[skill] || 0)
const done = skill => count(skill) >= limits.value[skill]
const locked = index => levels.value.slice(0,index).some(key => !done(key))
const next = computed(() => levels.value.find(key => !done(key)))
const step = computed(() => question.value?.step)
const localize = value => String(value).replace(/[0-9]/g, d => fa(d))
const tips = {
  place_value:'رقم و ارزش آن را دوباره بررسی کن.',
  carry:'عدد قرمز را هم به حاصل اضافه کن.',
  tens_product:'یکان حاصل ضرب در دهگان صفر است.',
  column_add:'رقم‌های همین ستون را جمع کن.',
  half_up:'اگر فاصله‌ها برابرند، به سمت عدد بزرگ‌تر برو.',
  line_position:'فاصله دو خط کوچک ۱۰۰ واحد است.',
  tonnes:'هر هزار کیلوگرم یک تن است.',
  estimate_calc:'با عددهای گرد شده حساب کن.',
  divisor:'تعداد گروه‌ها را دوباره پیدا کن.',
  quotient:'به ارزش رقم دقت کن. حاصل ضرب نباید از عدد آبی بزرگ‌تر شود.',
  partial_product:'یک بار دیگر ضرب کن. از سمت راست بنویس.',
  difference:'دو عدد را زیر هم کم کن.',
  bring_down:'رقم آبی مقسوم را پایین بیاور.',
  remainder:'باقی‌مانده از مقسوم‌علیه کوچک‌تر است.'
}
async function run(task) {
  if (busy.value) return
  error.value = ''
  busy.value = true
  try { await task() }
  catch (e) { error.value = e.message }
  finally { busy.value = false }
}
async function refresh() { player.value = await api(path + '/lab') }
function load() { return run(async () => { await api('/session'); await refresh() }) }
function menu() {
  question.value = null
  misses.value = 0
  hint.value = ''
  return run(refresh)
}
function start(skill) {
  return run(async () => {
    const data = await api(path + '/lab/start', {skill})
    misses.value = 0
    hint.value = ''
    question.value = data
    if (data.finished) await refresh()
  })
}
async function send(action, extra = {}) {
  const { id, index } = question.value
  const data = await api(path + '/lab/' + action, {id,index,...extra})
  question.value = data
  if (data.finished) {
    if (data.feedback === 'correct') player.value.progress = {...player.value.progress, [data.skill]: count(data.skill) + 1}
    await refresh()
  }
  if (data.feedback === 'hint') hint.value = localize(data.hint)
  return data.feedback
}
function answer(digit) {
  if (!step.value || hint.value || busy.value) return
  run(async () => {
    const result = await send('answer', {answer:[digit]})
    if (result === 'wrong') {
      // Finish the trip before the second-miss teacher hint covers the axis.
      if (workshop.value) await keypad.value?.showDetour(digit)
      if (!keypad.value && workshop.value) return
      misses.value++
      if (misses.value % 2 === 0) await send('hint')
    } else misses.value = 0
  })
}
function keydown(event) {
  if (event.repeat || event.ctrlKey || event.metaKey || event.altKey || !step.value) return
  if (workshop.value) {
    keypad.value?.handleKey(event)
    return
  }
  const key = event.key.replace(/[۰-۹]/g, c => '۰۱۲۳۴۵۶۷۸۹'.indexOf(c))
    .replace(/[٠-٩]/g, c => '٠١٢٣٤٥٦٧٨٩'.indexOf(c))
  if (/^[0-9]$/.test(key)) answer(Number(key))
}
onMounted(() => { load(); window.addEventListener('keydown', keydown) })
onUnmounted(() => window.removeEventListener('keydown', keydown))
</script>
<template>
  <main class="layout player child-layout division" dir="rtl">
    <header class="split">
      <h1>{{ title }}</h1>
      <BackButton v-if="question" label="بازگشت به مرحله‌ها" :disabled="busy" @click="menu" />
      <BackButton v-else :to="path+'/math'" label="بازگشت به بازی ریاضی" />
    </header>
    <p v-if="error" role="alert">{{ error }} <button v-if="!player" @click="load">تلاش دوباره</button></p>
    <q-spinner v-if="!player && busy" size="2rem" />
    <section v-if="player && !question" class="panel stack">
      <ChicoNote>{{ player.first_name }} جان، {{ game==='estimate' ? 'با هم از ایستگاه‌های شهر تقریب عبور کنیم!' : 'هر بار یک رقم در خانه زرد بنویس.' }}</ChicoNote>
      <button v-for="(key,i) in levels" :key="key" class="level" :disabled="busy || locked(i) || done(key)" @click="start(key)">
        <b>{{ done(key) ? '⭐' : locked(i) ? '🔒' : fa(i+1) }}</b>
        <span>{{ player.skills[key].split('•').pop() }}</span>
        <small>{{ fa(count(key)) }} از {{ fa(limits[key]) }}</small>
      </button>
      <strong v-if="!next">آفرین! همه مرحله‌ها را کامل کردی.</strong>
    </section>
    <section v-else-if="question" class="panel exercise">
      <small>{{ player.skills[question.skill] }} · {{ question.review ? 'مرور' : 'تمرین' }} {{ fa(count(question.skill)+(question.finished ? 0 : 1)) }} از {{ fa(limits[question.skill]) }}</small>
      <q-linear-progress rounded size="9px" color="secondary" :value="question.finished ? 1 : question.index/question.total" />
      <template v-if="step">
        <WorkshopBoard v-if="workshop" ref="keypad" :key="question.id+'-'+question.index"
          :question="question" :busy="busy || !!hint" :misses="misses"
          :tip="tips[step.key]" @answer="answer" />
        <template v-else>
          <p aria-live="polite">{{ localize(step.prompt) }}</p>
          <div v-if="step.baskets" class="baskets"><span v-for="i in step.baskets" :key="i">🧺</span></div>
          <DivisionBoard :question="question" :wrong="misses>0" />
          <ChicoNote v-if="misses" :key="misses">{{ tips[step.key] }} دوباره امتحان کن.</ChicoNote>
          <div dir="ltr" class="digits" aria-label="انتخاب رقم">
            <button v-for="n in 10" :key="n" :disabled="busy || !!hint" @click="answer(n-1)">{{ fa(n-1) }}</button>
          </div>
        </template>
        <q-btn outline color="secondary" label="خانم طوسی کمک!" :disable="busy || !!hint" @click="run(() => send('hint'))" />
        <TeacherHint v-if="hint" :message="hint" @close="hint=''" />
      </template>
      <template v-else-if="question.finished">
        <ChicoNote>آفرین {{ player.first_name }}! {{ next ? 'تمرین را درست انجام دادی.' : 'همه مرحله‌ها را کامل کردی!' }}</ChicoNote>
        <WorkshopBoard v-if="workshop" :question="question" />
        <DivisionBoard v-else :question="question" />
        <q-btn v-if="next" color="primary" :disable="busy" :label="next===question.skill ? 'تمرین بعدی' : 'مرحله بعدی'" @click="start(next)" />
        <BackButton v-else :to="path+'/math'" label="بازگشت به بازی ریاضی" />
      </template>
    </section>
  </main>
</template>
<style scoped>
.division { max-width:620px; color:#313359; }
.division h1 { margin:0; font-size:1.55rem; }
.division header { padding:10px 0; }
.division button:not(.ofogh-back) { cursor:pointer; font:inherit; border:1px solid #d5caed; border-radius:14px; padding:6px 12px; color:#463376; background:#f6f2ff; }
.division .level { display:grid; grid-template-columns:34px 1fr auto; text-align:right; align-items:center; gap:8px; min-height:66px; font-weight:bold; }
.level b { background:#644595; color:white; text-align:center; border-radius:50%; line-height:34px; }
.level:disabled { filter:grayscale(.6); opacity:.72; }
.exercise { display:grid; gap:10px; text-align:center; padding:clamp(10px,3vw,20px); }
.exercise small { text-wrap:balance; }
.exercise p { font-size:19px; margin:0; font-weight:bold; }
.baskets { font-size:21px; }
.digits { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:6px; }
.digits button { font-size:25px; padding:0; min-height:46px; font-weight:bold; border-bottom:3px solid #bba8da; touch-action:manipulation; }
.digits button:active { background:#ffe498; }
.division button:focus-visible { outline:3px solid #2465ac; }
</style>
