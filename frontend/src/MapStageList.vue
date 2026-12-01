<script setup>
import { computed } from 'vue'
import { fa } from './api'
import mapPicture from './assets/game-map.svg'

const props = defineProps({
  nickname: String,
  levels: { type: Array, required: true },
  busy: Boolean,
})
const emit = defineEmits(['start'])

const scenes = [
  { names: /رسالت/, position: '0% 0%', color: '#f8dbc8' },
  { names: /پرندگان/, position: '50% 0%', color: '#d8eed6' },
  { names: /دروازه دولت|مترو/, position: '100% 0%', color: '#e5dcfa' },
  { names: /تجریش/, position: '0% 50%', color: '#ffdee7' },
  { names: /بازار.*تهران|بازار بزرگ(?! ایران)/, position: '50% 50%', color: '#ffe2c8' },
  { names: /مهرآباد|مهر آباد|فرودگاه/, position: '100% 50%', color: '#d7effa' },
  { names: /شهربازی|ارم/, position: '0% 100%', color: '#ede0fb' },
  { names: /ایران مال|ایرانمال|بازار بزرگ ایران/, position: '50% 100%', color: '#d3efea' },
]
const defaultScene = { position: '100% 100%', color: '#fff0bd' }
const cards = computed(() => props.levels.map(level => {
  const name = level.destination.replaceAll('ي', 'ی').replaceAll('ك', 'ک').replace(/[\s\u200c]+/g, ' ')
  const scene = scenes.find(({ names }) => names.test(name)) ?? defaultScene
  return { level, position: scene.position, color: scene.color }
}))
const completed = computed(() => props.levels.filter(level => level.record).length)
</script>

<template>
  <section class="stage-list" aria-labelledby="stage-list-title" :aria-busy="busy">
    <div class="trip-banner">
      <div>
        <p>سلام، {{ nickname }}!</p>
        <h2 id="stage-list-title">از مدرسه افق امروز کجا بریم؟!</h2>
        <p v-if="levels.length">روی مقصدی که بازه بزن تا راه بیفتیم!</p>
      </div>
      <img :src="mapPicture" alt="" width="480" height="300" />
    </div>

    <p v-if="!levels.length" class="panel">معلم هنوز مرحله‌ای برای کلاس تعریف نکرده.</p>
    <template v-else>
      <div class="trip-progress">
        <span>{{ fa(completed) }} از {{ fa(levels.length) }} مقصد پیدا شده</span>
        <progress :value="completed" :max="levels.length" aria-label="پیشرفت نقشه‌خوانی" />
      </div>
      <ol class="stop-grid">
        <li v-for="({ level, position, color }, index) in cards" :key="level.id">
          <component
            :is="level.locked ? 'div' : 'button'"
            class="stop-card"
            :class="{ 'stop-card-locked': level.locked, 'stop-card-completed': level.record }"
            :type="level.locked ? undefined : 'button'"
            :disabled="level.locked ? undefined : busy"
            :aria-labelledby="level.locked ? undefined : 'stop-title-' + level.id + ' stop-status-' + level.id"
            :aria-describedby="!level.locked && level.record ? 'stop-record-' + level.id : undefined"
            :style="{ '--scene-position': position, '--scene-color': color }"
            @click="!level.locked && emit('start', level)"
          >
            <span class="stop-picture" aria-hidden="true">
              <span class="stop-scene"></span>
              <span class="stop-number">{{ fa(index + 1) }}</span>
              <span v-if="level.locked || level.record" class="stop-badge">{{ level.locked ? '🔒' : '⭐' }}</span>
            </span>
            <span class="stop-content">
              <span :id="'stop-title-' + level.id" class="stop-title">{{ level.destination }}</span>
              <span v-if="level.locked" class="stop-note">با پیدا کردن مقصد قبلی باز می‌شه.</span>
              <span v-else :id="'stop-status-' + level.id" class="stop-action">
                {{ level.record ? 'دوباره بریم' : 'بزن بریم' }} <span aria-hidden="true">←</span>
              </span>
              <span v-if="level.record" :id="'stop-record-' + level.id" class="stop-note">
                بهترین زمان {{ fa((level.record.elapsed_ms / 1000).toFixed(1)) }} ثانیه · {{ fa(level.record.points) }} امتیاز
              </span>
            </span>
          </component>
        </li>
      </ol>
    </template>
  </section>
</template>

