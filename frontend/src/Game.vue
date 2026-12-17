<script setup>
import BackButton from './BackButton.vue'
import UpdatePoint from './UpdatePoint.vue'
import InstallGuide from './InstallGuide.vue'
import { onMounted, onUnmounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { api, fa } from './api'
import { games, mathGames, scienceGames } from './availability'
import ValleyScene from './ValleyScene.vue'
import StudentWelcome from './StudentWelcome.vue'
import mathPicture from './assets/game-multiplication.svg'
import mapPicture from './assets/game-map.svg'
import energyPicture from './assets/game-energy.svg'
import punctuationPicture from './assets/game-punctuation.svg'

const props = defineProps({ token: String, multiplication: Boolean })
const router = useRouter()
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null)
const round = ref(null)
const roundTotal = ref(0)
const level = ref(1)
const roundMessage = ref('')
const question = ref(null)
const duration = 10000
const remaining = ref(0)
const input = ref('')
const feedback = ref(null)
const error = ref('')
const busy = ref(false)
const showWelcome = ref(false)
const welcomeKey = 'ofogh-student-welcome-seen'
let timer, transition

function finishWelcome() {
  showWelcome.value = false
  try { sessionStorage.setItem(welcomeKey, '1') } catch { /* Storage may be disabled. */ }
}

