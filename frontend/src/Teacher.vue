<script setup>
import { defineAsyncComponent, computed, onMounted, onUnmounted, ref } from 'vue'
import { api, fa } from './api'
import Reports from './Reports.vue'
const LabReports = defineAsyncComponent(() => import('./LabReports.vue'))
const MapLevels = defineAsyncComponent(() => import('./MapLevels.vue'))

const teacher = ref(null)
const ready = ref(false)
const busy = ref(false)
const error = ref('')
const screen = ref('home')
const menuTitles = {
  students: 'دانش‌آموزها',
  worksheet: 'ساخت برگه تمرین',
  reports: 'گزارش پیشرفت',
  map: 'مرحله‌های نقشه‌خوانی',
  lab: 'آزمایشگاه ریاضی',
}
const login = ref({ username: '', password: '' })
const students = ref([])
const blank = () => ({ first_name: '', last_name: '', nickname: '' })
const student = ref(blank())
const options = ref({ phrase: '', multiply_percent: 40, bases: [2, 3, 4, 5, 6, 7, 8, 9], dividend_min: 10, dividend_max: 99, divisor_min: 2, divisor_max: 9 })
const phraseLimit = 35
const phraseLength = computed(() => (options.value.phrase.match(/[^\p{White_Space}]/gu) || []).length)
const phraseTooLong = computed(() => phraseLength.value > phraseLimit)
const phraseHasInvalidCharacters = computed(() => /[^ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهیآ\p{White_Space}\u200C]/u.test(options.value.phrase))
const phraseInvalid = computed(() => phraseTooLong.value || phraseHasInvalidCharacters.value)
const sheet = ref(null)
const reports = ref([])
let poll

async function run(task) {
  error.value = ''
  busy.value = true
  try {
    await task()
  } catch (err) {
    error.value = err.message
  } finally {
    busy.value = false
  }
}
onMounted(async () => {
  await run(async () => { teacher.value = (await api('/session')).teacher })
  ready.value = true
})
onUnmounted(() => clearTimeout(poll))

async function open(page) {
  screen.value = page
  await run(async () => {
    if (page === 'students') students.value = await api('/students')
    if (page === 'reports') reports.value = await api('/reports')
  })
}

function logout() {
  run(async () => {
    await api('/logout', {})
    clearTimeout(poll)
    sheet.value = null
    teacher.value = null
    screen.value = 'home'
  })
}

function saveStudent() {
  run(async () => {
    const { id, ...data } = student.value
    await api(id ? '/students/' + id : '/students', data, id ? 'PUT' : 'POST')
    student.value = blank()
    students.value = await api('/students')
  })
}

function generate() {
  if (phraseInvalid.value) return
  clearTimeout(poll)
  run(async () => {
    sheet.value = { ...(await api('/worksheets', options.value)), status: 'queued' }
    poll = setTimeout(checkSheet, 1000)
  })
}

async function checkSheet() {
  const currentSheet = sheet.value
  if (!currentSheet) return
  try {
    const status = await api('/worksheets/' + currentSheet.id)
    if (sheet.value !== currentSheet) return
    Object.assign(currentSheet, status)
    if (currentSheet.status === 'queued') poll = setTimeout(checkSheet, 1500)
  } catch (err) {
    if (sheet.value === currentSheet) error.value = err.message
  }
}
</script>

