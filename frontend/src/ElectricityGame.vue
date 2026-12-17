<script setup>
import BackButton from './BackButton.vue'
import { computed, onMounted, ref } from 'vue'
import { api, fa } from './api'
import { stages, materials, lampStates } from './electricity'
import mascot from './assets/game-electricity.webp'
import ElectricCircuit from './ElectricCircuit.vue'
const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
const stage = ref(0), part = ref('lab'), question = ref(0)
const wireA = ref(false), wireB = ref(false), switchOn = ref(false), removed = ref(false)
const battery = ref(0), material = ref(null), visited = ref([]), observed = ref(false)
const run = ref(null), busy = ref(false), error = ref(''), score = ref(0)
const selected = ref(null), correct = ref(false), remedied = ref(false)
const current = computed(() => stages[stage.value])
const q = computed(() => current.value?.questions[question.value])
const lamps = computed(() => lampStates(stage.value, {wireA:wireA.value,wireB:wireB.value,switchOn:switchOn.value,removed:removed.value,battery:battery.value,material:materials[material.value] }))
const ready = computed(() => stage.value===0 ? lamps.value[0] : stage.value===1 || stage.value===2 || stage.value===3 ? observed.value : stage.value===4 ? visited.value.length===3 : visited.value.length===materials.length)
const wirePoints = computed(() => {
  const branch = stage.value === 3
  const positions = stage.value === 0 ? [[110,48],[229,48]] : stage.value === 2 ? [[60,48],[255,48]] : branch ? [[105,48],[109,108]] : []
  return positions.map(([x,y],i) => ({
    x,y,index:i, connected:i===0?wireA.value:wireB.value,
    name:(branch?'شاخه ':'سیم ')+(i===0?'اول':'دوم')
  }))
})
function toggleWire(index) { if(index===0) wireA.value=!wireA.value; else wireB.value=!wireB.value }
// Challenge diagrams show the relevant setup, not the last experiment or its answer.
const challengeCircuits = computed(() => {
  const base={wireA:true,wireB:true,switchOn:false,removed:false,battery:0,material:null}
  const i=stage.value, q=question.value
  if(i===0) return [{...base,wireA:q===1}]
  if(i===4) return q===0 ? [
    {...base,battery:0,label:'یک باتری'},
    {...base,battery:1,label:'دو باتری هم‌جهت'},
    {...base,battery:2,label:'دو باتری مخالف'}
  ] : [{...base,battery:2}]
  if(i===5) return [{...base,insulatedWire:q===1}]
  return [base]
})
function toggleSwitch() { if(switchOn.value) observed.value=true; switchOn.value=!switchOn.value }
function removeLamp() { if(!removed.value && wireA.value && wireB.value) observed.value=true; removed.value=!removed.value }
function visit(i) { if(!visited.value.includes(i)) visited.value=[...visited.value,i] }
function pickBattery(i) { battery.value=i; visit(i) }
function pickMaterial(i) { material.value=i; visit(i) }
function resetLab() { wireA.value=false; wireB.value=false; switchOn.value=false; removed.value=false; battery.value=0; material.value=null; visited.value=[]; observed.value=false; question.value=0; selected.value=null; correct.value=false; remedied.value=false; part.value='lab' }
async function begin() {
  if(busy.value) return
  busy.value=true; error.value=''
  try { await api('/session'); run.value=(await api(path+'/quiz/start',{game:'electricity'})).run; stage.value=0; score.value=0; resetLab() }
  catch(e) { error.value=e.message } finally { busy.value=false }
}
async function answer(i) {
  if(busy.value || !run.value || remedied.value) return
  if(selected.value!==null) { if(i===q.value[2]) remedied.value=true; return }
  busy.value=true; error.value=''
  try {
    const data=await api(path+'/quiz/answer',{run:run.value,position:stage.value*2+question.value,answer:String(i)})
    selected.value=Number(data.answer); correct.value=data.correct; remedied.value=data.correct
    if(data.correct) score.value++
  } catch(e) { error.value=e.message } finally { busy.value=false }
}
function next() {
  if(!remedied.value) return
  if(question.value===0) { question.value++; selected.value=null; correct.value=false; remedied.value=false }
  else if(stage.value===stages.length-1) part.value='finished'
  else { stage.value++; resetLab() }
}
onMounted(begin)
</script>
<template>
  <main class="layout player child-layout electric" dir="rtl">
    <section class="panel stack">
      <header class="split"><h1>مهندس کوچک برق</h1><BackButton :to="path+'/science'" label="بازگشت به کارگاه علوم" /></header>
      <div v-if="part!=='quiz'" class="guide"><img :src="mascot" alt="مهندس کوچک برق" /><div><strong>سلام مهندس کوچولو! ⚡</strong><p>با هم دنیای برق را کشف کنیم!</p></div></div>
      <p v-if="error" class="notice error" role="alert">{{error}}</p>
      <q-spinner v-if="busy && !run" size="2rem"/>
      <q-btn v-else-if="!run" color="primary" label="شروع دوباره" @click="begin"/>
      <template v-else-if="part==='finished'">
        <div class="finish"><span>🏆</span><h2>تبریک! مهندس کوچک برق شدی!</h2><p>{{fa(score)}} پاسخ درست از ۱۲ سؤال در اولین تلاش</p></div>
        <q-btn color="primary" label="دوباره بازی کن" @click="begin"/>
      </template>
      <template v-else>
        <div class="steps" aria-label="پیشرفت بازی">
          <div v-for="(s,i) in stages" :key="s.title" :class="{active:i===stage, done:i<stage}" :title="s.title" :aria-current="i===stage?'step':undefined">{{i<stage?'✓':fa(i+1)}}</div>
        </div>
        <div class="split"><h2>{{current.icon}} {{current.title}}</h2><strong>⭐ {{fa(score)}}</strong></div>
        <template v-if="part==='lab'">
          <p>{{current.lesson}}</p>
          <div class="circuit">
            <ElectricCircuit :stage="stage" :wire-a="wireA" :wire-b="wireB" :switch-on="switchOn"
              :removed="removed" :battery="battery" :material="material" interactive @toggle-wire="toggleWire" />
            <strong role="status">{{lamps[0]||lamps[1]?'💡 '+(stage===2||stage===3?(lamps[0]&&lamps[1]?'هر دو چراغ روشن‌اند':'یک چراغ روشن است'):'لامپ روشن است'):'لامپ‌ها خاموش‌اند'}}</strong>
          </div>
          <p v-if="wirePoints.length" class="wire-tip">👆 برای وصل یا قطع کردن سیم، روی علامت اتصال روی تصویر بزن.</p>
          <button v-if="[2,3].includes(stage)" class="choice" :disabled="!wireA||!wireB" :aria-pressed="removed" @click="removeLamp">{{removed?'وصل دوباره لامپ اول':'جدا کردن لامپ اول'}}</button>
          <button v-if="stage===1" class="choice" :aria-pressed="switchOn" @click="toggleSwitch">{{switchOn?'کلید را باز کن':'کلید را ببند'}}</button>
          <div v-if="stage===4" class="controls">
            <button v-for="(label,i) in ['یک باتری','دو باتری هم‌جهت','دو باتری مخالف']" :key="i" :aria-pressed="battery===i" @click="pickBattery(i)">{{visited.includes(i)?'✓ ':''}}{{label}}</button>
          </div>
          <div v-if="stage===5" class="controls">
            <button v-for="(item,i) in materials" :key="item.name" :aria-pressed="material===i" @click="pickMaterial(i)">{{item.icon}} {{item.name}} {{visited.includes(i)?'✓':''}}</button>
          </div>
          <p v-if="!ready" class="hint">آزمایش را کامل کن تا چالش باز شود.</p>
          <q-btn color="primary" label="آماده‌ام؛ برو به چالش" :disable="!ready" @click="part='quiz'"/>
          <small>این یک شبیه‌سازی است؛ هرگز با برق شهر آزمایش نکن.</small>
        </template>
        <template v-else>
          <p class="hint">چالش {{fa(question+1)}} از ۲</p>
          <h3>{{q[0]}}</h3>
          <div class="challenge-circuits" :class="{comparison:challengeCircuits.length>1}">
            <figure v-for="(setup,i) in challengeCircuits" :key="i" class="circuit challenge-circuit">
              <figcaption v-if="setup.label">{{setup.label}}</figcaption>
              <ElectricCircuit :stage="stage" v-bind="setup" :show-result="false" />
            </figure>
          </div>
          <button v-for="(label,i) in q[1]" :key="i" class="choice" :class="{right:remedied&&i===q[2],wrong:selected===i&&!correct}" :disabled="busy||remedied" @click="answer(i)">{{label}}</button>
          <p v-if="selected!==null" class="hint" role="status">{{remedied?'آفرین! ⭐':'اشکالی ندارد، دوباره انتخاب کن.'}} {{q[3]}}</p>
          <q-btn v-if="remedied" color="primary" :label="question===0?'سؤال بعدی':'ادامه ماجراجویی'" @click="next"/>
        </template>
      </template>
    </section>
  </main>
