<script setup>
import { computed } from 'vue'
import { fa } from './api'
const props = defineProps({ step: Object, selected: Number })
const emit = defineEmits(['cut'])
const colors = ['#83c8ff', '#ffd176', '#8ee2a3', '#e7a9ef']
const rowCut = computed(() => props.step.rowCut || (props.step.axis === 'row' ? props.selected : 0))
const colCut = computed(() => props.step.colCut || (props.step.axis === 'col' ? props.selected : 0))
const parts = computed(() => {
  const { rows, cols } = props.step
  if (!rowCut.value || !colCut.value) return []
  return [[rowCut.value,colCut.value],[rowCut.value,cols-colCut.value],[rows-rowCut.value,colCut.value],[rows-rowCut.value,cols-colCut.value]]
})
function cellColor(r,c) {
  const index = (rowCut.value && r >= rowCut.value ? 2 : 0) + (colCut.value && c >= colCut.value ? 1 : 0)
  return props.step.active === undefined || index <= props.step.active ? colors[index] : '#f1f5f9'
}
</script>
<template>
  <div class="tile-board">
    <strong>{{ fa(step.rows) }} ردیف و {{ fa(step.cols) }} ستون</strong>
    <svg :viewBox="'-1 -1 '+(step.cols+2)+' '+(step.rows+2)" role="img" aria-label="نقشه شطرنجی حیاط">
      <g v-for="r in step.rows" :key="r">
        <rect v-for="c in step.cols" :key="c" :x="c-1" :y="r-1" width="1" height="1" :fill="cellColor(r-1,c-1)" stroke="#fff" stroke-width=".08" />
      </g>
      <path v-if="rowCut" :d="'M0 '+rowCut+' H'+step.cols" stroke="#334155" stroke-width=".25"/>
      <path v-if="colCut" :d="'M'+colCut+' 0 V'+step.rows" stroke="#334155" stroke-width=".25"/>
    </svg>
    <div v-if="step.axis" class="cut-options">
      <button v-for="n in (step.axis==='row'?step.rows-1:step.cols-1)" :key="n" :class="{chosen:selected===n}" @click="emit('cut',n)">{{ fa(n) }}</button>
    </div>
    <div v-if="parts.length && step.active!==undefined" class="parts" dir="ltr">
      <div v-for="([r,c],i) in parts" :key="i" :style="{background: colors[i], opacity:i>step.active?0.45:1}" :class="{current:i===step.active}">
        {{ fa(r) }} × {{ fa(c) }} = {{ i<step.active ? fa(r*c) : '؟' }}
      </div>
    </div>
  </div>
</template>
<style scoped>
.tile-board { display:grid; gap:12px; }
svg { width:100%; max-height:330px; }
.cut-options { display:flex; flex-wrap:wrap; gap:6px; justify-content:center; }
button { min-width:44px; min-height:44px; border:1px solid #b9d1e6; border-radius:10px; background:#fff; font:inherit; }
.chosen { background:#234f91; color:white; }
.parts { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
.parts div { padding:10px; border-radius:10px; color:#26344a; }
.current { outline:3px solid #334155; }
</style>
