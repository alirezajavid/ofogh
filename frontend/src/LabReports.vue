<script setup>
import { computed, onMounted, ref } from 'vue'
import { api, fa } from './api'
const data=ref(null), busy=ref(false), error=ref('')
async function load(){
  busy.value=true;error.value=''
  try{data.value=await api('/lab/reports')}catch(e){error.value=e.message}finally{busy.value=false}
}
onMounted(load)
function metrics(student,skill){
  return student.summary.find(s=>s.skill===skill)||{completed:0,independent:0,improved:0}
}
function rows(student,skill){
  return Object.entries(data.value.stages).map(([key,label])=>{
    const counts={correct:0,wrong:0,hint:0}
    student.details.filter(d=>d.skill===skill&&d.stage_key===key).forEach(d=>counts[d.outcome]=Number(d.total))
    return {key,label,...counts}
  }).filter(r=>r.correct+r.wrong+r.hint>0)
}
const classSummary=computed(()=>data.value?Object.entries(data.value.skills).map(([skill,label])=>{
  const totals=data.value.students.map(s=>metrics(s,skill))
  return {skill,label,completed:totals.reduce((n,r)=>n+Number(r.completed),0), independent:totals.reduce((n,r)=>n+Number(r.independent),0)}
}):[])
</script>
<template>
  <section class="stack">
    <q-btn outline label="به‌روزرسانی گزارش" :loading="busy" @click="load" />
    <p v-if="error" class="notice error" role="alert">{{ error }}</p>
    <template v-if="data">
      <h2>عملکرد کلاس</h2>
      <p>تمرین مستقل یعنی تمام مراحل بدون پاسخ اشتباه یا راهنمایی تکمیل شده‌اند. تعداد کم تمرین برای نتیجه‌گیری درباره تسلط کافی نیست.</p>
      <div class="fields">
        <article class="panel" v-for="r in classSummary" :key="r.skill">
          <h3>{{ r.label }}</h3>
          <q-linear-progress v-if="r.completed" :value="r.independent/r.completed" color="secondary" />
          <p>{{ fa(r.independent) }} مستقل از {{ fa(r.completed) }} تمرین کامل</p>
        </article>
      </div>
      <h2>جزئیات دانش‌آموزان</h2>
      <p v-if="!data.students.length">هنوز دانش‌آموزی ثبت نشده است.</p>
      <article v-for="student in data.students" :key="student.id" class="panel stack">
        <h3>{{ student.first_name }} {{ student.last_name }}</h3>
        <q-btn outline color="primary" label="لینک اختصاصی آزمایشگاه" :href="student.url" target="_blank" rel="noopener" />
        <q-list bordered separator>
          <q-expansion-item v-for="(label,skill) in data.skills" :key="skill" :label="label">
            <div class="details">
              <p>{{ fa(metrics(student,skill).completed) }} کامل · {{ fa(metrics(student,skill).independent) }} مستقل · {{ fa(metrics(student,skill).improved) }} مرور موفق بدون کمک</p>
              <p v-if="!rows(student,skill).length">هنوز داده‌ای ثبت نشده است.</p>
              <p v-for="row in rows(student,skill)" :key="row.key">
                <strong>{{ row.label }}</strong>:
                {{ fa(row.correct) }} درست، {{ fa(row.wrong) }} تلاش اشتباه، {{ fa(row.hint) }} راهنمایی
                <span v-if="row.wrong+row.hint>0"> · نیاز به مرور</span>
              </p>
            </div>
          </q-expansion-item>
        </q-list>
      </article>
    </template>
  </section>
</template>
