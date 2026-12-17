<script setup>
import { computed, ref } from 'vue'
import { fa } from './api'
const props = defineProps({ students:Array, busy:Boolean })
const subjects = { math:'ریاضی', science:'علوم', literature:'فارسی و نگارش', map:'نقشه‌خوانی' }
const games = { multiplication:'جدول ضرب', fractions:'کسرها', division:'تقسیم', area:'ضرب مساحتی', columns:'تقسیم ستونی', factory:'کارخانه ضرب', estimate:'شهر تقریب', prediction:'پیش‌بینی', energy:'انرژی', electricity:'مهندس کوچک برق', punctuation:'نشانه‌های نگارشی', map:'نقشه‌خوانی' }
const labels = { strong:'عملکرد خوب', learning:'در حال یادگیری', practice:'نیاز به تمرین', insufficient:'داده ناکافی', progress:'پیشرفت مقصدها' }
const sort = ref('points'), filter = ref('all')
const sorted = computed(() => {
  const values = [...(props.students || [])]
  const metric = s => sort.value === 'points' ? s.points : (s.subjects[sort.value].status === 'insufficient' ? -1 : s.subjects[sort.value].percent ?? -1)
  return values.filter(s => filter.value === 'all' || (sort.value !== 'points' && s.subjects[sort.value].status === filter.value)).sort((a,b) => metric(b) - metric(a))
})
const distribution = computed(() => Object.keys(subjects).filter(k=>k!=='map').map(key => ({key, counts:Object.keys(labels).filter(s=>s!=='progress').map(status=>({status,n:(props.students||[]).filter(s=>s.subjects[key].status===status).length}))})))
function changeSort() { filter.value='all' }
</script>
<template>
  <section class="stack skill-reports">
    <q-spinner v-if="busy" size="2rem"/>
    <template v-else>
      <p class="panel">امتیاز کل: هر پاسخ درست یک امتیاز و نقشه‌خوانی طبق امتیاز ثبت‌شده خود بازی. درصد مهارت از نسبت پاسخ درست به تلاش‌ها محاسبه می‌شود؛ راهنمایی ریاضی نیز یک تلاش محسوب می‌شود. کمتر از ۵ تلاش برای دسته‌بندی کافی نیست. نقشه‌خوانی بر اساس مقصدهای متفاوت تکمیل‌شده گزارش می‌شود.</p>
      <div class="fields">
        <article class="panel" v-for="item in distribution" :key="item.key">
          <h3>{{ subjects[item.key] }}</h3>
          <div v-for="c in item.counts" :key="c.status" class="split"><span>{{ labels[c.status] }}</span><strong>{{ fa(c.n) }} نفر</strong></div>
        </article>
      </div>
      <div class="panel stack">
        <label>مرتب‌سازی دانش‌آموزان
          <select v-model="sort" @change="changeSort"><option value="points">امتیاز کل</option><option v-for="(label,key) in subjects" :key="key" :value="key">{{ label }}</option></select>
        </label>
        <label v-if="sort !== 'points' && sort !== 'map'">دسته مهارت
          <select v-model="filter"><option value="all">همه دانش‌آموزان</option><option v-for="key in ['strong','learning','practice','insufficient']" :key="key" :value="key">{{ labels[key] }}</option></select>
        </label>
      </div>
      <p v-if="!sorted.length" class="panel">دانش‌آموزی در این دسته نیست.</p>
      <article v-for="s in sorted" :key="s.id" class="panel stack">
        <header class="split"><h3>{{ s.first_name }} {{ s.last_name }}</h3><strong>⭐ {{ fa(s.points) }} امتیاز</strong></header>
        <div v-for="(label,key) in subjects" :key="key" class="skill">
          <div class="split"><strong>{{ label }}</strong><span :class="s.subjects[key].status">{{ labels[s.subjects[key].status] }}</span></div>
          <progress :value="s.subjects[key].percent || 0" max="100" :aria-label="label"></progress>
          <small v-if="key==='map'">{{ fa(s.subjects[key].correct) }} از {{ fa(s.subjects[key].total) }} مقصد · {{ fa(s.subjects[key].points) }} امتیاز</small>
          <small v-else>{{ s.subjects[key].percent === null ? 'بدون تمرین' : fa(s.subjects[key].percent) + '٪ · ' + fa(s.subjects[key].correct) + ' درست از ' + fa(s.subjects[key].total) + ' تلاش' }} · {{ fa(s.subjects[key].points) }} امتیاز</small>
        </div>
        <details><summary>جزئیات هر بازی</summary>
          <div v-for="(label,key) in games" :key="key" class="split game-detail">
            <span>{{ label }}</span><span>{{ fa(s.games[key].points) }} امتیاز · {{ fa(s.games[key].correct) }} از {{ fa(s.games[key].total) }}</span>
          </div>
        </details>
      </article>
    </template>
  </section>
</template>
<style scoped>
.skill-reports h3 { margin:.25rem 0; }
.skill { display:grid; gap:.3rem; padding:.45rem 0; }
.skill progress { width:100%; accent-color:#498b78; }
.strong { color:#236a3d; }.learning { color:#775500; }.practice { color:#a03e28; }.insufficient { color:#666; }
.skill-reports select { width:100%; padding:.6rem; font:inherit; border:1px solid #b5c5c6; border-radius:.6rem; background:white; color:#243c3b; }
.game-detail { margin-top:.5rem; border-bottom:1px solid #ddd; }
</style>
