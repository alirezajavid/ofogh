<script setup>
import { ref, computed } from 'vue'
import ValleyScene from './ValleyScene.vue'

const props = defineProps({ token: String })
const root = '/play/' + encodeURIComponent(props.token)
const missions = [
  ['پناهگاه', 'من رها هستم! شب نزدیکه و گرسنه‌ایم. کجا بمونیم؟',
    ['🌳 کنار درختِ میوه در دهانهٔ غار', '🌊 روی شن‌های وسط رود', '⛰️ بالای کوهِ بی‌گیاه'], 0,
    'در غار پناه گرفتیم و میوه چیدیم. وقتی غذا تمام بشه، باید باز هم دنبال غذا بگردیم.',
    'هم جای خشک و امن می‌خوایم، هم خوراکی. درخت سیب رو می‌بینی؟'],
  ['ابزار و آتش', 'با تبر سنگی هیزم آماده کردیم. چی کمک می‌کنه هم گرم بشیم، هم غذا بپزیم؟',
    ['🪨 دیوار سنگی', '🔥 آتش', '🧶 پوشش پشمی'], 1,
    'با ابزار سنگی چوب بریدیم و با آتش هم گرم شدیم و هم غذا پختیم.',
    'پوشش و دیوار جلوی سرما رو می‌گیرن. با کدوم می‌شه غذا پخت؟'],
  ['گلهٔ کوچک', 'چطور می‌تونیم به‌جای رفتن دنبال شکار، همیشه نزدیکمون شیر داشته باشیم؟',
    ['🏹 هر روز بریم شکار', '🏃 دنبال گله کوچ کنیم', '🐑 از گوسفندها مراقبت کنیم'], 2,
    'کم‌کم بعضی جانورها اهلی شدن. گوسفندها به ما شیر و پشم می‌دن.',
    'برای داشتن شیر، حیوان زنده و سالم باید کنارمون بمونه.'],
  ['راز دانه‌ها', 'ببین! جایی که دانه‌های گندم افتاده بودن، جوانه زده. با بقیهٔ دانه‌ها چی کار کنیم؟',
    ['🌱 چندتا رو در خاک مرطوب بکاریم', '🥣 همه رو آرد کنیم', '🧺 همه رو توی سبد نگه داریم'], 0,
    'جوانه زدند! با کاشتن و مراقبت از دانه‌ها، خودمون غذا تولید می‌کنیم.',
    'برای سبز شدن، دانه باید سالم بمونه و به آب و خاک برسه.'],
  ['اولین خانه', 'تا رسیدن گندم باید مرتب آبیاری کنیم. خونه رو کجا بسازیم؟',
    ['⛰️ پشت کوه دور از مزرعه', '🏡 نزدیک مزرعه و رود، دور از سیلاب', '💧 وسط مسیر رود'], 1,
    'برای مراقبت از کشتزار نزدیک آب و زمین موندیم. به این می‌گن یکجانشینی.',
    'اگر خیلی دور باشیم آبیاری سخته. اگر وسط رود باشیم آب خونه رو می‌بره!'],
  ['همسایه‌ها', 'یک خانواده به‌تنهایی نمی‌تونه هم زمین رو آبیاری کنه و هم از محصول مراقبت کنه. چه کنیم؟',
    ['🏕️ هر روز جابه‌جا بشیم', '🛖 هر خانواده خیلی دور زندگی کنه', '🏘️ کنار هم خونه بسازیم و کمک کنیم'], 2,
    'روستای ما ساخته شد! خانواده‌ها کنار هم ساکن شدن تا با همکاری کشاورزی کنن.',
    'کدوم کار کمک می‌کنه خانواده‌ها هر روز راحت به هم کمک کنن؟'],
  ['فصل برداشت', '۶ سبد گندم داریم. برای خوراک و کاشت بعدی ۴ سبد لازم داریم. چند سبد اضافه برای انبار مونده؟',
    ['🧺 ۲ سبد', '🧺 ۴ سبد', '🧺 ۶ سبد'], 0,
    'دو سبد اضافه رو در انبار خشک گذاشتیم. حالا غذا برای کسانی که کشاورزی نمی‌کنن هم داریم.',
    '۴ سبد رو کنار بذار و بقیه رو بشمار.'],
  ['تقسیم کار', 'غذا برای همه کافیه، ولی کوزه و ابزار کم داریم. چطور کارها رو تقسیم کنیم؟',
    ['🌾 همه کشاورز بشیم', '🏺 کشاورز، سفالگر و ابزارساز داشته باشیم', '🔨 همه ابزار بسازیم'], 1,
    'کارگاه ساخته شد! تولید غذای اضافه فرصت داد بعضی‌ها کارهای دیگه یاد بگیرن.',
    'اگر همه یک کار انجام بدن، چه کسی بقیهٔ چیزهایی رو که لازم داریم می‌سازه؟'],
  ['بازار روستا', 'سفالگر گندم می‌خواد و ما کوزه لازم داریم. پول هم نداریم. چی بهش بدیم؟',
    ['🪵 دستهٔ چوبی', '🏺 کوزهٔ شکسته', '🌾 گندم اضافهٔ انبار'], 2,
    'گندم دادیم و کوزه گرفتیم. این یعنی مبادلهٔ کالا با کالا. بازارمون رونق گرفت!',
    'به نیاز هر دو طرف فکر کن. سفالگر برای پخت نان چی می‌خواد؟'],
  ['شهر کنار رود', 'روستامون کنار رود بزرگ و پرجمعیت شده و به شهر تبدیل شده! سر آب نوبت‌ها به هم می‌خوره. چه قانونی بذاریم؟',
    ['💧 برای هر محله نوبت آب تعیین کنیم', '🏃 هرکس زودتر رسید همهٔ آب رو ببره', '🚧 راه آب رو ببندیم'], 0,
    'شهرمون آماده‌ست! بعضی روستاهای کنار رودهای پرآب با زیاد شدن جمعیت به شهر تبدیل شدن. مردم برای ادارهٔ شهر به قانون نیاز داشتن.',
    'باید آب به همهٔ محله‌ها برسه. چطور می‌تونیم جلوی دعوا رو بگیریم؟']
]
const key = 'ofogh:valley:v1:' + props.token
function restore() {
  try {
    const n = Number(localStorage.getItem(key))
    if (Number.isInteger(n) && n >= 0 && n <= missions.length) return n
  } catch {}
  return 0
}
const level = ref(restore())
const wrong = ref(-1)
const won = ref(false)
const task = computed(() => missions[level.value])
const built = computed(() => level.value + Number(won.value))
const fa = n => n.toLocaleString('fa-IR')
const targets = [
  [14,47], [19,57], [30,86], [44,76],
  [61,46], [35,48], [55,56], [43,57], [65,76], [50,29]
]
const placing = ref(false)
function choose(i) {
  if (won.value || placing.value) return
  if (i !== task.value[3]) { wrong.value = i; return }
  wrong.value = -1
  placing.value = true
}
function place() {
  if (!placing.value) return
  placing.value = false
  won.value = true
  try { localStorage.setItem(key, built.value) } catch {}
}
function advance() {
  level.value = task.value ? level.value + 1 : 0
  won.value = false
  wrong.value = -1
  if (!level.value) { try { localStorage.removeItem(key) } catch {} }
}
const actions = ['میوه‌ها رو جمع کن','آتش رو روشن کن','گوسفند رو به چراگاه بیار','دانه‌ها رو بکار','خونه بساز','همسایه‌ها رو دعوت کن','گندم رو انبار کن','کارگاه بساز','بازار رو راه بنداز','دروازهٔ شهر رو بساز']
const spot = computed(() => targets[level.value])
</script>
<template>
  <main dir="rtl" class="valley">
    <header><div><small>مطالعات اجتماعی · چهارم</small><h1>از غار تا شهر</h1></div><router-link :to="root">بازگشت به بازی‌ها</router-link></header>
    <div class="trail" :aria-label="fa(built) + ' مرحله کامل شده'">
      <i v-for="i in missions.length" :key="i" :class="{done:i<=built, active:i===built+1}"></i>
    </div>
    <div class="land">
      <ValleyScene :level="built"/>
      <template v-if="!task"><b v-for="i in 24" :key="i" aria-hidden="true" :style="{left:(i*37%99)+'%',animationDelay:i*.055+'s'}">{{ i%2 ? "⭐" : "🌸" }}</b></template>
      <button v-if="placing" class="spot" :aria-label="actions[level]" :style="{left:spot[0]+'%',top:spot[1]+'%'}" @click="place">＋</button>
    </div>
    <section v-if="task" :key="level" aria-live="polite">
      <strong>مرحلهٔ {{ fa(level+1) }} از ۱۰ · {{ task[0] }}</strong>
      <template v-if="won">
        <p>⭐ {{ task[4] }}</p>
        <button class="next" @click="advance">{{ built===10 ? 'جشن شهر ما' : 'بریم مرحلهٔ بعد' }}</button>
      </template>
      <p v-else-if="placing">روی علامت ➕ در تصویر بزن و {{ actions[level] }}!</p>
      <template v-else>
        <p>{{ task[1] }}</p>
        <aside v-if="wrong>=0">💡 {{ task[5] }}</aside>
        <button v-for="(answer,i) in task[2]" :key="answer" :class="{miss:wrong===i}" @click="choose(i)">{{ answer }}</button>
      </template>
    </section>
    <section v-else>
      <strong>🏆 شهرساز کوچولو، هر ۱۰ مرحله رو گذروندی!</strong>
      <p>برای مراقبت از کشتزارها موندیم و با همکاری هم روستا ساختیم. با غذای بیشتر، شغل‌های تازه پیدا شدن و دادوستد رونق گرفت. روستای کنار رودمون بزرگ شد و به شهر تبدیل شد.</p>
      <button class="next" @click="advance">یک بار دیگه بسازیم</button>
    </section>
  </main>
