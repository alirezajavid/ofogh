<script setup>
import BackButton from './BackButton.vue'
import { computed, ref, onMounted } from 'vue'
import { api, fa } from './api'
import picture from './assets/game-punctuation.svg'
const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
const ready = ref(false), error = ref(''), run = ref(null), busy = ref(false)
async function begin() {
  if (busy.value) return
  busy.value = true; ready.value = false; error.value = ''; run.value = null
  try { await api('/session'); run.value = (await api(path + '/quiz/start', {game:'punctuation'})).run; ready.value = true }
  catch(e) { error.value = e.message } finally { busy.value = false }
}
onMounted(begin)
const marks = [
  { symbol: '.', name: 'نقطه', why: 'در پایان جمله خبری نقطه می‌گذاریم.' },
  { symbol: '،', name: 'ویرگول', why: 'برای جدا کردن اجزای یک فهرست و مکث کوتاه از ویرگول استفاده می‌کنیم.' },
  { symbol: '؟', name: 'علامت سؤال', why: 'در پایان جمله پرسشی علامت سؤال می‌گذاریم.' },
  { symbol: '!', name: 'علامت تعجب', why: 'برای نشان دادن شگفتی یا هیجان زیاد از علامت تعجب استفاده می‌کنیم.' },
  { symbol: ':', name: 'دو نقطه', why: 'پیش از نقل مستقیم سخن یا آوردن مثال‌ها دو نقطه می‌گذاریم.' },
  { symbol: '؛', name: 'نقطه‌ویرگول', why: 'برای جدا کردن دو جمله مستقل و مرتبط، گاهی از نقطه‌ویرگول استفاده می‌کنیم.' },
  { symbol: '«', name: 'گیومه باز', why: 'برای آغاز نقل مستقیم سخن از گیومه باز استفاده می‌کنیم.' },
  { symbol: '»', name: 'گیومه بسته', why: 'برای پایان نقل مستقیم سخن از گیومه بسته استفاده می‌کنیم.' }
]
// Each blank is represented by a separate answer; the text fragments retain natural RTL order.
const bank = [
  { parts:['پرندگان روی شاخه‌های درخت نشسته‌اند',''], answers:['.'] },
  { parts:['نام بهترین دوستت چیست',''], answers:['؟'] },
  { parts:['وای، چه رنگین‌کمان زیبایی',''], answers:['!'] },
  { parts:['در سبد میوه سیب',' گلابی و پرتقال گذاشتم.'], answers:['،'] },
  { parts:['معلم گفت',' «دفترهایتان را باز کنید.»'], answers:[':'] },
  { parts:['امروز در کتابخانه کتاب خواندم',''], answers:['.'] },
  { parts:['چرا برگ‌های بعضی درختان در پاییز زرد می‌شوند',''], answers:['؟'] },
  { parts:['آفرین، چه نقاشی زیبایی کشیدی',''], answers:['!'] },
  { parts:['برای نقاشی به مداد',' پاک‌کن',' کاغذ و مدادرنگی نیاز دارم.'], answers:['،','،'] },
  { parts:['وسایل مورد نیاز عبارت‌اند از',' قیچی، چسب و مقوا.'], answers:[':'] },
  { parts:['مادر گفت: ','وقت شام است.»'], answers:['«'] },
  { parts:['پدر گفت: «کتابت را بردار.',''], answers:['»'] },
  { parts:['ما هر روز به گیاهان باغچه آب می‌دهیم',''], answers:['.'] },
  { parts:['آیا تا به حال به باغ پرندگان رفته‌ای',''], answers:['؟'] },
  { parts:['چه خبر خوبی',''], answers:['!'] },
  { parts:['گنجشک',' کبوتر و بلبل از پرندگان هستند.'], answers:['،'] },
  { parts:['در این جمله از یک مکث بلندتر از ویرگول استفاده کن: هوا سرد بود',' با این حال، بچه‌ها به گردش رفتند.'], answers:['؛'] },
  { parts:['معلم پرسید',' «امروز چه کسی آماده خواندن درس است','»'], answers:[':','؟'] },
  { parts:['دوستم گفت: ','من فردا به خانه شما می‌آیم.',''], answers:['«','»'] },
  { parts:['برای سفر آماده شدیم',' لباس',' خوراکی و آب برداشتیم.'], answers:[':','،'] }
]
const order = ref([...bank]), index = ref(0), blank = ref(0), picks = ref([]), feedback = ref(null), score = ref(0), correctSentences = ref(0), finished = ref(false)
const question = computed(() => order.value[index.value])
const totalBlanks = bank.reduce((sum, item) => sum + item.answers.length, 0)
async function choose(mark) {
  if (feedback.value || finished.value || busy.value || !run.value) return
  busy.value = true; error.value = ''
  try {
    const position = order.value.slice(0,index.value).reduce((sum,item) => sum + item.answers.length, 0) + blank.value
    const data = await api(path + '/quiz/answer', {run:run.value, position, answer:mark.symbol})
    const expected = question.value.answers[blank.value]
    picks.value.push(data.answer)
    if (data.correct) score.value++
    feedback.value = { correct:data.correct, expected, why:marks.find(m => m.symbol === expected).why }
  } catch(e) { error.value = e.message } finally { busy.value = false }
}
function next() {
  if (!feedback.value) return
  if (blank.value + 1 < question.value.answers.length) {
    blank.value++; feedback.value = null; return
  }
  if (picks.value.every((p,i) => p === question.value.answers[i])) correctSentences.value++
  if (index.value + 1 === order.value.length) { finished.value = true; return }
  index.value++; blank.value = 0; picks.value = []; feedback.value = null
}
function restart() {
  order.value = [...bank]; index.value = 0; blank.value = 0; picks.value = []; feedback.value = null; score.value = 0; correctSentences.value = 0; finished.value = false; begin()
}
</script>
<template>
  <main class="layout player child-layout punctuation" dir="rtl">
    <section class="panel stack">
      <header class="split"><h1>جشن نشانه‌های نگارشی</h1><BackButton :to="path" label="بازگشت به بازی‌ها" /></header>
      <p v-if="error" class="notice error" role="alert">{{ error }}</p>
      <q-spinner v-if="!ready && busy" size="2rem" />
      <q-btn v-else-if="!ready" color="primary" label="شروع دوباره" @click="begin" />
      <template v-else>
        <img :src="picture" alt="" class="hero" />
        <template v-if="!finished">
          <div class="split"><strong>جمله {{ fa(index + 1) }} از {{ fa(order.length) }}</strong><strong>⭐ {{ fa(score) }}</strong></div>
          <progress :value="index" :max="order.length" aria-label="پیشرفت بازی"></progress>
          <p>علامت مناسب را برای جای خالی رنگی انتخاب کن.</p>
          <div class="sentence" aria-live="polite">
            <template v-for="(part,i) in question.parts" :key="i">{{ part }}<span v-if="i < question.answers.length" class="blank" :class="{ active: i === blank && !feedback, right: i <= blank && picks[i] === question.answers[i], corrected: i <= blank && picks[i] !== undefined && picks[i] !== question.answers[i] }">{{ picks[i] !== undefined ? question.answers[i] : '…' }}</span></template>
          </div>
          <div class="marks" aria-label="نشانه‌های نگارشی">
            <button v-for="mark in marks" :key="mark.symbol" :disabled="!!feedback || busy" :class="{ chosen: feedback && picks[blank] === mark.symbol, answer: feedback && feedback.expected === mark.symbol }" @click="choose(mark)">
              <strong>{{ mark.symbol }}</strong><span>{{ mark.name }}</span>
            </button>
          </div>
          <div v-if="feedback" class="feedback-box" role="status">
            <strong>{{ feedback.correct ? 'آفرین! درست انتخاب کردی ⭐' : 'اشکالی ندارد، نشانه درست: ' + feedback.expected }}</strong>
            <p>{{ feedback.why }}</p>
          </div>
          <q-btn v-if="feedback" color="primary" :label="blank + 1 < question.answers.length ? 'جای خالی بعدی' : index + 1 === order.length ? 'دیدن نتیجه' : 'جمله بعدی'" @click="next" />
        </template>
        <template v-else>
          <h2>🎉 آفرین نویسنده کوچک!</h2>
          <p>{{ fa(correctSentences) }} جمله کاملا درست از {{ fa(order.length) }} جمله</p>
          <p>{{ fa(score) }} نشانه درست از {{ fa(totalBlanks) }} نشانه</p>
          <q-btn color="primary" label="دوباره بازی کن" @click="restart" />
        </template>
      </template>
    </section>
  </main>