<style scoped>
.stage-list { display: grid; gap: 1rem; color: #233a3b; }
.trip-banner {
  position: relative;
  isolation: isolate;
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(5rem, 38%);
  align-items: center;
  gap: .55rem;
  padding: clamp(.85rem, 3vw, 1.5rem);
  overflow: hidden;
  border: 1px solid #fff;
  border-radius: 1.45rem;
  background: linear-gradient(135deg, #cceee5, #e5f6df 56%, #f8f6c9);
  box-shadow: 0 5px 0 #c2ded8, 0 10px 24px #28545619;
}
.trip-banner::before {
  content: '';
  position: absolute;
  z-index: -1;
  inset: -4rem auto -5rem -1rem;
  width: 56%;
  border: 2px dashed #fff;
  border-radius: 46%;
  transform: rotate(-20deg);
}
.trip-banner p { line-height: 1.6; }
.trip-banner h2 {
  margin-block: .1rem;
  color: #174e48;
  font-size: clamp(1.7rem, 5vw, 2.8rem);
  font-weight: 800;
  line-height: 1.25;
}
.trip-banner img { display: block; width: 100%; height: auto; }
.trip-progress { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem .7rem; }
.trip-progress span {
  padding: .2rem .65rem;
  border-radius: 1rem;
  background: #fff;
  color: #275b54;
  font-size: .88rem;
  font-weight: 700;
}
.trip-progress progress {
  flex: 1;
  min-width: 5rem;
  height: .55rem;
  accent-color: #347e69;
}
.stop-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 12.35rem), 1fr));
  gap: 1rem;
  padding: 0;
  margin: 0;
  list-style: none;
}
.stop-grid > li { display: grid; min-width: 0; }
.stop-card {
  display: flex;
  flex-direction: column;
  width: 100%;
  padding: .25rem;
  border: 1px solid #fff;
  border-radius: 1.15rem;
  background: #fff;
  color: inherit;
  text-align: start;
  box-shadow: 0 4px 0 var(--scene-color), 0 7px 17px #5642721c;
}
button.stop-card {
  cursor: pointer;
  -webkit-tap-highlight-color: transparent;
  transition: transform .18s ease, box-shadow .18s ease;
}
button.stop-card:focus-visible { outline: 3px solid #245e58; outline-offset: 3px; }
button.stop-card:disabled { cursor: wait; }
button.stop-card:active:not(:disabled) { transform: translateY(2px); }
.stop-picture {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1.78;
  overflow: hidden;
  border-radius: .86rem .86rem .58rem .58rem;
  background: var(--scene-color);
}
.stop-scene {
  position: absolute;
  inset: 50% 0 auto;
  aspect-ratio: 1;
  transform: translateY(-50%);
  background: url('./assets/map-stage-scenes.webp') var(--scene-position) / 300% 300% no-repeat;
}
.stop-card-locked .stop-scene { filter: saturate(.62); }
.stop-number, .stop-badge {
  position: absolute;
  top: .4rem;
  display: grid;
  min-width: 1.65rem;
  height: 1.65rem;
  place-items: center;
  padding-inline: .22rem;
  border-radius: .55rem;
  background: #fff;
  color: #344556;
  font-size: .9rem;
  font-weight: 800;
}
.stop-number { inset-inline-start: .4rem; }
.stop-badge { inset-inline-end: .4rem; }
.stop-content {
  display: grid;
  gap: .3rem;
  width: 100%;
  padding: .5rem .55rem .65rem;
}
.stop-title { font-size: 1.11rem; font-weight: 800; line-height: 1.35; }
.stop-action { color: #196c57; font-size: .9rem; font-weight: 800; line-height: 1.45; }
.stop-action span { display: inline-block; margin-inline-start: .15rem; }
.stop-note { color: #4f5c69; font-size: .82rem; line-height: 1.45; }
.stop-card-locked { background: #fffdfb; }
.stop-card-completed .stop-action { color: #714813; }
@media (hover: hover) {
  button.stop-card:hover:not(:disabled) { transform: translateY(-3px); box-shadow: 0 6px 0 var(--scene-color), 0 12px 20px #56427229; }
}
@media (max-width: 460px) {
  .stop-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .7rem; }
  .stop-title { font-size: 1rem; }
}
@media (prefers-reduced-motion: reduce) {
  button.stop-card { transition: none; }
  button.stop-card:hover:not(:disabled), button.stop-card:active:not(:disabled) { transform: none; }
}
</style>
