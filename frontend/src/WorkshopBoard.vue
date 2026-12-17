<script setup>
import { computed, ref, watch } from 'vue'
import { fa } from './api'
import ChicoNote from './ChicoNote.vue'
const props = defineProps({ question:Object, busy:Boolean, misses:Number, tip:String })
const emit = defineEmits(['answer'])
const step = computed(() => props.question.step)
const board = computed(() => step.value?.board || props.question.solution)
const buffer = ref('')
const position = ref(0)
const local = text => String(text).replace(/[0-9]/g, d=>fa(d))
const cell = value => value === '' || value === ' ' ? '' : fa(value)
const padded = n => String(n).padStart(board.value.width,' ').split('')
const marker = computed(() => {
  const b = board.value
  if (b.axis) return (b.marker ?? position.value)/40
  return ((b.near ?? b.number) - b.bounds[0])/b.unit*100
})
const label = computed(() => ({10:'دهگان',100:'صدگان',1000:'هزارگان'})[board.value.unit])
function press(n) {
  if (props.busy || !step.value) return
  if (step.value.kind==='digit') emit('answer',n)
  if (step.value.kind==='number' && buffer.value.length<6) buffer.value+=n
}
function submit() {
  if (props.busy) return
  if (step.value.kind==='axis') emit('answer',position.value)
  else if (buffer.value) emit('answer',Number(buffer.value))
}
function handleKey(e) {
  if (props.busy || !step.value || !['digit','number'].includes(step.value.kind)) return
  const key=e.key.replace(/[۰-۹]/g,c=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(c)).replace(/[٠-٩]/g,c=>'٠١٢٣٤٥٦٧٨٩'.indexOf(c))
  if (/^[0-9]$/.test(key)) press(Number(key))
  if (key==='Backspace') { e.preventDefault(); buffer.value=buffer.value.slice(0,-1) }
  if (key==='Enter' && buffer.value) { e.preventDefault(); submit() }
}
defineExpose({ handleKey })
watch(()=>props.misses,()=>{buffer.value=''})
</script>

<template>
  <div class="workshop" :class="{retry:misses}">
    <p v-if="board.story" class="story">{{ local(board.story) }}</p>
    <template v-if="board.a">
      <div v-if="!board.width && step?.kind!=='choice' && step?.key!=='interpret'" class="formula" dir="ltr">
        {{ fa(board.a) }} × {{ fa(board.b) }}
      </div>
      <div v-if="board.split.length || step?.key==='place_value'" class="split-number" dir="ltr">
        {{ fa(board.b) }} = <b class="orange">{{ board.split.length ? fa(board.split[0]) : '؟' }}</b>
        + <b class="blue">{{ board.split.length>1 ? fa(board.split[1]) : '؟' }}</b>
      </div>
      <table v-if="board.width" dir="ltr" aria-label="ضرب فرایندی">
        <tbody>
          <tr class="carry"><td></td><td v-for="i in board.width" :key="i">{{ step?.carry && step.slot===i-1 ? fa(step.carry) : '' }}</td></tr>
          <tr><td></td><td v-for="(ch,i) in padded(board.a)" :key="i">{{ cell(ch) }}</td></tr>
          <tr class="rule"><td>×</td><td v-for="(ch,i) in padded(board.b)" :key="i" :class="{orange:i===board.width-1,blue:i===board.width-2 && ch!==' '}">{{ cell(ch) }}</td></tr>
          <tr v-for="(row,r) in board.rows" :key="r" :class="{rule:r===1}">
            <td>{{ r===1 ? '+' : '' }}</td>
            <td v-for="(ch,i) in row" :key="i" :class="[{slot:step?.row===r && step.slot===i,focus:step?.row===2 && step.slot===i && r<2},['orange','blue','green'][r]]">{{ cell(ch) }}</td>
          </tr>
        </tbody>
      </table>
    </template>
    <template v-else-if="board.calc">
      <div class="formula" dir="ltr">{{ fa(board.calc[0]) }} {{ board.calc[1] }} {{ fa(board.calc[2]) }}</div>
      <div class="split-number" dir="ltr"><b class="green">{{ board.rounded.length ? fa(board.rounded[0]) : '؟' }}</b>
        {{ board.calc[1] }} <b class="green">{{ board.rounded.length>1 ? fa(board.rounded[1]) : '؟' }}</b></div>
    </template>
    <template v-else-if="board.number">
      <div class="formula">{{ board.mass ? '🚛' : '🏡' }} {{ fa(board.number) }} {{ board.mass ? 'کیلوگرم' : '' }}</div>
      <strong>تقریب به {{ label }}</strong>
      <div class="bounds" dir="ltr">
        <b v-for="i in [0,1]" :key="i" :class="board.near===board.bounds[i] && board.near ? 'green' : 'blue'">{{ board.bounds[i]===undefined ? '؟' : fa(board.bounds[i]) }}</b>
      </div>
    </template>
    <div v-if="board.axis || board.bounds?.length===2" class="track" dir="ltr">
      <div class="bird" :style="{left:marker+'%'}">🐤</div>
      <template v-if="board.axis">
        <i v-for="i in 41" :key="i" :class="{major:(i-1)%10===0}" :style="{left:(i-1)*2.5+'%'}"></i>
        <small v-for="n in 5" :key="n" :style="{left:(n-1)*25+'%'}">{{ fa((n-1)*1000) }}</small>
      </template>
    </div>
    <strong v-if="!step" class="summary" :dir="board.story || board.axis || board.calc || board.mass ? 'rtl':'ltr'">{{ local(board.summary) }}</strong>
    <template v-else>
      <p class="prompt" aria-live="polite">{{ local(step.prompt) }}</p>
      <ChicoNote v-if="misses" :key="misses">{{ tip || 'یک بار دیگر با دقت نگاه کن.' }} دوباره تلاش کن.</ChicoNote>
      <div v-if="step.kind==='choice'" class="choices" dir="ltr">
        <button v-for="(item,i) in step.choices" :key="i" :disabled="busy" @click="emit('answer',i)">{{ local(item) }}</button>
      </div>
      <template v-else>
        <input v-if="step.kind==='axis'" v-model.number="position" type="range" dir="ltr" min="0" max="4000" step="10" aria-label="جای چیکو" :disabled="busy" />
        <template v-else>
          <output v-if="step.kind==='number'" dir="ltr" class="slot">{{ buffer ? local(buffer) : '؟' }}</output>
          <div class="keys" dir="ltr">
            <button v-for="i in 10" :key="i" :disabled="busy" @click="press(i-1)">{{ fa(i-1) }}</button>
          </div>
        </template>
        <div v-if="step.kind!=='digit'" class="actions">
          <button v-if="step.kind==='number'" :disabled="busy" @click="buffer=buffer.slice(0,-1)">پاک کردن</button>
          <button class="submit" :disabled="busy || (step.kind==='number' && !buffer)" @click="submit">بررسی پاسخ</button>
        </div>
      </template>
    </template>
  </div>
