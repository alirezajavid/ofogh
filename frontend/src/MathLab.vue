<script setup>
import { computed, onMounted, ref } from 'vue'
import { api, fa } from './api'
import AreaTiles from './AreaTiles.vue'
import FractionShape from './FractionShape.vue'

const props = defineProps({ token: String, division: Boolean, area: Boolean })
const path = '/play/' + encodeURIComponent(props.token)
const player = ref(null), question = ref(null), busy = ref(false), error = ref('')
const feedback = ref(''), hint = ref(''), model = ref(null)
const visibleSkills = computed(() => props.area ? ['area'] : props.division ? ['division'] : ['color'])
const menuLabel = computed(() => props.area ? 'بازگشت به منوی کاشی‌کاری' : props.division ? 'بازگشت به منوی تقسیم‌ها' : 'بازگشت به منوی کسرها')
let modelQuestionId = null
const selected = ref([]), number = ref(''), numerator = ref(''), denominator = ref(''), comparison = ref(null), shares = ref([])
const step = computed(() => question.value?.step)
const models = ['rectangle', 'chocolate', 'pizza', 'axis']
function randomModel(questionId) {
  if (modelQuestionId === questionId && model.value) return
  const choices = models.filter(item => item !== model.value)
  model.value = choices[Math.floor(Math.random() * choices.length)]
  modelQuestionId = questionId
}
const digits = value => String(value).replace(/[۰-۹]/g, c => '۰۱۲۳۴۵۶۷۸۹'.indexOf(c)).replace(/[٠-٩]/g, c => '٠١٢٣٤٥٦٧٨٩'.indexOf(c))
const integer = value => /^\d+$/.test(digits(value)) && Number(digits(value)) <= (props.area ? 10000 : 100) ? Number(digits(value)) : null
const expressionTokens = computed(() => {
  const raw = question.value?.expression || ''
  return (raw.match(/\d+\/\d+|\?\/\d+|\d+\/\?|\d+|[^\s]/g) || []).map(token => {
    if (token.includes('/')) {
      const [top, bottom] = token.split('/')
      return { type: 'fraction', top: top === '?' ? top : fa(top), bottom: bottom === '?' ? bottom : fa(bottom) }
    }
    return { type: 'text', value: /^\d+$/.test(token) ? fa(token) : token }
  })
})
const remaining = computed(() => (step.value?.total || 0) - shares.value.reduce((sum,n) => sum+n, 0))
const answer = computed(() => {
  switch (step.value?.kind) {
    case 'area_cut': return integer(number.value) === null ? null : [integer(number.value)]
    case 'cells': return selected.value
    case 'partition':
    case 'number': return integer(number.value) === null ? null : [integer(number.value)]
    case 'fraction': return integer(numerator.value) === null || !integer(denominator.value) ? null : [integer(numerator.value), integer(denominator.value)]
    case 'compare': return comparison.value === null ? null : [comparison.value]
    case 'share': return shares.value
    default: return null
  }
})
async function run(task) {
  if (busy.value) return
  busy.value = true; error.value = ''
  try { await task() } catch(e) { error.value = e.message } finally { busy.value = false }
}
function load() { return run(async () => { await api('/session'); player.value = await api(path + '/lab') }) }
onMounted(load)
function reset() {
  selected.value = []; number.value = ''; numerator.value = ''; denominator.value = ''; comparison.value = null
  shares.value = Array.from({length:step.value?.groups || 0}, () => 0)
  hint.value = ''
}
function start(skill) {
  return run(async () => {
    question.value = await api(path + '/lab/start', {skill})
    randomModel(question.value.id)
    feedback.value = ''; reset()
  })
}
function toggle(i) {
  if (busy.value || step.value?.kind !== 'cells') return
  const allowed = step.value.mode === 'remove' ? i < step.value.painted : i >= step.value.painted
  if (!allowed) return
  selected.value = selected.value.includes(i) ? selected.value.filter(n => n !== i) : [...selected.value,i]
}
function share(i, delta) {
  if (busy.value || (delta > 0 && remaining.value <= 0) || shares.value[i] + delta < 0) return
  shares.value[i] += delta
}
function act(isHint) {
  return run(async () => {
    const data = {id:question.value.id,index:question.value.index}
    if (!isHint) data.answer = answer.value
    const next = await api(path + '/lab/' + (isHint ? 'hint' : 'answer'), data)
    const changed = question.value.index !== next.index
    question.value = next
    if (changed) reset()
    if (next.feedback === 'hint') hint.value = next.hint
    feedback.value = {correct:props.area ? 'آفرین ' + player.value.first_name + '! ادامه بده.' : 'آفرین! مرحله بعدی را امتحان کن.', wrong:'هنوز درست نشده. دوباره با دقت امتحان کن؛ اگر خواستی راهنمایی بگیر.', resume:'مرحله ذخیره‌شده بارگذاری شد.', hint:''}[next.feedback] || ''
    if (next.finished) player.value = await api(path + '/lab')
  })
}
function menu() { question.value = null; feedback.value = ''; hint.value = '' }
</script>