<template>
  <main class="layout">
    <header v-if="ready && teacher" class="bar">
      <h1 class="q-ma-none">{{ screen === 'home' ? 'سلام، ' + teacher.name : menuTitles[screen] }}</h1>
      <q-btn v-if="screen === 'home'" flat no-caps label="خروج" :disable="busy" @click="logout" />
      <q-btn v-else flat no-caps label="بازگشت" @click="open('home')" />
    </header>
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <q-spinner v-if="!ready" size="2rem" />
    <form v-else-if="!teacher" class="panel login stack" @submit.prevent="run(async () => { teacher = (await api('/login', login)).teacher; login.password = '' })">
      <h1>ورود معلم</h1>
      <q-input v-model.trim="login.username" input-style="direction: ltr; text-align: left" dir="ltr" outlined label="نام کاربری" autocomplete="username" autocapitalize="none" spellcheck="false" required />
      <q-input v-model="login.password" input-style="direction: ltr; text-align: left" dir="ltr" outlined label="رمز عبور" type="password" autocomplete="current-password" required />
      <q-btn type="submit" color="primary" label="ورود" :loading="busy" />
    </form>
    <section v-else-if="screen === 'home'">
      <div class="navigation">
        <button @click="open('students')"><strong>دانش‌آموزها</strong><span>افزودن و ویرایش فهرست کلاس</span></button>
        <button @click="open('worksheet')"><strong>ساخت برگه تمرین</strong><span>جمله مخفی با ضرب و تقسیم</span></button>
        <button @click="open('map')"><strong>نقشه‌خوانی</strong><span>ساخت مرحله و دیدن رکوردها</span></button>
        <button @click="open('lab')"><strong>آزمایشگاه ریاضی</strong><span>گزارش کسرها و تقسیم و لینک آموزش</span></button>
        <button @click="open('reports')"><strong>گزارش پیشرفت</strong><span>عملکرد کلاس و هر دانش‌آموز</span></button>
      </div>
    </section>
    <template v-else>
      <section v-if="screen === 'students'" class="stack">
        <form class="panel stack" @submit.prevent="saveStudent">
          <h2>{{ student.id ? 'ویرایش دانش‌آموز' : 'افزودن دانش‌آموز' }}</h2>
          <q-input v-model.trim="student.first_name" outlined label="نام" maxlength="60" required />
          <q-input v-model.trim="student.last_name" outlined label="نام خانوادگی" maxlength="60" required />
          <q-input v-model.trim="student.nickname" outlined label="لقب در بازی" maxlength="60" required />
          <q-btn type="submit" color="primary" label="ذخیره" :loading="busy" />
          <q-btn v-if="student.id" flat label="انصراف" @click="student = blank()" />
        </form>
        <article v-for="item in students" :key="item.id" class="panel split">
          <div><strong>{{ item.first_name }} {{ item.last_name }}</strong><div>{{ item.nickname }}</div></div>
          <q-btn outline color="primary" label="ویرایش" @click="student = { ...item }" />
        </article>
      </section>
      <section v-if="screen === 'worksheet'" class="stack">
        <form class="panel stack" @submit.prevent="generate">
          <aside id="hidden-phrase-help" class="panel">
            <h2>راهنمای جمله مخفی</h2>
            <p>جمله را فقط با حروف فارسی بنویسید. حداکثر {{ fa(phraseLimit) }} کاراکتر می‌توانید وارد کنید. فاصله‌ها شمرده نمی‌شوند.</p>
            <p v-if="phraseHasInvalidCharacters" class="error" role="status">
              جمله رمز نمی‌تواند کاراکتر غیر فارسی داشته باشد. عدد، علامت یا حرف غیر فارسی را حذف کنید.
            </p>
            <p v-else-if="phraseTooLong" class="error" role="status">
              لطفاً {{ fa(phraseLength - phraseLimit) }} کاراکتر از جمله کم کنید تا دکمه ساخت PDF فعال شود.
            </p>
          </aside>
          <q-input
            v-model.trim="options.phrase" outlined label="جمله مخفی" maxlength="240" required
            aria-describedby="hidden-phrase-help" :aria-invalid="phraseInvalid ? 'true' : undefined"
            :hint="fa(phraseLength) + ' از ' + fa(phraseLimit) + ' کاراکتر'"
          />
          <q-input v-model.number="options.multiply_percent" outlined label="درصد سؤال‌های ضرب" type="number" min="0" max="100" inputmode="numeric" required />
          <p>درصد تقسیم: {{ fa(100 - options.multiply_percent) }}٪</p>
          <fieldset v-if="options.multiply_percent > 0"><legend>پایه‌های ضرب</legend>
            <q-checkbox v-for="n in 8" :key="n" v-model="options.bases" :val="n+1" :label="fa(n+1)" />
          </fieldset>
          <template v-if="options.multiply_percent < 100">
            <h2>بازه‌های تقسیم</h2>
            <div class="fields">
              <q-input v-model.number="options.dividend_min" outlined label="کمترین مقسوم" type="number" min="10" max="999" required />
              <q-input v-model.number="options.dividend_max" outlined label="بیشترین مقسوم" type="number" min="10" max="999" required />
              <q-input v-model.number="options.divisor_min" outlined label="کمترین مقسوم‌علیه" type="number" min="2" max="9" required />
              <q-input v-model.number="options.divisor_max" outlined label="بیشترین مقسوم‌علیه" type="number" min="2" max="9" required />
            </div>
          </template>
          <q-btn type="submit" color="primary" label="ساخت PDF کلاس" :loading="busy" :disable="phraseInvalid || sheet?.status === 'queued'" />
        </form>
        <div v-if="sheet" class="panel stack" aria-live="polite">
          <p>{{ fa(sheet.multiplications) }} ضرب و {{ fa(sheet.total - sheet.multiplications) }} تقسیم</p>
          <p v-if="sheet.status === 'queued'">در حال ساخت برگه‌ها…</p>
          <p v-else-if="sheet.status === 'failed'" class="error">ساخت فایل انجام نشد. دوباره تلاش کن.</p>
          <q-btn v-else color="primary" label="دانلود PDF کلاس" :href="'/api/worksheets/' + sheet.id + '/pdf'" />
        </div>
      </section>
      <LabReports v-if="screen === 'lab'" />
      <MapLevels v-if="screen === 'map'" />
      <Reports v-if="screen === 'reports'" :students="reports" :busy="busy" />
    </template>
  </main>
</template>
