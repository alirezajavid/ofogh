<script setup>
import BackButton from './BackButton.vue'
import { ref, computed, onUnmounted } from 'vue'
import VictoryScene from './VictoryScene.vue'
import OutcomeScene from './OutcomeScene.vue'
import { outcomes } from './valleyOutcomes'
import ValleyScene from './ValleyScene.vue'

const props = defineProps({ token: String })
const root = '/play/' + encodeURIComponent(props.token)
const missions = [
  ['پناهگاه', 'من رها هستم! شب نزدیکه و گرسنه‌ایم. کجا بمونیم؟',
    ['🌳 کنار درختِ میوه در دهانه غار', '🌊 روی شن‌های وسط رود', '⛰️ بالای کوهِ بی‌گیاه'], 0,
    'در غار پناه گرفتیم و میوه چیدیم. وقتی غذا تمام بشه، باید باز هم دنبال غذا بگردیم.',
    'هم جای خشک و امن می‌خوایم، هم خوراکی. درخت سیب رو می‌بینی؟'],
  ['ساخت ابزار سنگی', 'شاخه‌های افتاده رو برای ساختن سرپناه جمع کردیم. برای بریدن شاخه‌ها کدوم ابزار رو بسازیم؟',
    ['🪵 چوب صاف', '🪨 تبر با لبه سنگی تیز', '🧺 سبد حصیری'], 1,
    'تبرمون آماده شد! آدم‌ها سنگ رو تراشیدن و ابزار ساختن تا کارهایی مثل بریدن چوب آسون‌تر بشه.',
    'به لبه ابزار فکر کن. برای بریدن شاخه باید تیز باشه یا گرد؟'],
  ['کشف آتش', 'رعد و برق به درختی خورد و آتش روشن شد. مردم فهمیدن آتش گرما می‌ده. چه استفاده دیگه‌ای ازش کردن؟',
    ['🍲 پختن غذا', '💧 آبیاری زمین', '🌿 سبز کردن دانه‌ها'], 0,
    'آدم‌ها آتش رو در طبیعت دیدن و کم‌کم یاد گرفتن ازش برای گرما، روشنایی و پختن غذا استفاده کنن.',
    'با گرمای آتش چه تغییری می‌تونیم در غذای خام به وجود بیاریم؟'],
  ['گله کوچک', 'چطور می‌تونیم به‌جای رفتن دنبال شکار، همیشه نزدیکمون شیر داشته باشیم؟',
    ['🏹 هر روز بریم شکار', '🏃 دنبال گله کوچ کنیم', '🐑 از گوسفندها مراقبت کنیم'], 2,
    'کم‌کم بعضی جانورها اهلی شدن. گوسفندها به ما شیر و پشم می‌دن.',
    'برای داشتن شیر، حیوان زنده و سالم باید کنارمون بمونه.'],
  ['راز دانه‌ها', 'ببین! جایی که دانه‌های گندم افتاده بودن، جوانه زده. با بقیه دانه‌ها چی کار کنیم؟',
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
  ['ذخیره گندم', 'امسال بیشتر از نیازمون گندم برداشت کردیم. با گندم اضافه چی کار کنیم تا زمستون هم نون داشته باشیم؟',
    ['🌾 توی مزرعه زیر بارون بذاریم', '🧺 توی انبار خشک نگه داریم', '🫓 همین امروز همه رو نون بپزیم'], 1,
    'سبدهای گندم رو توی انبار گذاشتیم! حالا زمستون که چیزی از مزرعه برداشت نمی‌کنیم، گندم داریم تا آرد کنیم و نون بپزیم.',
    'بارون گندم رو خراب می‌کنه و نون تازه هم تا زمستون نمی‌مونه. کجا دانه‌ها خشک می‌مونن؟'],
  ['تقسیم کار', 'غذا برای همه کافیه، ولی کوزه و ابزار کم داریم. چطور کارها رو تقسیم کنیم؟',
    ['🌾 همه کشاورز بشیم', '🏺 کشاورز، سفالگر و ابزارساز داشته باشیم', '🔨 همه ابزار بسازیم'], 1,
    'کارگاه ساخته شد! تولید غذای اضافه فرصت داد بعضی‌ها کارهای دیگه یاد بگیرن.',
    'اگر همه یک کار انجام بدن، چه کسی بقیه چیزهایی رو که لازم داریم می‌سازه؟'],
  ['اختراع چرخ', 'سبدهای گندم سنگینن! زیر گاری چی بذاریم تا بار راحت‌تر روی راه حرکت کنه؟',
    ['🟫 تخته‌های مربعی', '🛞 چرخ‌های گرد روی محور', '🧱 آجرهای سنگین'], 1,
    'گاری راه افتاد! چرخ‌ها دور محور می‌چرخن و جابه‌جایی بار رو آسون‌تر می‌کنن. حالا می‌تونیم گندم رو به بازار ببریم.',
    'کدوم شکل بدون گیر کردن گوشه‌هاش روی زمین می‌غلته؟'],
  ['بازار روستا', 'سفالگر گندم می‌خواد و ما کوزه لازم داریم. پول هم نداریم. چی بهش بدیم؟',
    ['🪵 دسته چوبی', '🏺 کوزه شکسته', '🌾 گندم اضافه انبار'], 2,
    'گندم دادیم و کوزه گرفتیم. این یعنی مبادله کالا با کالا. بازارمون رونق گرفت!',
    'به نیاز هر دو طرف فکر کن. سفالگر برای پخت نان چی می‌خواد؟'],
  ['شهر کنار رود', 'روستامون کنار رود بزرگ و پرجمعیت شده و به شهر تبدیل شده! سر آب نوبت‌ها به هم می‌خوره. چه قانونی بذاریم؟',
    ['💧 برای هر محله نوبت آب تعیین کنیم', '🏃 هرکس زودتر رسید همه آب رو ببره', '🚧 راه آب رو ببندیم'], 0,
    'شهرمون آماده‌ست! بعضی روستاهای کنار رودهای پرآب با زیاد شدن جمعیت به شهر تبدیل شدن. مردم برای اداره شهر به قانون نیاز داشتن.',
    'باید آب به همه محله‌ها برسه. چطور می‌تونیم جلوی دعوا رو بگیریم؟']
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
const reaction = ref('')
const story = computed(() => outcomes[level.value]?.[wrong.value])
function playStory() {
  reaction.value = 'story'
  timer = setTimeout(endStory, 5200)
}
function endStory() {
  clearTimeout(timer)
  reaction.value = ''
}
const won = computed(() => reaction.value === 'solved')
let timer
onUnmounted(() => clearTimeout(timer))
const task = computed(() => missions[level.value])
const built = computed(() => level.value + Number(won.value || reaction.value === 'joy'))
const fa = n => n.toLocaleString('fa-IR')
function choose(i) {
  if (reaction.value || !task.value) return
  const correct = i === task.value[3]
  wrong.value = correct ? -1 : i
  reaction.value = correct ? 'joy' : 'scared'
  if (correct) {
    // Save immediately, even if the player leaves during the jump.
    try { localStorage.setItem(key, built.value) } catch {}
  }
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  timer = setTimeout(() => {
    if (correct) reaction.value = 'solved'
    else playStory()
  }, correct ? 5000 : (reduced ? 350 : 1100))
}
function advance() {
  level.value = task.value ? level.value + 1 : 0
  reaction.value = ''
  wrong.value = -1
  if (!level.value) { try { localStorage.setItem(key, '0') } catch {} }
}
</script>
<template>
  <main dir="rtl" class="valley">
    <header><div><small>مطالعات اجتماعی · چهارم</small><h1>از غار تا شهر</h1></div><BackButton :to="root" label="بازگشت به بازی‌ها" /></header>
    <div class="trail" :aria-label="fa(built) + ' مرحله کامل شده'">
      <i v-for="i in missions.length" :key="i" :class="{done:i<=built, active:i===built+1}"></i>
    </div>
    <div class="land">
      <OutcomeScene v-if="reaction==='story'" :scene="story[0]" :caption="story[1]" />
      <VictoryScene v-else-if="reaction==='joy'" :stage="built" :caption="task[4]" />
      <ValleyScene v-else :level="built" :reaction="reaction"/>
      <template v-if="!task"><b v-for="i in 24" :key="i" aria-hidden="true" :style="{left:(i*37%99)+'%',animationDelay:i*.055+'s'}">{{ i%2 ? "⭐" : "🌸" }}</b></template>
    </div>
    <section v-if="task" :key="level" aria-live="polite">
      <strong>مرحله {{ fa(level+1) }} از {{ fa(missions.length) }} · {{ task[0] }}</strong>
      <template v-if="won">
        <p>⭐ {{ task[4] }}</p>
        <button class="next" @click="advance">{{ built===missions.length ? 'جشن شهر ما' : 'بریم مرحله بعد' }}</button>
      </template>
      <template v-else-if="reaction==='story'">
        <p class="picked">{{ task[2][wrong] }}</p>
        <p>{{ story[1] }}</p>
        <button class="next" @click="endStory">دوباره امتحان می‌کنم</button>
      </template>
      <template v-else>
        <p>{{ task[1] }}</p>
        <aside v-if="wrong>=0 && !reaction">💡 {{ task[5] }}
          <button class="replay" @click="playStory">↻ دوباره ببین</button>
        </aside>
        <button v-for="(answer,i) in task[2]" :key="answer" :disabled="!!reaction"
          :class="{miss:wrong===i, hit:reaction==='joy' && i===task[3]}" @click="choose(i)">{{ answer }}</button>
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
button:disabled{opacity:1!important;cursor:default}
.hit{background:#d7f9d8;border-color:#33995e;color:#195137}
aside,.miss{background:#ffedc4;color:#88421e;border-color:#efa950}
.picked{color:#7b4126;background:#ffedc4;padding:6px 12px;border-radius:12px}
button.replay{display:block;color:#17554d;box-shadow:none;background:transparent;border:none;text-decoration:underline;padding:0 6px}
aside{padding:7px;border-radius:12px}
.land b{position:absolute;top:-35px;animation:party 2.8s ease-in both}
@keyframes party{to{top:105%;transform:rotate(320deg)}}
@media(prefers-reduced-motion:reduce){.land b{animation:none}}
@media(max-height:760px){.valley{max-width:495px;padding:7px}section{padding:10px;gap:7px}}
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