<template>
  <main class="layout player math-lab" dir="rtl">
    <header class="lab-header">
      <div><small>مدرسه افق</small><h1>{{ area ? 'کاشی‌کار مدرسه' : division ? 'بازی تقسیم‌ها 🍬' : 'بازی رنگ‌آمیزی کسرها 🎨' }}</h1></div>
      <q-btn flat label="بازگشت" :to="path + '/math'" />
    </header>
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <q-spinner v-if="busy && !player" size="2rem" />
    <q-btn v-if="!player && error" label="تلاش دوباره" @click="load" />
    <section v-if="player && !question" class="stack">
      <h2>سلام {{ area ? player.first_name : player.nickname }}! 🌻</h2>
      <p>{{ area ? 'حیاط مدرسه را با کاشی‌های رنگی کامل کن!' : division ? 'آب‌نبات‌ها را به طور مساوی تقسیم کن و باقی‌مانده را پیدا کن!' : 'با رنگ‌آمیزی شکل‌های مختلف، کسرها را یاد بگیر. هر تمرین یک شکل تازه دارد!' }}</p>
      <div class="lab-menu">
        <button v-for="skill in visibleSkills" :key="skill" :disabled="busy" @click="start(skill)">
          <strong>{{ player.skills[skill] }}</strong><small>{{ fa(player.progress[skill] || 0) }} تمرین کامل شده</small>
        </button>
      </div>
    </section>
    <section v-else-if="question" class="lab-panel stack">
      <div class="split">
        <q-btn flat :label="menuLabel" :disable="busy" @click="menu" />
        <span>{{ player.skills[question.skill] }}</span>
      </div>
      <template v-if="question.finished">
        <div class="lab-star" aria-hidden="true">🌟</div>
        <h2>{{ question.improved ? 'آفرین! این بار بدون کمک حل کردی؛ پیشرفت کردی!' : 'آفرین! تمرین را کامل کردی.' }}</h2>
        <p>هر تمرین یک کشف تازه است.</p>
        <q-btn color="primary" label="تمرین بعدی" :loading="busy" @click="start(question.skill)" />
        <q-btn outline :label="menuLabel" @click="menu" />
      </template>
      <template v-else-if="step">
        <q-linear-progress rounded size="12px" :value="question.index / question.total" color="secondary" />
        <p>مرحله {{ fa(question.index + 1) }} از {{ fa(question.total) }} <span v-if="question.review">· مرور تمرین قبلی</span></p>
        <div v-if="expressionTokens.length" class="lab-equation" dir="ltr">
          <template v-for="(token, i) in expressionTokens" :key="i">
            <span v-if="token.type === 'fraction'" class="equation-fraction" :aria-label="token.top + ' روی ' + token.bottom">
              <span class="fraction-numerator">{{ token.top }}</span>
              <span class="fraction-denominator">{{ token.bottom }}</span>
            </span>
            <span v-else>{{ token.value }}</span>
          </template>
        </div>
        <h2>{{ area ? player.first_name + ' جان، ' : '' }}{{ step.prompt }}</h2>
        <AreaTiles v-if="area" :step="step" :selected="integer(number)" @cut="number=String($event)" />
        <FractionShape v-for="(bar,i) in step.bars || []" :key="question.id+'-'+question.index+'-'+i" :parts="bar.parts" :painted="bar.painted" :model="model" />
        <FractionShape v-if="step.kind === 'partition'" :parts="Math.min(15, Math.max(1, integer(number) || 1))" :model="model" />
        <FractionShape v-if="step.kind === 'cells'" :parts="step.parts" :painted="step.painted" :mode="step.mode" :selected="selected" :model="model" :interactive="!busy" @toggle="toggle" />
        <p v-if="step.kind === 'cells'">تعداد قسمت‌های انتخاب‌شده: {{ fa(selected.length) }}</p>
        <template v-if="step.kind === 'share' || step.groups">
          <div class="lab-candies" aria-live="polite">
            <span v-for="n in (step.kind === 'share' ? remaining : step.total-step.distributed*step.groups)" :key="n">🍬</span>
            <p>باقی‌مانده: {{ fa(step.kind === 'share' ? remaining : step.total-step.distributed*step.groups) }}</p>
          </div>
          <div class="lab-bowls">
            <div v-for="i in step.groups" :key="i" class="lab-bowl">
              <strong>ظرف {{ fa(i) }}</strong>
              <div><span v-for="n in (step.kind === 'share' ? shares[i-1] : step.distributed)" :key="n">🍬</span></div>
              <template v-if="step.kind === 'share'">
                <button :disabled="busy || remaining===0" @click="share(i-1,1)">یکی بده +</button>
                <button :disabled="busy || shares[i-1]===0" @click="share(i-1,-1)">یکی بردار −</button>
              </template>
            </div>
          </div>
        </template>
        <div v-if="step.kind === 'partition'" class="lab-models" dir="ltr">
          <button v-for="n in 15" :key="n" :class="{active:integer(number)===n}" :aria-pressed="integer(number)===n" @click="number=String(n)">{{ fa(n) }}</button>
        </div>
        <q-input v-if="step.kind === 'number'" v-model="number" outlined inputmode="numeric" label="عدد پاسخ"  :maxlength="area ? 4 : 3" @keyup.enter="answer && !busy && act(false)" />
        <div v-if="step.kind === 'fraction'" class="lab-fraction">
          <q-input v-model="numerator" outlined inputmode="numeric" label="صورت" maxlength="3" />
          <div class="lab-fraction-line"></div>
          <q-input v-model="denominator" outlined inputmode="numeric" label="مخرج" maxlength="3" @keyup.enter="answer && !busy && act(false)" />
        </div>
        <div v-if="step.kind === 'compare'" class="lab-models compare" dir="ltr">
          <button v-for="(symbol,i) in ['<','=','>']" :key="symbol" :class="{active:comparison===i}" :aria-pressed="comparison===i" @click="comparison=i">{{ symbol }}</button>
        </div>
        <p v-if="feedback" aria-live="polite" :class="['lab-feedback', {'lab-retry':feedback.startsWith('هنوز')}]">{{ feedback }}</p>
        <p v-if="hint" class="lab-hint" role="status">💡 {{ hint }}</p>
        <q-btn color="primary" label="بررسی پاسخ" :loading="busy" :disable="answer===null" @click="act(false)" />
        <q-btn outline color="secondary" label="یک راهنمایی می‌خواهم" :disable="busy" @click="act(true)" />
      </template>
    </section>
  </main>
