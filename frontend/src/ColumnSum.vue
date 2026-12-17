<script setup>
import { computed, nextTick, onMounted, ref } from 'vue'
import { fa } from './api'
import { sumColumns } from './columnSum'

const props = defineProps({ addends: Array, busy: Boolean })
const emit = defineEmits(['complete'])
const names = ['یکان', 'دهگان', 'صدگان', 'هزارگان']
const columns = computed(() => sumColumns(props.addends))
const entered = ref([])
const active = computed(() => entered.value.length)
const current = computed(() => columns.value[active.value])
const retry = ref(false)
const board = ref(null)
function focusDigit() { board.value?.querySelector('input')?.focus() }
onMounted(focusDigit)

function inputDigit(event) {
  const input = event.target
  const digit = input.value.replace(/[۰-۹]/g, c => '۰۱۲۳۴۵۶۷۸۹'.indexOf(c))
    .replace(/[٠-٩]/g, c => '٠١٢٣٤٥٦٧٨٩'.indexOf(c))
  input.value = ''
  if (!/^\d$/.test(digit) || !current.value || props.busy) return
  retry.value = Number(digit) !== current.value.result
  if (retry.value) return
  entered.value.push(Number(digit))
  if (!current.value) {
    emit('complete', entered.value.slice().reverse().join(''))
  } else {
    nextTick(focusDigit)
  }
}
</script>

<template>
  <div ref="board" class="column-sum">
    <p aria-live="polite" :class="{retry}">
      <template v-if="!current">حالا «بررسی پاسخ» را بزن.</template>
      <template v-else-if="retry">ستون {{ names[active] }} را دوباره جمع کن. فقط رقم آخر را بنویس.</template>
      <template v-else-if="current.carry">عدد قرمز {{ fa(current.carry) }} را هم با {{ names[active] }} جمع کن.</template>
      <template v-else>ستون {{ names[active] }} را جمع کن و فقط رقم آخر را بنویس.</template>
    </p>
    <div class="addition" dir="ltr" aria-label="جمع ستونی حاصل ضرب‌ها">
      <div class="signs" aria-hidden="true">
        <span v-for="i in addends.length" :key="i">{{ i===addends.length ? '+' : '' }}</span>
      </div>
      <div v-for="n in columns.length" :key="n" class="place"
        :class="{active:n-1===active}" :style="{order:-n}">
        <b>{{ names[n-1] }}</b>
        <small class="carry">{{ n-1 <= active && columns[n-1].carry ? fa(columns[n-1].carry) : '' }}</small>
        <span v-for="(digit,i) in columns[n-1].digits" :key="i">{{ digit===null ? '' : fa(digit) }}</span>
        <div class="result">
          <input v-if="n-1===active" inputmode="numeric" autocomplete="off" maxlength="1"
            :disabled="busy" :aria-label="'رقم '+names[n-1]" :aria-invalid="retry" @input="inputDigit" />
          <strong v-else-if="n-1<active">{{ fa(entered[n-1]) }}</strong>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.column-sum { color:#29334b; font-weight:bold; }
.column-sum p { margin:0 0 10px; font-size:18px; color:#184674; }
.column-sum .retry { color:#aa1d2c; }
.addition { display:flex; justify-content:center; width:fit-content; margin:auto; padding:10px 8px; background:#f4efff; border-radius:18px; font-size:30px; line-height:1; }
.place,.signs { display:grid; justify-items:stretch; align-content:start; text-align:center; }
.place { width:clamp(50px,15vw,66px); border-radius:12px; }
.place.active { background:#ffdf86; color:#503600; }
.place b { font-size:16px; height:26px; padding-top:5px; }
.carry { height:24px; color:#c11226; font-size:21px; font-weight:bold; }
.addition span { display:grid; place-items:center; height:38px; font-size:30px; }
.signs { order:-10; width:26px; padding-top:50px; }
.signs::after,.result { border-top:3px solid #29334b; content:''; }
.result { display:grid; place-items:center; height:58px; color:#146247; }
.result input { width:44px; height:44px; font:inherit; background:white; border:2px solid #985100; border-radius:9px; text-align:center; }
.result input:focus { outline:3px solid #2465ac; }
.result input[aria-invalid=true] { border-color:#c11226; }
</style>
