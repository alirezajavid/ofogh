<script setup>
import { computed } from 'vue'
import { fa } from './api'
const props = defineProps({
  parts:{type:Number,required:true}, painted:{type:Number,default:0}, selected:{type:Array,default:()=>[]},
  mode:{type:String,default:'add'}, model:{type:String,default:'rectangle'}, interactive:Boolean
})
const emit = defineEmits(['toggle'])
const cells = computed(() => Array.from({length:props.parts},(_,i)=>i))
function active(i){return props.mode==='remove' ? i<props.painted : i>=props.painted}
function state(i){return props.selected.includes(i) ? (props.mode==='remove'?'removed':'new') : i<props.painted?'painted':'empty'}
function label(i){return 'قسمت '+fa(i+1)+(state(i)==='removed'?' حذف شده':state(i)==='empty'?' بدون رنگ':' رنگی')}
function wedge(i){
  if(props.parts===1)return 'M 100 8 A 92 92 0 1 1 100 192 A 92 92 0 1 1 100 8 Z'
  const start=2*Math.PI*i/props.parts-Math.PI/2,end=2*Math.PI*(i+1)/props.parts-Math.PI/2
  return 'M100 100 L'+(100+92*Math.cos(start))+' '+(100+92*Math.sin(start))+' A92 92 0 '+(end-start>Math.PI?1:0)+' 1 '+(100+92*Math.cos(end))+' '+(100+92*Math.sin(end))+' Z'
}
const count=computed(()=>props.painted+(props.mode==='remove'?-1:1)*props.selected.length)
</script>
<template>
  <figure class="fraction-shape" dir="ltr">
    <svg v-if="model==='pizza'" class="pizza" viewBox="0 0 200 200" role="img" aria-label="شکل دایره‌ای کسر">
      <path v-for="i in cells" :key="i" :d="wedge(i)" :class="state(i)" stroke="#654321" stroke-width="1.5" />
    </svg>
    <div v-if="model==='axis'" class="axis">
      <span v-for="n in parts+1" :key="n" :style="{left:((n-1)/parts*100)+'%'}" class="tick"></span>
      <span class="zero">۰</span><span class="one">۱</span>
    </div>
    <div :class="['pieces',model]" :style="{'--parts':parts}" v-if="model!=='pizza'||interactive">
      <button v-for="i in cells" :key="i" type="button" :class="state(i)" :disabled="!interactive||!active(i)" :aria-label="label(i)" :aria-pressed="state(i)!=='empty'" @click="emit('toggle',i)">
        <span v-if="state(i)==='removed'">×</span><span v-else-if="model==='pizza'">{{ fa(i+1) }}</span>
      </button>
    </div>
    <figcaption dir="rtl"> {{ fa(count) }} قسمت رنگی از {{ fa(parts) }} قسمت مساوی</figcaption>
  </figure>
</template>
<style scoped>
.fraction-shape{width:100%;margin:4px auto;max-width:600px;--paint:#f7b83f;--new:#56c7a6;--empty:#f5eefc;--removed:#f5bac7}
.pieces{display:grid;grid-template-columns:repeat(var(--parts),minmax(0,1fr));border:2px solid #775aa0;border-radius:8px;overflow:hidden}
.pieces button{padding:0;min-width:0;height:68px;border:0;border-right:1px solid #775aa0;font:inherit;color:#533457;cursor:pointer;opacity:1;touch-action:manipulation}
.pieces button:last-child{border-right:0}
.pieces button:disabled{cursor:default}
.painted{fill:var(--paint);background:var(--paint)}.new{fill:var(--new);background:var(--new)}.empty{fill:var(--empty);background:var(--empty)}
.removed{fill:var(--removed);background:repeating-linear-gradient(45deg,#f5bac7,#f5bac7 4px,#fff 4px,#fff 8px);color:#922a51!important;font-size:1.5rem!important}
.chocolate{--paint:#b87949;--new:#dca26b;--empty:#efe0cf}.chocolate button{box-shadow:inset 0 0 0 2px #ffffff50}
.pizza{width:min(230px,70%);display:block;margin:auto;--paint:#ffbd55;--new:#70c8a4;--empty:#fff0d4}
.pieces.pizza{width:100%;border:1px solid #775aa0;display:grid;margin-top:8px}.pieces.pizza button{height:48px}
.axis{height:25px;border-top:2px solid #523f7c;position:relative;margin:24px 2px 0}.tick{height:9px;border-left:1px solid #523f7c;position:absolute;top:-6px}.zero,.one{position:absolute;top:3px}.zero{left:0}.one{right:0}
.pieces.axis{margin:0;height:auto;border-top:0}.pieces.axis button{height:48px}
figcaption{font-size:.92rem;margin:5px 0;color:#53436c}
</style>
