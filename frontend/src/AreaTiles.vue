<script setup>
import { computed } from 'vue'
import { fa } from './api'
const props = defineProps({ step: Object, selected: Number, busy: Boolean, wrong: Boolean })
const emit = defineEmits(['cut', 'submit'])
const equation = defineModel({ type: Array, required: true })
function enter(event, index) {
  if (index === 2) emit('submit')
  else event.target.closest('.equation').querySelectorAll('input')[index + 1].focus()
}
const colors = ['#83c8ff', '#ffd176', '#8ee2a3', '#e7a9ef']
const rowCut = computed(() => props.step.rowCut || (props.step.axis === 'row' ? props.selected : 0))
const colCut = computed(() => props.step.colCut || (props.step.axis === 'col' ? props.selected : 0))
const parts = computed(() => {
  const { rows, cols } = props.step
  if (!rowCut.value || !colCut.value) return []
  return [[rowCut.value,colCut.value],[rowCut.value,cols-colCut.value],[rows-rowCut.value,colCut.value],[rows-rowCut.value,cols-colCut.value]]
    .map(([r,c],i) => ({r,c,i})).filter(({r,c}) => r>0 && c>0)
})
function selectBoundary(event) {
  if (!props.step.axis) return
  const svg = event.currentTarget
  const point = svg.createSVGPoint()
  point.x = event.clientX
  point.y = event.clientY
  const local = point.matrixTransform(svg.getScreenCTM().inverse())
  const row = props.step.axis === 'row'
  const limit = row ? props.step.rows : props.step.cols
  const position = Math.round(row ? local.y : local.x)
  if (position > 0 && position < limit) emit('cut', position)
}
function moveBoundary(event) {
  if (!props.step.axis) return
  const row = props.step.axis === 'row'
  const delta = row ? { ArrowDown: 1, ArrowUp: -1 } : { ArrowRight: 1, ArrowLeft: -1 }
  if (!(event.key in delta)) return
  event.preventDefault()
  const limit = row ? props.step.rows : props.step.cols
  emit('cut', Math.max(1, Math.min(limit - 1, (props.selected || 0) + delta[event.key])))
}
function cellColor(r,c) {
  const index = (rowCut.value && r >= rowCut.value ? 2 : 0) + (colCut.value && c >= colCut.value ? 1 : 0)
  return props.step.active === undefined || index <= props.step.active ? colors[index] : '#f1f5f9'
}
</script>
<template>
  <div class="tile-board">
    <strong>{{ fa(step.rows) }} ردیف و {{ fa(step.cols) }} ستون</strong>
    <div v-if="step.kind === 'area_product'" dir="ltr" class="diagram"
      :style="{gridTemplateColumns: colCut < step.cols ? 'auto minmax(0, 1.25fr) minmax(0, 1fr)' : 'auto minmax(0, 1fr)'}">
      <span></span>
      <b>{{ fa(colCut) }}</b>
      <b v-if="colCut < step.cols">{{ fa(step.cols - colCut) }}</b>
      <template v-for="{r,c,i} in parts" :key="i">
        <b v-if="i % 2 === 0">{{ fa(r) }}</b>
        <div class="piece" :class="{current:i===step.active, wrong:wrong && i===step.active}"
          :style="{backgroundColor: colors[i], backgroundSize: (100/c)+'% '+(100/r)+'%'}">
          <div v-if="i===step.active" class="equation" role="group" aria-label="ضرب این قسمت">
            <template v-for="(label,j) in ['عامل اول','عامل دوم','حاصل ضرب']" :key="label">
              <span v-if="j">{{ j===1 ? '×' : '=' }}</span>
              <input :value="equation[j]" :aria-label="label" :disabled="busy" inputmode="numeric"
                autocomplete="off" :maxlength="j===2 ? 4 : 2" :enterkeyhint="j===2 ? 'done' : 'next'"
                @input="equation = equation.map((v,k) => k===j ? $event.target.value : v)"
                @keydown.enter.prevent="enter($event,j)" />
            </template>
          </div>
          <strong v-else-if="i<step.active">{{ fa(r) }} × {{ fa(c) }} = {{ fa(r*c) }}</strong>
        </div>
      </template>
    </div>
    <svg v-else :viewBox="'-1 -1 '+(step.cols+2)+' '+(step.rows+2)" :role="step.axis ? 'slider' : 'img'" :tabindex="step.axis ? 0 : undefined" :aria-valuemin="step.axis ? 1 : undefined" :aria-valuemax="step.axis ? (step.axis === 'row' ? step.rows : step.cols)-1 : undefined" :aria-valuenow="step.axis ? selected || 1 : undefined" aria-label="نقشه شطرنجی حیاط" :class="{ cutting: step.axis }" @click="selectBoundary" @keydown="moveBoundary">
      <g v-for="r in step.rows" :key="r">
        <rect v-for="c in step.cols" :key="c" :x="c-1" :y="r-1" width="1" height="1" :fill="cellColor(r-1,c-1)" stroke="#fff" stroke-width=".08" />
      </g>
      <path v-if="rowCut && rowCut < step.rows" :d="'M0 '+rowCut+' H'+step.cols" stroke="#334155" stroke-width=".25"/>
      <path v-if="colCut && colCut < step.cols" :d="'M'+colCut+' 0 V'+step.rows" stroke="#334155" stroke-width=".25"/>
      <g v-if="parts.length && step.active!==undefined" pointer-events="none">
        <g v-for="({r,c,i}) in parts" :key="i" :transform="'translate('+((i%2 ? colCut : 0)+c/2)+','+((i>=2 ? rowCut : 0)+r/2)+')'">
          <text v-if="i<=step.active" :font-size="Math.min(2.4, r*.65, c*.4)" text-anchor="middle" dominant-baseline="central" fill="#17283c" stroke="white" stroke-width=".12" paint-order="stroke" font-weight="bold">{{ i<step.active ? fa(r*c) : '؟' }}</text>
        </g>
      </g>
    </svg>
    <p v-if="step.axis" class="cut-help">{{ selected ? 'مرز انتخاب‌شده: '+fa(selected) : 'روی خط بین کاشی‌ها بزن.' }}</p>
    <div v-if="step.active === 4" class="column-sum" dir="ltr" aria-label="جمع ستونی حاصل ضرب‌ها">
      <div v-for="({r,c,i},position) in parts" :key="i" class="sum-row">
        <span class="sum-sign">{{ position === parts.length - 1 ? '+' : '' }}</span>
        <span v-for="(digit,j) in String(r*c).padStart(4,' ').split('')" :key="j" class="sum-digit">{{ digit === ' ' ? '' : fa(Number(digit)) }}</span>
      </div>
      <div class="sum-line"></div>
    </div>

  </div>
