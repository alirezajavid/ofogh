<script setup>
import { computed, onMounted, ref } from 'vue'
import { api, fa } from './api'
import { stages, materials, lampStates } from './electricity'
import mascot from './assets/game-electricity.webp'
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
const brightness = computed(() => stage.value===4 && battery.value===1 ? '#ffd11a' : stage.value===2 ? '#f5e7ad' : '#ffe66b')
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
      <header class="split"><h1>مهندس کوچک برق</h1><router-link :to="path+'/science'">بازگشت</router-link></header>
      <div class="guide"><img :src="mascot" alt="مهندس کوچک برق" /><div><strong>سلام مهندس کوچولو! ⚡</strong><p>با هم دنیای برق را کشف کنیم!</p></div></div>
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
            <svg viewBox="0 0 320 210" role="img" aria-label="شبیه‌ساز مدار الکتریکی" dir="ltr">
              <!-- The battery sits on the bottom edge; open gaps really break the drawn paths. -->
              <g fill="none" stroke="#67577d" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M110 174 H32 V48 H74"/>
                <path v-if="stage!==3 && stage!==2" :d="stage===0&&!wireA?'M74 48 H100 M121 48 H138':'M74 48 H138'" />
                <path v-if="stage===0" :d="wireB?'M182 48 H288 V174 H210':'M182 48 H215 M243 48 H288 V174 H210'"/>
                <path v-if="stage===1" d="M182 48 H288 V86 M288 116 V174 H210"/>
                <path v-if="stage===1" :d="switchOn?'M288 86 V116':'M288 86 L267 111'"/>
                <path v-if="stage===2" :d="wireA?'M74 48 H88':'M74 48 H78'"/>
                <path v-if="stage===2" d="M132 48 H178"/>
                <path v-if="stage===2" :d="wireB?'M222 48 H288 V174 H210':'M222 48 H242 M267 48 H288 V174 H210'"/>
                <path v-if="stage===3" :d="wireA?'M74 48 H138':'M74 48 H95 M115 48 H138'"/>
                <path v-if="stage===3" d="M182 48 H288 V174 H210 M32 108 H85 M182 108 H288"/>
                <path v-if="stage===3" :d="wireB?'M85 108 H138':'M85 108 H99 M119 108 H138'"/>
                <path v-if="stage===4" d="M182 48 H288 V174 H210"/>
                <path v-if="stage===5" d="M182 48 H288 V102 H190 M130 102 H82 V143 H210 V174"/>
              </g>
              <g v-if="stage===1" fill="#67577d"><circle cx="288" cy="86" r="4"/><circle cx="288" cy="116" r="4"/></g>
              <g v-if="stage===5">
                <rect x="130" y="88" width="60" height="28" rx="8" :fill="material===null?'#fff':materials[material].conducts?'#b4c6de':'#dfb89f'" stroke="#67577d" stroke-dasharray="4 3"/>
                <text x="160" y="108" text-anchor="middle" font-size="17">{{material===null?'؟':materials[material].icon}}</text>
              </g>
              <g v-for="(pos,i) in stage===2?[[110,48],[200,48]]:stage===3?[[160,48],[160,108]]:[[160,48]]" :key="i" :transform="'translate('+pos[0]+' '+pos[1]+')'">
                <g v-if="!(removed && i===0 && (stage===2||stage===3))">
                  <circle v-if="lamps[i]" r="31" :fill="brightness" opacity=".23"/>
                  <circle r="22" :fill="lamps[i]?brightness:'#e5e3ef'" stroke="#67577d" stroke-width="3" />
                  <path d="M-11 -11 L11 11 M11 -11 L-11 11" stroke="#67577d" stroke-width="2.5"/>
                </g>
                <circle v-else r="22" fill="none" stroke="#a98cbb" stroke-width="2" stroke-dasharray="4 5"/>
              </g>
              <g v-if="stage===4 && battery!==0">
                <rect x="110" y="158" width="48" height="32" rx="5" fill="#9d71e7"/><rect x="162" y="158" width="48" height="32" rx="5" fill="#9d71e7"/>
                <text x="134" y="179" fill="white" text-anchor="middle" font-size="16">− +</text><text x="186" y="179" fill="white" text-anchor="middle" font-size="16">{{battery===2?'+ −':'− +'}}</text>
                <path d="M158 174 H162" stroke="#67577d" stroke-width="4"/>
              </g>
              <g v-else><rect x="110" y="158" width="100" height="32" rx="6" fill="#9d71e7"/><text x="124" y="179" fill="white" font-size="18">−</text><text x="190" y="179" fill="white" font-size="18">+</text><text x="160" y="178" fill="white" text-anchor="middle" font-size="12">1.5V</text></g>
            </svg>
            <strong role="status">{{lamps[0]||lamps[1]?'💡 '+(stage===2||stage===3?(lamps[0]&&lamps[1]?'هر دو چراغ روشن‌اند':'یک چراغ روشن است'):'لامپ روشن است'):'لامپ‌ها خاموش‌اند'}}</strong>
          </div>
          <div v-if="[0,2,3].includes(stage)" class="controls">
            <button :aria-pressed="wireA" @click="wireA=!wireA">{{wireA?'قطع':'وصل'}} {{stage===3?'شاخه اول':'سیم اول'}}</button>
            <button :aria-pressed="wireB" @click="wireB=!wireB">{{wireB?'قطع':'وصل'}} {{stage===3?'شاخه دوم':'سیم دوم'}}</button>
            <button v-if="stage!==0" :disabled="!wireA||!wireB" :aria-pressed="removed" @click="removeLamp">{{removed?'وصل دوباره لامپ اول':'جدا کردن لامپ اول'}}</button>
          </div>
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
.circuit svg { width:100%; max-height:290px; display:block; }
.controls { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.55rem; }
.controls button,.choice { font:inherit; min-height:50px; border:2px solid #d9bce9; border-radius:.85rem; background:#fbf0ff; color:#53346a; padding:.55rem; cursor:pointer; }
.controls button[aria-pressed=true],.choice[aria-pressed=true] { border-color:#39936a; background:#def6e6; }
button:disabled { opacity:.65; cursor:default; }
.choice.right { background:#d8f6dd; border-color:#37824c; opacity:1; }.choice.wrong { background:#fff0dd; border-color:#d59042; }
.hint { color:#6a467a; background:#f7ecff; padding:.55rem; border-radius:.7rem; }
.finish { text-align:center; background:#fff1c8; border-radius:1.2rem; padding:1.4rem; }.finish span { font-size:4rem; }
</style>