</template>
<style scoped>
.valley{max-width:620px;margin:auto;padding:12px;color:#23483f;font-weight:700;line-height:1.55}
header{display:flex;align-items:center;justify-content:space-between}
h1{margin:0;color:#754025;font-size:1.55rem}
small, a{font-size:.87rem;color:#23655e}
.trail{display:flex;gap:4px;margin:10px 0}
i{flex:1;background:#cfdfda;height:8px;border-radius:8px}
.done{background:#11967b}.active{background:#ffab32}
.land{position:relative;overflow:hidden;border-radius:25px 25px 0 0}
section{background:#fffaf0;border-radius:0 0 24px 24px;padding:14px;box-shadow:0 5px 0 #e4d3ad;display:grid;gap:9px}
strong{color:#995020;font-size:1.12rem}
button{color:#164d49;font-weight:bold;border:2px solid #a6d8cb;border-radius:15px;background:white;box-shadow:0 3px #a6d8cb;cursor:pointer;text-align:right;padding:8px 13px;min-height:46px}
button:active{transform:translateY(2px)}
.next{background:#107463;color:white;text-align:center;border-color:#096757;box-shadow:0 3px #095348}
aside,.miss{background:#ffedc4;color:#88421e;border-color:#efa950}
aside{padding:7px;border-radius:12px}
.spot{position:absolute;translate:-50% -50%;width:48px;height:48px;border-radius:50%;border:4px solid white;padding:0;text-align:center;background:#ffb72b;color:#583616;font:bold 29px sans-serif;animation:pulse 1s infinite}
.land b{position:absolute;top:-35px;animation:party 2.8s ease-in both}
@keyframes party{to{top:105%;transform:rotate(320deg)}}
@keyframes pulse{from{box-shadow:0 0 0 0 #fff}to{box-shadow:0 0 0 14px #fff0}}
@media(prefers-reduced-motion:reduce){.land b,.spot{animation:none}}
@media(max-height:760px){.valley{max-width:495px;padding:7px}section{padding:10px;gap:7px}}
</style>
