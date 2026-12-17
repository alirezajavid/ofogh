<script setup>
import BackButton from './BackButton.vue'
import { computed, ref, watch, onMounted } from 'vue'
import { api, fa } from './api'
import predictionPicture from './assets/game-prediction.svg'
import energyPicture from './assets/game-energy.svg'
const props = defineProps({ token: String, kind: String })
const prediction = [
 ['☁️','ابرهای تیره در آسمان دیده می‌شوند. چه پیش‌بینی می‌کنی؟',['احتمال باران بیشتر است','حتما برف می‌آید','خورشید خاموش می‌شود'],0,'ابرهای تیره نشانه احتمال بارش هستند، نه دلیل قطعی.'],
 ['🧊','دو تکه یخ هم‌اندازه داریم. یکی در اتاق گرم و دیگری در یخچال است. کدام زودتر آب می‌شود؟',['یخ در یخچال','یخ در اتاق گرم','هیچ‌کدام'],1,'گرمای بیشتر معمولا یخ را زودتر آب می‌کند.'],
 ['🌱','دو گیاه یکسان داریم؛ به یکی آب کافی می‌دهیم و به دیگری نه. چه پیش‌بینی می‌کنی؟',['هر دو همیشه یکسان رشد می‌کنند','گیاه بی‌آب بهتر رشد می‌کند','گیاه دارای آب کافی بهتر رشد می‌کند'],2,'گیاه برای رشد به آب نیاز دارد.'],
 ['🎲','یک تاس سالم را می‌اندازیم. بدون دیدن آن می‌گویی عدد ۶ می‌آید. این چیست؟',['حدس','مشاهده نتیجه','اندازه‌گیری'],0,'بدون شاهدی برای انتخاب عدد ۶، این یک حدس است.'],
 ['🧻','دو دستمال یکسان داریم؛ یکی را باز می‌کنیم و یکی را مچاله. در هوای یکسان کدام زودتر خشک می‌شود؟',['مچاله','باز شده','هیچ تفاوتی ندارد'],1,'سطح بیشتری از دستمال باز با هوا تماس دارد.'],
 ['🧪','برای بررسی پیش‌بینی آب شدن یخ چه کنیم؟',['فقط دوباره حدس بزنیم','نتیجه را از قبل قطعی بدانیم','با دو یخ هم‌اندازه آزمایش و زمان را ثبت کنیم'],2,'پیش‌بینی علمی را می‌توان با مشاهده و آزمایش بررسی کرد.'],
 ['🌦️','پیش‌بینی باران کردیم ولی باران نیامد. چه کنیم؟',['شواهد را دوباره بررسی کنیم','نتیجه را پنهان کنیم','بگوییم هر پیش‌بینی قطعی است'],0,'پیش‌بینی ممکن است نادرست باشد؛ از نتیجه یاد می‌گیریم.'],
 ['🛝','دو توپ یکسان از دو سطح شیب‌دار هم‌جنس با ارتفاع متفاوت رها می‌شوند. کدام معمولا در پایین سطح سریع‌تر است؟',['سطح کوتاه‌تر','سطح بلندتر','هیچ‌کدام حرکت نمی‌کند'],1,'توپ بالاتر انرژی ذخیره‌شده گرانشی بیشتری دارد.']
]
const energy = [
 ['☀️','خورشید به زمین چه انرژی‌هایی می‌رساند؟',['نور و گرما','فقط صدا','فقط برق'],0,'نور خورشید می‌تواند سطح زمین را گرم کند.'],
 ['💡','در لامپ روشن، انرژی الکتریکی به چه تبدیل می‌شود؟',['فقط حرکت','نور و مقداری گرما','فقط صدا'],1,'لامپ نور تولید می‌کند و مقداری انرژی هم به گرما تبدیل می‌شود.'],
 ['🌀','پنکه با برق کار می‌کند. مهم‌ترین تبدیل انرژی آن چیست؟',['نور به برق','صدا به نور','برق به حرکت'],2,'موتور پنکه پره‌ها را می‌چرخاند؛ کمی صدا و گرما هم تولید می‌شود.'],
 ['🍎','بدن برای دویدن از چه انرژی‌ای استفاده می‌کند؟',['انرژی شیمیایی غذا','نور لامپ','صدای بلند'],0,'بدن انرژی غذا را به حرکت و گرما تبدیل می‌کند.'],
 ['🌬️','توربین بادی چگونه برق تولید می‌کند؟',['گرما را به غذا تبدیل می‌کند','انرژی حرکت باد را به برق تبدیل می‌کند','نور را به صدا تبدیل می‌کند'],1,'باد پره‌ها را می‌چرخاند و مولد برق تولید می‌کند.'],
 ['🔋','چراغ‌قوه باتری‌دار چه زنجیره‌ای دارد؟',['نور ← صدا','حرکت ← غذا','انرژی شیمیایی باتری، برق، نور و گرما'],2,'باتری انرژی شیمیایی را به انرژی الکتریکی تبدیل می‌کند.'],
 ['🥁','وقتی به طبل ضربه می‌زنیم چه رخ می‌دهد؟',['بخشی از انرژی حرکت به صدا تبدیل می‌شود','صدا ناپدید می‌شود','برق تولید می‌شود'],0,'لرزش پوست طبل باعث ایجاد صدا می‌شود.'],
 ['🌿','گیاه با کمک نور خورشید چه می‌کند؟',['صدا تولید می‌کند','انرژی را در مواد غذایی ذخیره می‌کند','نور را به باد تبدیل می‌کند'],1,'گیاه در فتوسنتز انرژی نور را به انرژی شیمیایی تبدیل می‌کند.'],
 ['🚲','ترمز دوچرخه هنگام حرکت چه تبدیلی ایجاد می‌کند؟',['گرما به نور','برق به غذا','بخشی از انرژی حرکت به گرما'],2,'اصطکاک ترمز باعث گرم شدن قطعات می‌شود.'],
 ['💧','آب جاری سد می‌تواند چه تبدیلی ایجاد کند؟',['حرکت آب به چرخش توربین و سپس برق','صدا به غذا','نور به حرکت ماه'],0,'آب توربین را می‌چرخاند و مولد انرژی الکتریکی تولید می‌کند.']
]
const isEnergy = computed(() => props.kind === 'energy')
const questions = computed(() => isEnergy.value ? energy : prediction)
const index = ref(0), selected = ref(null), score = ref(0), finished = ref(false)
const q = computed(() => questions.value[index.value])
const path = '/play/' + encodeURIComponent(props.token)
const run = ref(null), busy = ref(false), error = ref('')
async function begin() {
  if (busy.value) return
  busy.value = true; error.value = ''; run.value = null
  try { await api('/session'); run.value = (await api(path + '/quiz/start', { game: isEnergy.value ? 'energy' : 'prediction' })).run }
  catch(e) { error.value = e.message } finally { busy.value = false }
}
async function pick(i) {
  if (selected.value !== null || finished.value || busy.value || !run.value) return
  busy.value = true; error.value = ''
  try {
    const data = await api(path + '/quiz/answer', {run: run.value, position:index.value, answer:String(i)})
    selected.value = Number(data.answer)
    if(data.correct) score.value++
  } catch(e) { error.value = e.message } finally { busy.value = false }
}
function next() { if (selected.value === null) return; if(index.value === questions.value.length - 1) finished.value = true; else { index.value++; selected.value = null } }
function restart() { index.value = 0; selected.value = null; score.value = 0; finished.value = false; begin() }
onMounted(begin)
watch(() => props.kind, restart)
</script>
<template>
  <main class="layout player child-layout science" dir="rtl">
    <section class="panel stack">
      <header class="split"><h1>{{ isEnergy ? 'ماجراجویی انرژی' : 'کارآگاه کوچک علوم' }}</h1><BackButton :to="path + '/science'" label="بازگشت به کارگاه علوم" /></header>
      <img class="hero" :src="isEnergy ? energyPicture : predictionPicture" alt="" />
      <p>{{ isEnergy ? 'بیا کشف کنیم انرژی چطور از شکلی به شکل دیگر تبدیل می‌شود.' : 'حدس بدون شاهد با پیش‌بینی بر اساس شواهد فرق دارد. پیش‌بینی را با آزمایش بررسی می‌کنیم.' }}</p>
      <p v-if="error" class="notice error" role="alert">{{ error }}</p>
      <q-spinner v-if="busy && !run" size="2rem" />
      <q-btn v-else-if="!run" color="primary" label="شروع دوباره" @click="begin" />
      <template v-else-if="!finished">
        <div class="split"><span>مرحله {{ fa(index + 1) }} از {{ fa(questions.length) }}</span><strong>⭐ {{ fa(score) }}</strong></div>
        <progress :value="index + (selected !== null ? 1 : 0)" :max="questions.length"></progress>
        <div class="scene" aria-hidden="true">{{ q[0] }}</div>
        <h2>{{ q[1] }}</h2>
        <button v-for="(option,i) in q[2]" :key="i" class="option" :class="{ correct: selected !== null && i === q[3], wrong: selected === i && i !== q[3] }" :disabled="selected !== null || busy" @click="pick(i)">{{ option }}</button>
        <div v-if="selected !== null" class="explanation" role="status"><strong>{{ selected === q[3] ? 'آفرین دانشمند کوچک! ⭐' : 'بیا با هم کشف کنیم!' }}</strong><p>{{ q[4] }}</p></div>
        <q-btn v-if="selected !== null" color="primary" label="ادامه ماجراجویی" @click="next" />
      </template>
      <template v-else>
        <h2>🎉 ماجراجویی تمام شد!</h2><p>{{ fa(score) }} پاسخ درست از {{ fa(questions.length) }} سؤال</p>
        <q-btn color="primary" label="دوباره بازی کن" @click="restart" />
      </template>
    </section>
  </main>
</template>
<style scoped>
.science h1 { font-size:1.35rem; margin:0; }
.science h2 { font-size:1.2rem; line-height:1.7; margin:0; }
.hero { width:100%; max-height:190px; object-fit:contain; }
.scene { text-align:center; font-size:4.5rem; background:linear-gradient(135deg,#dff5ff,#fff0ca); border-radius:1.2rem; padding:.6rem; }
.option { font:inherit; font-size:1.1rem; padding:.8rem; min-height:52px; border:2px solid #b5dce7; border-radius:1rem; background:#f0fbff; color:#193d55; cursor:pointer; }
.option.correct { background:#d8f6dd; border-color:#37824c; }
.option.wrong { background:#fff0dd; border-color:#d59042; }
.explanation { padding:.8rem; border-radius:1rem; background:#fff6d8; color:#493d23; }
.science progress { width:100%; accent-color:#448c75; }
</style>
