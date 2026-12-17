<script setup>
import { computed, ref, watch } from 'vue'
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
const board = ref(null)
const boardWidth = ref(0)
watch(board, (el, _, onCleanup) => {
  if (!el) return
  const observer = new ResizeObserver(([entry]) => { boardWidth.value = entry.contentRect.width })
  observer.observe(el)
  onCleanup(() => observer.disconnect())
})
const unit = computed(() => boardWidth.value / props.step.cols)
const activePart = computed(() => parts.value.find(part => part.i === props.step.active))
// Keep the keypad outside narrow strips so it never changes the scale of the tiles.
const outside = computed(() => activePart.value &&
  (activePart.value.c * unit.value < 204 || activePart.value.r * unit.value < 60))
function pieceStyle({r,c,i}) {
  const { rows, cols } = props.step
  return {
    left: (i % 2 ? 100 * colCut.value / cols : 0) + '%',
    top: (i >= 2 ? 100 * rowCut.value / rows : 0) + '%',
    width: 100 * c / cols + '%', height: 100 * r / rows + '%',
    backgroundColor: colors[i],
  }
}
const equationStyle = computed(() => {
  const { r, c, i } = activePart.value
  if (outside.value) return { backgroundColor: colors[i] }
  return {
    left: ((i % 2 ? colCut.value : 0) + c / 2) * unit.value + 'px',
    top: ((i >= 2 ? rowCut.value : 0) + r / 2) * unit.value + 'px',
  }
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
    <div v-if="step.kind === 'area_product'" dir="ltr" class="diagram">
      <div ref="board" class="board" :class="{extended:outside}"
        :style="{aspectRatio: step.cols + ' / ' + step.rows, maxWidth: (420 * step.cols / step.rows) + 'px'}">
        <div v-for="part in parts" :key="part.i" class="piece" :style="pieceStyle(part)"
          :class="{current:part.i===step.active, wrong:wrong && part.i===step.active}">
          <b v-if="part.i<2" class="cols">{{ fa(part.c) }}</b>
          <b v-if="part.i%2===0" class="rows">{{ fa(part.r) }}</b>
          <svg :viewBox="'0 0 '+part.c+' '+part.r" aria-hidden="true">
            <path v-for="n in part.c-1" :key="'c'+n" :d="'M'+n+' 0 V'+part.r" />
            <path v-for="n in part.r-1" :key="'r'+n" :d="'M0 '+n+' H'+part.c" />
          </svg>
          <strong v-if="part.i<step.active && part.c*unit>=32 && part.r*unit>=24">
            <template v-if="part.c*unit>=130">{{ fa(part.r) }} × {{ fa(part.c) }} = </template>{{ fa(part.r*part.c) }}
          </strong>
        </div>
        <div :class="['equation', {outside}]" :style="equationStyle" role="group" aria-label="ضرب این قسمت">
          <template v-for="(label,j) in ['عامل اول','عامل دوم','حاصل ضرب']" :key="label">
            <span v-if="j">{{ j===1 ? '×' : '=' }}</span>
            <input :value="equation[j]" :aria-label="label" :disabled="busy" inputmode="numeric"
              autocomplete="off" :maxlength="j===2 ? 4 : 2" :enterkeyhint="j===2 ? 'done' : 'next'"
              @input="equation = equation.map((v,k) => k===j ? $event.target.value : v)"
              @keydown.enter.prevent="enter($event,j)" />
          </template>
        </div>
      </div>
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
.diagram { padding:28px 8px 0 30px; font-weight:bold; font-size:18px; line-height:1.2; color:#17283c; }
.board { position:relative; width:100%; margin:auto; }
.board.extended { margin-bottom:66px; }
.piece { position:absolute; display:grid; place-items:center; }
.piece svg { position:absolute; inset:0; height:100%; max-height:none; }
.piece path { stroke:white; stroke-width:1; vector-effect:non-scaling-stroke; }
.piece b { position:absolute; white-space:nowrap; font-size:18px; line-height:1; }
.cols { bottom:calc(100% + 6px); left:50%; transform:translateX(-50%); }
.rows { right:calc(100% + 6px); top:50%; transform:translateY(-50%); }
.piece strong { position:relative; white-space:nowrap; background:#fffffff2; padding:2px; border-radius:6px; font-size:16px; line-height:1; }
.current::after { content:""; position:absolute; inset:0; box-shadow:inset 0 0 0 2px #17283c; }
.wrong::after { box-shadow:inset 0 0 0 3px #bd1829; }
.equation { position:absolute; transform:translate(-50%,-50%); display:grid; align-items:center;
  grid-template-columns:44px 20px 44px 20px 60px; font-size:18px; font-weight:bold;
  width:max-content; background:#fffffff5; border-radius:10px; padding:4px; }
.equation.outside { top:calc(100% + 10px); left:50%; transform:translateX(-50%); }
.equation input { width:100%; min-width:0; height:44px; border:1px solid #526781; border-radius:7px; background:white; text-align:center; font:inherit; }
.equation input:focus { outline:3px solid #6443c0; }
.equation span { font-size:18px; line-height:1; }
.column-sum { width:max-content; max-width:100%; margin:0 auto; padding:12px 18px; border-radius:16px; background:#f4efff; color:#29334b; font-size:clamp(1.7rem,7vw,2.4rem); font-weight:bold; }
.sum-row { display:grid; grid-template-columns:repeat(5,1.05em); gap:.12em; align-items:center; line-height:1.55; }
.sum-digit { text-align:center; }
.sum-sign { text-align:center; }
.sum-line { border-top:3px solid currentColor; margin-top:.15em; }
</style>
