<script setup>
import { computed } from 'vue'
import { fa } from './api'
const props = defineProps({ question: Object, wrong: Boolean })
const step = computed(() => props.question.step)
const board = computed(() => step.value?.board || props.question.solution)
const active = (key, pos) => step.value?.key === key && step.value.slot === pos
const highlight = i => step.value?.key === 'bring_down' ? step.value.slot === i
  : step.value?.key === 'quotient' && !board.value.rows.length && i <= board.value.end
const digit = value => value === '' || value === undefined ? '' : fa(value)
</script>
<template>
  <div v-if="board" class="division-board" dir="ltr" :class="{wrong}" aria-label="محاسبه تقسیم ستونی">
    <div class="work">
      <small>مقسوم</small>
      <div class="line">
        <span v-for="(ch,i) in board.dividend.split('')" :key="i" :class="{source:highlight(i)}">{{ digit(ch) }}</span>
      </div>
      <div v-for="(row,j) in board.rows" :key="j" class="line" :class="{subtract:row.minus}">
        <span v-for="(ch,i) in row.cells" :key="i"
          :class="{slot:j===board.rows.length-1 && step && !['quotient','divisor'].includes(step.key) && i===step.slot,
            source:j===board.rows.length-1 && step?.key==='quotient' && ch!==''}">{{ digit(ch) }}</span>
      </div>
      <small v-if="!step || step.key==='remainder'" class="rest">باقی‌مانده</small>
    </div>
    <div class="right">
      <small>مقسوم‌علیه</small>
      <div class="line divisor">
        <span v-for="i in Math.max(1, board.divisor.length + (step?.key==='divisor' ? 1 : 0))" :key="i"
          :class="{slot:active('divisor',i-1)}">{{ digit(board.divisor[i-1]) }}</span>
      </div>
      <div class="line quotient">
        <span v-for="i in Math.max(1,board.quotient.length + (step?.key==='quotient' ? 1 : 0))" :key="i"
          :class="{slot:active('quotient',i-1)}">{{ digit(board.quotient[i-1]) }}</span>
      </div>
      <small>خارج‌قسمت</small>
    </div>
  </div>
</template>
<style scoped>
.division-board { --cell:clamp(28px,8.5vw,41px); display:flex; justify-content:center; align-items:start; padding:10px 0; background:#f6f3ff; border-radius:18px; color:#2c305d; }
.work { padding:0 6px 0 18px; }
.right { min-width:calc(2 * var(--cell) + 10px); }
.division-board small { display:block; font-size:15px; line-height:24px; font-weight:bold; text-align:center; }
.division-board .rest { color:#14745a; }
.line { display:flex; position:relative; justify-content:center; align-items:center; height:calc(var(--cell) + 5px); }
.line span { display:grid; place-items:center; width:var(--cell); height:var(--cell); font-size:clamp(22px,6.6vw,32px); line-height:1; font-weight:bold; border-radius:7px; }
.work .line { justify-content:flex-end; }
.divisor { border-left:3px solid; border-bottom:3px solid; }
.quotient { color:#106655; }
.subtract { border-bottom:2px solid #8277a2; color:#6945a7; }
.subtract::before { content:'−'; position:absolute; left:-17px; font-size:21px; }
.source { background:#d7e9ff; color:#114d91; }
.slot { background:#ffe498; box-shadow:inset 0 0 0 2px #b26a09; }
.wrong .slot { background:#ffe1dc; box-shadow:inset 0 0 0 2px #ad302a; }
</style>