</template>
<style scoped>
.punctuation h1 { font-size:1.35rem; margin:0; }
.hero { width:100%; max-height:155px; object-fit:contain; }
.punctuation progress { width:100%; accent-color:#a85c98; }
.sentence { padding:1rem .75rem; background:#fff5da; border-radius:1rem; font-size:clamp(1.25rem,5vw,1.8rem); line-height:2.4; text-align:right; }
.blank { display:inline-flex; align-items:center; justify-content:center; min-width:1.65em; min-height:1.6em; border:2px dashed #bda7c8; border-radius:.45em; background:#fff; vertical-align:middle; line-height:1.2; margin-inline:.08em; }
.blank.active { border:2px solid #9454b4; background:#f0d9ff; }
.blank.right { border-color:#438253; background:#dbf5df; }
.blank.corrected { border-color:#b67832; background:#ffedc8; }
.marks { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.45rem; }
.marks button { font:inherit; color:#523969; min-height:76px; background:#f4eaff; border:2px solid #dfc9ed; border-radius:.85rem; display:flex; flex-direction:column; align-items:center; justify-content:center; cursor:pointer; padding:.25rem; }
.marks button strong { font-size:2rem; line-height:1.1; }
.marks button span { font-size:.8rem; }
.marks button.answer { background:#d8f6dd; border-color:#438253; }
.marks button.chosen:not(.answer) { background:#ffedc8; border-color:#b67832; }
.feedback-box { background:#fff5da; padding:.8rem; border-radius:1rem; }
.feedback-box p { margin:.3rem 0 0; }
@media(max-width:360px) { .marks { grid-template-columns:repeat(2,minmax(0,1fr)); } }
</style>
