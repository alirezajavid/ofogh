<script setup>
import { computed } from 'vue'
import { fa } from './api'
import Nokhodi from './Nokhodi.vue'

const props = defineProps({ board:Object, busy:Boolean })
const position = defineModel({ type:Number, default:0 })
const endpoints = computed(() => props.board.axis ? [0,4000] : props.board.bounds)
const divisions = computed(() => props.board.axis ? 40 : 10)
const interactive = computed(() => props.board.axis && props.board.marker == null)
const start = computed(() => props.board.axis ? position.value / 40 :
  (props.board.number - endpoints.value[0]) * 100 / props.board.unit)
const marker = computed(() => {
  const b = props.board
  if (b.marker != null) return b.marker/40
  if (b.near != null) return b.near === endpoints.value[0] ? 0 : 100
  return start.value
})
</script>
<template>
  <div class="landscape" dir="ltr">
    <div class="scale" :class="{draggable:interactive}">
      <div class="rail">
        <i v-for="i in divisions+1" :key="i" :style="{left:100*(i-1)/divisions+'%'}"
          :class="{edge:i===1 || i===divisions+1, major:(i-1)%(divisions===40?10:5)===0}"></i>
        <div class="pin" :class="{arrived:board.near!=null}" :style="{left:marker+'%','--start':start+'%'}">
          <Nokhodi class="cat" />
        </div>
        <span v-for="(n,i) in endpoints" :key="i" class="end" :class="{chosen:board.near===n}"
          :style="{left:i*100+'%'}">{{ fa(n) }}</span>
      </div>
      <input v-if="interactive" v-model.number="position" type="range" min="0" max="4000" step="10"
        :disabled="busy" aria-label="جای نخودی روی محور" />
    </div>
    <div class="caption" dir="rtl">{{ interactive ? 'نخودی را روی محور بکش' : 'نخودی' }} · هر فاصله {{ fa(board.axis ? 100 : board.unit/10) }} واحد</div>
  </div>
</template>
<style scoped>
.landscape { border:1px solid #b7e5df; border-radius:20px; background:radial-gradient(circle at 18% 16%,#fff 0 3px,transparent 4px),radial-gradient(circle at 80% 25%,#fff 0 5px,transparent 6px),linear-gradient(#ddf6ff,#f0fffa 65%,#def5eb); padding:0 40px 10px; min-width:0 }
.scale { position:relative; padding:98px 0 59px }
.rail { position:relative; height:7px; background:#126962; border-radius:4px; box-shadow:0 3px #abdcd3 }
.rail i,.pin,.end { position:absolute; transform:translateX(-50%) }
.rail i { width:2px; height:18px; top:-5px; background:#176a69; border-radius:3px }
.rail .major { width:3px; height:28px; top:-10px; background:#104965 }
.rail .edge { width:5px; height:31px; top:-12px }
.pin { top:-5px; width:17px; height:17px; border:3px solid white; border-radius:50%; background:#f27215; box-shadow:0 1px 5px #5e39145c }
.pin::before { content:''; position:absolute; top:-15px; left:50%; transform:translateX(-50%); border:7px solid transparent; border-top:9px solid #e16411 }
.cat { position:absolute; width:clamp(68px,18vw,76px); bottom:26px; left:50%; transform:translateX(-50%) }
.end { top:24px; padding:1px 7px; font-size:clamp(17px,4.7vw,21px); color:#14465f; line-height:1.55; background:white; border-radius:9px; white-space:nowrap; box-shadow:0 2px #b4ded6 }
.chosen { background:#126962; color:#fff }
.caption { color:#23625e; font-size:14px; line-height:1.6 }
.draggable:focus-within { outline:2px dashed #5e4d9c; outline-offset:3px; border-radius:10px }
.scale input { -webkit-appearance:none; position:absolute; inset:0 -16px 31px; width:calc(100% + 32px); height:calc(100% - 31px); margin:0; opacity:0; appearance:none; cursor:grab; touch-action:pan-y; direction:ltr }
.scale input::-webkit-slider-thumb { -webkit-appearance:none; appearance:none; width:32px; height:44px }
.scale input::-moz-range-thumb { width:32px; height:44px; border:0 }
.arrived { animation:travel .8s ease-in-out both }
@keyframes travel { from { left:var(--start) } }
@media(prefers-reduced-motion:reduce) { .arrived { animation:none } }
</style>