</template>

<style scoped>
.workshop { display:grid; gap:10px; text-align:center; color:#30375b; font-weight:bold; min-width:0 }
.workshop p { margin:0; font-size:18px; line-height:1.75 }
.story,.formula,.summary { border-radius:14px; padding:10px; background:#f1edff }
.formula { font-size:26px }
.summary { font-size:20px; background:#dcf7ed; color:#126451 }
.split-number,.bounds,.actions,.choices { display:flex; align-items:center; justify-content:center; gap:9px; font-size:21px }
.bounds { justify-content:space-between; margin:0 6px }
.workshop b { padding:5px 11px; border-radius:12px }
.orange { color:#85400a; background:#ffdfb6 }
.blue { color:#195587; background:#d8ecff }
.green { color:#146247; background:#dcf7ed }
table { margin:auto; border-spacing:3px; font-size:26px; line-height:1 }
td { width:clamp(34px,10vw,46px); height:37px; border-radius:7px; text-align:center }
.rule td { border-bottom:3px solid #444d71; border-radius:6px 6px 0 0 }
.carry td { height:20px; font-size:18px; color:#ca143b }
.slot { background:#ffe592; box-shadow:inset 0 0 0 2px #c08516; color:#6f4209 }
.focus { box-shadow:inset 0 0 0 2px #e4a734 }
.retry .slot { background:#ffe7de; box-shadow:inset 0 0 0 2px #bf392c }
output { margin:auto; min-width:110px; padding:5px; font-size:23px; border-radius:11px }
.keys { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:7px }
.workshop button { cursor:pointer; padding:5px; min-height:44px; border:0; border-radius:12px; background:#f2ecff; box-shadow:0 3px #d4c8ee; color:#53378c; font:inherit; font-size:23px; touch-action:manipulation }
.actions button,.choices button { flex:1 }
.actions button { font-size:17px }
.actions .submit { background:#147a68; color:white; box-shadow:0 3px #0e5c50 }
.workshop button:active { transform:translateY(2px) }
.track { margin:32px 22px 28px; height:5px; border-radius:6px; background:#37a891; position:relative }
.track .bird,.track small,.track i { position:absolute; transform:translateX(-50%) }
.bird { top:-36px; font-size:27px }
.track i { width:1px; height:9px; background:#158675; top:-2px }
.track i.major { height:17px; top:-6px; width:2px }
.track small { white-space:nowrap; top:13px; font-size:14px }
.workshop input { width:calc(100% - 28px); margin:auto; accent-color:#6244b4; height:32px }
</style>
