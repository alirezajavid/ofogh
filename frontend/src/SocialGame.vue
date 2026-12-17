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
  ['ساخت ابزار سنگی', 'شاخه‌های افتاده رو برای ساختن سرپناه جمع کردیم. برای بریدن شاخه‌ها کدوم ابزار رو بسازیم؟',
    ['🪵 چوب صاف', '🪨 تبر با لبهٔ سنگی تیز', '🧺 سبد حصیری'], 1,
    'تبرمون آماده شد! آدم‌ها سنگ رو تراشیدن و ابزار ساختن تا کارهایی مثل بریدن چوب آسون‌تر بشه.',
    'به لبهٔ ابزار فکر کن. برای بریدن شاخه باید تیز باشه یا گرد؟'],
  ['کشف آتش', 'رعد و برق به درختی خورد و آتش روشن شد. مردم فهمیدن آتش گرما می‌ده. چه استفادهٔ دیگه‌ای ازش کردن؟',
    ['🍲 پختن غذا', '💧 آبیاری زمین', '🌿 سبز کردن دانه‌ها'], 0,
    'آدم‌ها آتش رو در طبیعت دیدن و کم‌کم یاد گرفتن ازش برای گرما، روشنایی و پختن غذا استفاده کنن.',
    'با گرمای آتش چه تغییری می‌تونیم در غذای خام به وجود بیاریم؟'],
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
  ['اختراع چرخ', 'سبدهای گندم سنگینن! زیر گاری چی بذاریم تا بار راحت‌تر روی راه حرکت کنه؟',
    ['🟫 تخته‌های مربعی', '🛞 چرخ‌های گرد روی محور', '🧱 آجرهای سنگین'], 1,
    'گاری راه افتاد! چرخ‌ها دور محور می‌چرخن و جابه‌جایی بار رو آسون‌تر می‌کنن. حالا می‌تونیم گندم رو به بازار ببریم.',
    'کدوم شکل بدون گیر کردن گوشه‌هاش روی زمین می‌غلته؟'],
  ['بازار روستا', 'سفالگر گندم می‌خواد و ما کوزه لازم داریم. پول هم نداریم. چی بهش بدیم؟',
    ['🪵 دستهٔ چوبی', '🏺 کوزهٔ شکسته', '🌾 گندم اضافهٔ انبار'], 2,
    'گندم دادیم و کوزه گرفتیم. این یعنی مبادلهٔ کالا با کالا. بازارمون رونق گرفت!',
    'به نیاز هر دو طرف فکر کن. سفالگر برای پخت نان چی می‌خواد؟'],
  ['شهر کنار رود', 'روستامون کنار رود بزرگ و پرجمعیت شده و به شهر تبدیل شده! سر آب نوبت‌ها به هم می‌خوره. چه قانونی بذاریم؟',
    ['💧 برای هر محله نوبت آب تعیین کنیم', '🏃 هرکس زودتر رسید همهٔ آب رو ببره', '🚧 راه آب رو ببندیم'], 0,
    'شهرمون آماده‌ست! بعضی روستاهای کنار رودهای پرآب با زیاد شدن جمعیت به شهر تبدیل شدن. مردم برای ادارهٔ شهر به قانون نیاز داشتن.',
    'باید آب به همهٔ محله‌ها برسه. چطور می‌تونیم جلوی دعوا رو بگیریم؟']
]
const key = 'ofogh:valley:v2:' + props.token
function restore() {
  try {
    const saved = localStorage.getItem(key)
    if (saved === null) {
      // Keep completed milestones from the original ten-stage story.
      const old = Number(localStorage.getItem('ofogh:valley:v1:' + props.token))
      return [0, 1, 2, 4, 5, 6, 7, 8, 9, 11, 12][old] ?? 0
    }
    const n = Number(saved)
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
  [14,47], [23,72], [19,55], [30,86], [44,76],
  [61,46], [35,48], [55,56], [43,57], [47,88], [65,76], [50,29]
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
  if (!level.value) { try { localStorage.setItem(key, '0') } catch {} }
}
const actions = ['میوه‌ها رو جمع کن','تبر سنگی رو بردار','آتشِ کنار غار رو ببین','گوسفند رو به چراگاه بیار','دانه‌ها رو بکار','خونه بساز','همسایه‌ها رو دعوت کن','گندم رو انبار کن','کارگاه بساز','چرخ‌ها رو به گاری وصل کن','بازار رو راه بنداز','دروازهٔ شهر رو بساز']
const spot = computed(() => targets[level.value])
</script>
<template>
  <main dir="rtl" class="valley">
    <header><div><small>مطالعات اجتماعی · چهارم</small><h1>از غار تا شهر</h1></div><router-link :to="root">بازگشت به بازی‌ها</router-link></header>
    <div class="rotate"><span aria-hidden="true">📱</span>گوشی رو افقی کن تا دنیای رها رو بزرگ‌تر ببینی!</div>
    <div class="trail" :aria-label="fa(built) + ' مرحله کامل شده'">
      <i v-for="i in missions.length" :key="i" :class="{done:i<=built, active:i===built+1}"></i>
    </div>
    <div class="land">
      <ValleyScene :level="built"/>
      <template v-if="!task"><b v-for="i in 24" :key="i" aria-hidden="true" :style="{left:(i*37%99)+'%',animationDelay:i*.055+'s'}">{{ i%2 ? "⭐" : "🌸" }}</b></template>
      <button v-if="placing" class="spot" :aria-label="actions[level]" :style="{left:spot[0]+'%',top:spot[1]+'%'}" @click="place">＋</button>
    </div>
    <section v-if="task" :key="level" aria-live="polite">
      <strong>مرحلهٔ {{ fa(level+1) }} از {{ fa(missions.length) }} · {{ task[0] }}</strong>
      <template v-if="won">
        <p>⭐ {{ task[4] }}</p>
        <button class="next" @click="advance">{{ built===missions.length ? 'جشن شهر ما' : 'بریم مرحلهٔ بعد' }}</button>
      </template>
      <p v-else-if="placing">روی علامت ➕ در تصویر بزن و {{ actions[level] }}!</p>
      <template v-else>
        <p>{{ task[1] }}</p>
        <aside v-if="wrong>=0">💡 {{ task[5] }}</aside>
        <button v-for="(answer,i) in task[2]" :key="answer" :class="{miss:wrong===i}" @click="choose(i)">{{ answer }}</button>
      </template>
    </section>
    <section v-else>
      <strong>🏆 شهرساز کوچولو، هر {{ fa(missions.length) }} مرحله رو گذروندی!</strong>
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
.rotate{display:none}
@media (orientation:portrait) and (max-width:820px){
  .rotate{display:flex;align-items:center;justify-content:center;gap:12px;padding:7px 10px;margin-top:6px;border-radius:14px;color:#663c17;background:#ffedaf;font-size:.92rem}
  .rotate span{font-size:1.35rem;transform:rotate(-90deg)}
}
@media (prefers-reduced-motion:no-preference){
  .rotate span{animation:turnPhone 2.4s ease-in-out 3}
}
@keyframes turnPhone{0%,15%{transform:rotate(0)}65%,100%{transform:rotate(-90deg)}}
@media (orientation:landscape) and (min-width:540px){
  .valley{display:grid;grid-template-columns: minmax(245px,39%) 1fr;grid-template-rows:auto auto 1fr;column-gap:10px;max-width:1180px;padding:8px max(10px,env(safe-area-inset-left),env(safe-area-inset-right));align-items:start}
  header,.trail{grid-column:1/-1}
  header div{display:flex;align-items:center;gap:14px;flex-direction:row-reverse}
  h1{font-size:1.18rem}
  .trail{margin:5px 0 8px}
  .land{grid-column:2;grid-row:3;width:min(100%,calc((100dvh - 74px)*1.6));justify-self:center;align-self:start;border-radius:20px;position:sticky;top:6px}
  section{grid-column:1;grid-row:3;border-radius:18px;gap:7px;padding:10px}
  @media(max-height:500px){
    .valley{font-size:clamp(14px,4dvh,17px);line-height:1.4;padding-block:4px}
    .land{width:min(100%,calc((100dvh - 62px)*1.6))}
    section{gap:6px;padding:8px}
    button{min-height:40px;padding:5px 8px}
    strong{font-size:1.05em}
    small,a{font-size:.85em}
  }
}
</style>