function clearTimers() {
  cancelAnimationFrame(timer)
  clearTimeout(transition)
}
onUnmounted(clearTimers)
onMounted(async () => {
  try { showWelcome.value = !sessionStorage.getItem(welcomeKey) } catch { showWelcome.value = true }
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
    if (data.progress) {
      player.value.progress = data.progress
      roundMessage.value = data.progress.complete ? 'آفرین! همه پایه‌ها را یاد گرفتی!' : data.progress.level > level.value ? 'تبریک! مرحله بعدی باز شد!' : 'آفرین! برای تسلط کامل یک دور دیگر تمرین کن.'
    }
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
function openMap() {
  perform(async () => {
    const failure = await router.push(path + '/map')
    if (failure) throw new Error('ورود به نقشه‌خوانی انجام نشد. دوباره تلاش کن.')
  })
}
function start() {
  perform(async () => {
    const data = await api(path + '/start', {})
    round.value = data.round
    roundTotal.value = data.total
    level.value = data.level
    roundMessage.value = ''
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
    player.value = await api(path)
  })
}
function retry() {
  perform(async () => { clearTimers(); await next() })
}
</script>

<template>
  <Transition name="student-welcome">
    <StudentWelcome v-if="showWelcome" @finished="finishWelcome" />
  </Transition>
  <main class="layout player child-layout" :inert="showWelcome">
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <q-spinner v-if="!player && !error" size="2rem" />
    <section v-else-if="player && !round && !multiplication" class="panel stack game-start">
      <header class="split game-greeting">
        <h1>سلام، {{ player.nickname }}!</h1>
        <strong class="score">{{ fa(player.score) }} امتیاز کل</strong>
      </header>
      <p v-if="!Object.keys(games).length">دریافت فهرست بازی‌ها انجام نشد. صفحه را دوباره باز کن.</p>
      <p v-else-if="!Object.values(games).some(Boolean)">فعلاً بازی فعالی در کلاس نداری.</p>
      <div class="game-choices">
        <router-link v-if="mathGames.some(k => games[k])" class="game-choice game-choice-math" :to="path + '/math'">
          <img :src="mathPicture" alt="" width="480" height="300" />
          <span class="game-choice-title">بازی ریاضی</span>
          <span class="game-choice-caption">با عددها بازی کن!</span>
        </router-link>
        <button v-if="games.map" type="button" class="game-choice game-choice-map" :disabled="busy" @click="openMap">
          <img :src="mapPicture" alt="" width="480" height="300" />
          <span class="game-choice-title">نقشه‌خوانی</span>
          <span class="game-choice-caption">با تاکسی به مقصد برس!</span>
        </button>
        <router-link v-if="scienceGames.some(k => games[k])" class="game-choice game-choice-science" :to="path + '/science'">
          <img :src="energyPicture" alt="" width="480" height="300" />
          <span class="game-choice-title">کارگاه کوچک علوم</span>
          <span class="game-choice-caption">آزمایش کن و یاد بگیر!</span>
        </router-link>
        <router-link v-if="games.social" class="game-choice game-choice-social" :to="path + '/social'">
          <ValleyScene :level="12" />
          <span class="game-choice-title">مطالعات اجتماعی</span>
          <span class="game-choice-caption">از غار تا شهر</span>
        </router-link>
        <router-link v-if="games.punctuation" class="game-choice game-choice-literature" :to="path + '/punctuation'">
          <img :src="punctuationPicture" alt="" width="480" height="300" />
          <span class="game-choice-title">بازی نشانه‌های نگارشی</span>
          <span class="game-choice-caption">با نشانه‌ها جمله‌ها را کامل کن!</span>
        </router-link>
      </div>
      <InstallGuide v-if="!showWelcome" :token="token" />
      <UpdatePoint v-if="!showWelcome && !busy" />
    </section>
    <section v-else-if="player && !round && multiplication" class="panel stack">
      <header class="split"><h1>مراحل بازی ضرب</h1><BackButton :to="path + '/math'" label="بازگشت به بازی ریاضی" /></header>
      <p>مرحله باز را انتخاب کن. با یادگیری کامل هر مرحله، مرحله بعدی باز می‌شود.</p>
      <p v-if="roundMessage" class="notice" role="status">{{ roundMessage }}</p>
      <div v-if="player.progress" class="stage-grid" aria-label="مراحل جدول ضرب">
        <button v-for="stage in player.progress.stages" :key="stage.level" type="button" class="stage-card" :class="{ locked: stage.level > player.progress.level && !player.progress.complete }" :disabled="busy || stage.level !== player.progress.level" @click="start">
          <strong>{{ stage.mastered === stage.total ? '⭐' : stage.level > player.progress.level ? '🔒' : '🌱' }} ضرب {{ stage.factors.map(fa).join(' و ') }}</strong>
          <progress :value="stage.mastered" :max="stage.total"></progress>
          <small>{{ fa(stage.mastered) }} از {{ fa(stage.total) }} ضرب</small>
          <small v-if="stage.level === player.progress.level">{{ player.progress.complete ? 'مرور دوباره' : 'شروع تمرین' }}</small>
        </button>
      </div>
    </section>
    <section v-else-if="round" class="stack">
      <p class="game-tip">در بازی ضرب برای هر سؤال ۱۰ ثانیه وقت داری. هر پاسخ درست یک امتیاز دارد.</p>
      <div class="split round-controls">
        <BackButton label="توقف بازی و بازگشت به مرحله‌ها" :disabled="busy" @click="stop" />
        <span v-if="question">مرحله {{ fa(level) }} | سؤال {{ fa(question.position) }} از {{ fa(roundTotal) }}</span>
        <strong class="score">{{ fa(player.score) }} امتیاز</strong>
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
          <button aria-label="ثبت پاسخ" :disabled="busy || !!feedback || !input || !remaining" @click="submit(Number(input))">✓</button>
          <button aria-label="پاک کردن رقم" :disabled="busy || !!feedback" @click="press('back')">⌫</button>
        </div>
      </template>
    </section>
  </main>
</template>

<style scoped>
.stage-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.5rem; }
.stage-card { border:2px solid #e8cf91; color:#49345d; font:inherit; cursor:pointer; background:#fff4d8; border-radius:1rem; padding:.6rem; display:grid; gap:.3rem; text-align:center; }
.stage-card progress { width:100%; accent-color:#568c55; }
.stage-card:disabled { cursor:default; }
.stage-card.locked { opacity:.65; }
.stage-card:not(:disabled) { border-color:#568c55; box-shadow:0 3px 0 #c6dfbd; }
.game-choice-literature { background:#fce6ed; color:#76415b; }
.game-choice-science { background:#e4f4ff; color:#24576b; }
.game-greeting { text-align: start; }
.game-greeting h1 { margin: 0; }
.game-greeting .score, .round-controls .score { flex-shrink: 0; white-space: nowrap; }
.round-controls { flex-wrap: wrap; }
.game-choices { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
.game-choice {
  display: flex; flex-direction: column; align-items: center;
  min-width: 0; padding: 0 0 .65rem; border: 0; border-radius: 1.05rem;
  overflow: hidden; color: #49345d; text-decoration: none; font: inherit;
  text-align: center; cursor: pointer; -webkit-tap-highlight-color: transparent;
  box-shadow: 0 4px 0 #e1cce9, 0 7px 16px #71518419;
  transition: transform .18s ease, box-shadow .18s ease;
}
.game-choice-social { background:#fff1ce; color:#754827; box-shadow:0 4px #f4cd82; }
.game-choice-math { background: #f9eaff; }
.game-choice-map { background: #e6f9ee; color: #24574e; box-shadow: 0 4px 0 #c5e3d4, 0 7px 16px #315c4819; }
.game-choice img { display: block; width: 100%; height: auto; aspect-ratio: 8 / 5; object-fit: contain; }
.game-choice-title { display: block; font-size: clamp(1.05rem, 4vw, 1.4rem); line-height: 1.5; font-weight: 800; margin-top: .35rem; padding-inline: .25rem; }
.game-choice-caption { display: block; padding: 0 .3rem; font-size: .85rem; line-height: 1.5; }
.game-choice:focus-visible { outline: 3px solid #194e67; outline-offset: 4px; }
.game-choice:active:not(:disabled) { transform: scale(.97); }
.game-choice:disabled { opacity: .7; cursor: wait; }
.game-tip { color: #675a72; font-size: .9rem; }
@media (hover: hover) { .game-choice:hover:not(:disabled) { transform: translateY(-4px); } }
@media (max-width: 360px) { .game-choices { grid-template-columns: 1fr; } }
@media (prefers-reduced-motion: reduce) { .game-choice { transition: none; } .game-choice:hover:not(:disabled), .game-choice:active:not(:disabled) { transform: none; } }
</style>
