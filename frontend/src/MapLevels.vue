<script setup>
import { onMounted, ref } from 'vue'
import TehranMap from './TehranMap.vue'
import { api, fa } from './api'

const defaultOrigin = [35.73970548171644, 51.50502931997244]
const levels = ref([])
const blank = () => ({ destination: '', address: '', radius: 75 })
const form = ref(blank())
const origin = ref([...defaultOrigin])
const target = ref(null)
const mode = ref('target')
const busy = ref(false)
const error = ref('')
const saved = ref(false)

async function load() { levels.value = await api('/map-levels') }

onMounted(async () => {
  try { await load() } catch (err) { error.value = err.message }
})

function pick(point) {
  if (mode.value === 'origin') {
    origin.value = point
    mode.value = 'target'
  } else {
    target.value = point
  }
  saved.value = false
}

function clear() {
  form.value = blank()
  origin.value = [...defaultOrigin]
  target.value = null
  mode.value = 'target'
}

function edit(level) {
  form.value = { id: level.id, destination: level.destination, address: level.address, radius: level.radius }
  origin.value = [Number(level.origin_lat), Number(level.origin_lng)]
  target.value = [Number(level.target_lat), Number(level.target_lng)]
  mode.value = 'target'
  saved.value = false
  error.value = ''
}

async function save() {
  if (!origin.value || !target.value || busy.value) return
  const { id, ...fields } = form.value
  const [origin_lat, origin_lng] = origin.value
  const [target_lat, target_lng] = target.value
  busy.value = true
  error.value = ''
  saved.value = false
  try {
    await api(id ? '/map-levels/' + id : '/map-levels',
      { ...fields, origin_lat, origin_lng, target_lat, target_lng }, id ? 'PUT' : 'POST')
    clear()
    saved.value = true
    await load()
  } catch (err) { error.value = err.message }
  finally { busy.value = false }
}
</script>

<template>
  <section class="stack">
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <p v-if="saved" class="notice" role="status">مرحله ذخیره شد.</p>
    <form class="panel stack" @submit.prevent="save">
      <h2>{{ form.id ? 'ویرایش مرحله' : 'مرحله جدید' }}</h2>
      <q-input v-model.trim="form.destination" outlined label="نام مقصد" placeholder="مثلاً شهربازی ارم" maxlength="100" required />
      <q-input v-model.trim="form.address" outlined type="textarea" label="آدرس یا راهنمای مسیر" maxlength="500" required />
      <q-input v-model.number="form.radius" outlined type="number" label="شعاع پذیرش مقصد (متر)" min="25" max="300" required />
      <p v-if="!form.id">مبدا از قبل روی نقشه مشخص است. می‌توانید آن را تغییر دهید.</p>
      <p>نقطه انتخابی روی نقشه: <strong>{{ mode === 'origin' ? 'مبدا' : 'مقصد' }}</strong></p>
      <div class="fields">
        <q-btn :outline="mode !== 'origin'" color="primary" label="تغییر مبدا" @click="mode = 'origin'" />
        <q-btn :outline="mode !== 'target'" color="primary" :label="target ? 'تغییر مقصد' : 'انتخاب مقصد'" @click="mode = 'target'" />
      </div>
      <TehranMap :key="form.id || 'new'" :origin="origin" :target="target"
                 @pick="pick" @unavailable="error = 'نقشه بارگذاری نشد. اتصال اینترنت را بررسی کنید.'" />
      <q-btn type="submit" color="primary" label="ذخیره مرحله" :loading="busy" :disable="!origin || !target" />
      <q-btn v-if="form.id" flat label="انصراف از ویرایش" @click="clear" />
    </form>
    <article v-for="(level, index) in levels" :key="level.id" class="panel stack">
      <div class="split">
        <h2>مرحله {{ fa(index + 1) }} · {{ level.destination }}</h2>
        <q-btn outline color="primary" label="ویرایش" @click="edit(level)" />
      </div>
      <p>{{ level.address }}</p>
      <q-expansion-item label="رکورد دانش‌آموزها" expand-icon="M7.41 8.59 12 13.17 16.59 8.59 18 10l-6 6-6-6z">
        <p v-if="!level.records.length">هنوز رکوردی ثبت نشده.</p>
        <p v-for="record in level.records" :key="record.student">
          {{ record.first_name }} {{ record.last_name }} ·
          {{ fa((record.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(record.points) }} امتیاز
        </p>
      </q-expansion-item>
    </article>
  </section>
</template>