</template>
<style scoped>
.electric h1,.electric h2,.electric h3,.electric p { margin:0; }
.electric h1 { font-size:clamp(1.2rem,4vw,1.6rem) }
.electric h2 { font-size:1.3rem; }
.guide { display:flex; align-items:center; gap:.7rem; background:#f7e9ff; border-radius:1rem; padding:.6rem; color:#55356d; }
.guide img { width:92px; height:92px; object-fit:contain; border-radius:.8rem; }
.steps { display:grid; grid-template-columns:repeat(6,1fr); gap:.35rem; }
.steps div { border-radius:1rem; background:#eee5f5; color:#665573; text-align:center; padding:.45rem; font-weight:bold; }
.steps .active { background:#7e50bb; color:white; }.steps .done {background:#d9f5d6;color:#285d39;}
.circuit { background:#fff3dc; border:2px solid #e8cce8; border-radius:1.2rem; padding:.5rem; text-align:center; color:#56436a; }
.challenge-circuits { display:grid; gap:.6rem; }
.challenge-circuit { margin:0; }
.challenge-circuit figcaption { font-size:.94rem; font-weight:bold; margin-bottom:.2rem; }
.comparison { grid-template-columns:repeat(3,minmax(0,1fr)); }
.comparison .challenge-circuit { padding:.35rem; }
@media(max-width:500px) { .comparison { grid-template-columns:1fr; } .comparison .challenge-circuit :deep(svg) { max-height:165px; } }
.wire-tip { text-align:center; color:#705192; font-size:.95rem; }
.controls { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.55rem; }
.controls button,.choice { font:inherit; min-height:50px; border:2px solid #d9bce9; border-radius:.85rem; background:#fbf0ff; color:#53346a; padding:.55rem; cursor:pointer; }
.controls button[aria-pressed=true],.choice[aria-pressed=true] { border-color:#39936a; background:#def6e6; }
button:disabled { opacity:.65; cursor:default; }
.choice.right { background:#d8f6dd; border-color:#37824c; opacity:1; }.choice.wrong { background:#fff0dd; border-color:#d59042; }
.hint { color:#6a467a; background:#f7ecff; padding:.55rem; border-radius:.7rem; }
.finish { text-align:center; background:#fff1c8; border-radius:1.2rem; padding:1.4rem; }.finish span { font-size:4rem; }
</style>