</template>
<style scoped>
.tile-board { display:grid; gap:12px; }
svg { width:100%; max-height:330px; }
.cutting { cursor:crosshair; touch-action:manipulation; }
.cutting:focus-visible { outline:3px solid #234f91; }
.cut-help { margin:0; color:#24578a; }
.diagram { display:grid; gap:3px; align-items:stretch; font-weight:bold; font-size:18px; color:#17283c; }
.diagram b { align-self:center; padding:2px; }
.piece { display:grid; place-items:center; min-height:116px; border-radius:8px;
  background-image:linear-gradient(to right,#ffffff96 1px,transparent 1px),linear-gradient(to bottom,#ffffff96 1px,transparent 1px); }
.piece strong { background:#fffffff2; padding:4px; border-radius:8px; font-size:clamp(14px,3vw,19px); }
.current { box-shadow:inset 0 0 0 3px #334155; }
.wrong { box-shadow:inset 0 0 0 4px #bd1829; }
.equation { font-size:18px; line-height:1.2; display:grid; grid-template-columns:1fr 16px 1fr; gap:4px 1px; align-items:center;
  width:min(94%,132px); background:#ffffffeb; border-radius:10px; padding:5px; }
.equation input { width:100%; min-width:0; height:42px; border:1px solid #526781; border-radius:7px; background:white; text-align:center; font:inherit; }
.equation input:focus { outline:3px solid #6443c0; }
.equation span { font-size:18px; line-height:1; }
.equation span:last-of-type { grid-column:1; justify-self:start; padding-left:3px; grid-row:2; }
.equation input:last-child { grid-column:1 / -1; grid-row:2; width:calc(100% - 19px); justify-self:end; }
.column-sum { width:max-content; max-width:100%; margin:0 auto; padding:12px 18px; border-radius:16px; background:#f4efff; color:#29334b; font-size:clamp(1.7rem,7vw,2.4rem); font-weight:bold; }
.sum-row { display:grid; grid-template-columns:repeat(5,1.05em); gap:.12em; align-items:center; line-height:1.55; }
.sum-digit { text-align:center; }
.sum-sign { text-align:center; }
.sum-line { border-top:3px solid currentColor; margin-top:.15em; }
</style>