</template>

<style scoped>
.math-lab{max-width:780px;min-height:100dvh;background:linear-gradient(155deg,#f9efff,#effcff 55%,#fff5df);padding-bottom:32px;color:#29334b}
.lab-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0}
.lab-header h1{font-size:clamp(1.45rem,5vw,2.1rem);margin:0;color:#563c91}
.lab-panel{background:white;border:2px solid #e8defc;border-radius:24px;padding:clamp(12px,4vw,25px);text-align:center;box-shadow:0 6px 20px #7753ae12}
.lab-panel h2{font-size:clamp(1.1rem,4.4vw,1.45rem);margin:0}
.lab-menu{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:12px}
.lab-menu button,.lab-models button,.lab-bowl button{font:inherit;cursor:pointer;background:white;color:#51348a;border:2px solid #dacbef;border-radius:14px;min-height:48px;padding:8px 12px}
.lab-menu button{display:grid;text-align:right;gap:6px;min-height:86px}
.lab-menu button:nth-child(3n+2){background:#e5f9f4}.lab-menu button:nth-child(3n+3){background:#fff4db}
.lab-menu small{color:#506078}
.lab-models{display:flex;flex-wrap:wrap;justify-content:center;gap:6px}
.lab-models .active{background:#e6d9ff;border-color:#7855b4;font-weight:bold}
.lab-equation{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:.45em;font-size:clamp(1.7rem,8vw,2.8rem);font-weight:bold;background:#f4efff;border-radius:16px;padding:16px;line-height:1.2}
.equation-fraction{display:inline-grid;grid-template-rows:auto auto;min-width:1.25em;text-align:center;line-height:1.1;vertical-align:middle}
.fraction-numerator{padding:0 .22em .12em;border-bottom:.065em solid currentColor}
.fraction-denominator{padding:.12em .22em 0}
.lab-fraction{display:grid;gap:5px;width:min(180px,100%);margin:auto}
.lab-fraction-line{height:3px;background:#563c91}
.compare button{font-size:1.6rem;min-width:60px}
.lab-feedback,.lab-hint{border-radius:14px;background:#e6f8ef;color:#226044;padding:12px;margin:0}
.lab-retry,.lab-hint{background:#fff3d4;color:#79510f}
.lab-star{font-size:5rem;animation:lab-pop .6s ease-out}
.lab-candies{background:#fff4da;border-radius:16px;padding:10px;font-size:1.45rem;min-height:80px}.lab-candies p{font-size:1rem;margin:0}
.lab-bowls{display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:8px}
.lab-bowl{border:2px solid #d6c6f4;border-radius:12px;padding:8px;background:#f9f4ff;display:grid;gap:5px}
.lab-bowl>div{min-height:42px;font-size:1.3rem}
button:disabled{opacity:.55;cursor:default}
@keyframes lab-pop{from{transform:scale(.5);opacity:.2}to{transform:scale(1);opacity:1}}
@media(prefers-reduced-motion:reduce){.lab-star{animation:none}}
</style>
