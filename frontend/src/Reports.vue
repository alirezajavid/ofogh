<script setup>
import { computed } from 'vue'
import { fa } from './api'

const props = defineProps({ students: Array, busy: Boolean })
const expandIcon = 'M7.41 8.59 12 13.17 16.59 8.59 18 10l-6 6-6-6z'
const bases = [2, 3, 4, 5, 6, 7, 8, 9]
const statuses = ['مسلط', 'در حال یادگیری', 'نیاز به تمرین', 'دادهٔ کم']

function summary(attempts) {
  const correct = attempts.filter(a => a.outcome === 'correct')
  const wrong = attempts.filter(a => a.outcome === 'wrong').length
  const timeout = attempts.filter(a => a.outcome === 'timeout').length
  const coverage = new Set(attempts.map(a => a.multiplier)).size
  const ratio = attempts.length ? correct.length / attempts.length : 0
  const status = coverage < 4 ? 3 : ratio >= .85 ? 0 : ratio >= .65 ? 1 : 2
  const seconds = correct.length ? correct.reduce((sum, a) => sum + Number(a.elapsed_ms), 0) / correct.length / 1000 : null
  return { total: attempts.length, correct: correct.length, wrong, timeout, coverage, status, seconds }
}
const students = computed(() => props.students.map(student => {
  const attempts = student.sessions.flatMap(round => round.attempts)
  return { ...student, bases: bases.map(base => {
    const items = attempts.filter(a => Number(a.factor) === base)
    const problems = [...new Set(items.map(a => a.multiplier))].sort((a, b) => a - b).map(multiplier => {
      const history = items.filter(a => a.multiplier === multiplier)
      return { multiplier, history, ...summary(history) }
    })
    return { base, ...summary(items), problems }
  }) }
}))
const distribution = computed(() => bases.map((base, i) => ({
  base, counts: statuses.map((_, s) => students.value.filter(student => student.bases[i].status === s).length),
})))
</script>

<template>
  <section class="stack">
    <h1>گزارش پیشرفت</h1>
    <q-spinner v-if="busy" size="2rem" />
    <p v-else-if="!students.length" class="panel">هنوز دانش‌آموزی در فهرست کلاس نیست.</p>
    <template v-else>
      <h2>توزیع مهارت در کلاس</h2>
      <p>برای ارزیابی هر پایه، دست‌کم چهار ضرب متفاوت لازم است.</p>
      <div class="fields">
        <article v-for="item in distribution" :key="item.base" class="panel">
          <h3>پایهٔ {{ fa(item.base) }}</h3>
          <div class="distribution" aria-hidden="true">
            <span v-for="(count, i) in item.counts" :key="i" :class="'level-'+i" :style="{ flexGrow: count }" />
          </div>
          <p v-for="(status, i) in statuses" :key="status">{{ status }}: {{ fa(item.counts[i]) }} نفر</p>
        </article>
      </div>
      <h2>جزئیات دانش‌آموزها</h2>
      <q-list class="panel" bordered separator>
        <q-expansion-item :expand-icon="expandIcon" v-for="student in students" :key="student.id" :label="student.first_name + ' ' + student.last_name">
          <div class="stack details">
            <q-expansion-item :expand-icon="expandIcon" v-for="base in student.bases" :key="base.base" :label="'پایهٔ ' + fa(base.base) + ' · ' + statuses[base.status]" bordered>
              <p>{{ fa(base.correct) }} درست، {{ fa(base.wrong) }} غلط، {{ fa(base.timeout) }} پایان زمان از {{ fa(base.total) }} پاسخ</p>
              <p v-if="base.seconds !== null">میانگین پاسخ درست: {{ fa(base.seconds.toFixed(1)) }} ثانیه</p>
              <p>پوشش: {{ fa(base.coverage) }} ضرب متفاوت</p>
              <p v-for="problem in base.problems" :key="problem.multiplier">
                <b dir="ltr">{{ fa(base.base) }} × {{ fa(problem.multiplier) }}</b>،
                {{ fa(problem.correct) }} درست از {{ fa(problem.total) }}
                <span v-if="problem.wrong">، جواب‌های غلط: {{ problem.history.filter(a => a.outcome==='wrong').map(a => fa(a.answer)).join('، ') }}</span>
              </p>
            </q-expansion-item>
            <h3>جلسه‌های بازی</h3>
            <q-expansion-item :expand-icon="expandIcon" v-for="(round, i) in student.sessions" :key="round.id" :label="'جلسهٔ ' + fa(i + 1)">
              <p>مرور: {{ fa(round.attempts.filter(a => a.review && a.outcome==='correct').length) }} درست از {{ fa(round.attempts.filter(a => a.review).length) }}</p>
              <p v-for="(a, i) in round.attempts" :key="i">
                <b dir="ltr">{{ fa(a.factor) }} × {{ fa(a.multiplier) }}</b> ·
                {{ { correct:'درست', wrong:'غلط', timeout:'پایان زمان' }[a.outcome] }} · {{ fa((a.elapsed_ms / 1000).toFixed(1)) }} ثانیه
                <span v-if="a.review"> · مرور</span>
              </p>
            </q-expansion-item>
          </div>
        </q-expansion-item>
      </q-list>
    </template>
  </section>
</template>
