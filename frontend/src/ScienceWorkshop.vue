<script setup>
import BackButton from './BackButton.vue'
import UpdatePoint from './UpdatePoint.vue'
import { games } from './availability'
import predictionPicture from './assets/game-prediction.svg'
import energyPicture from './assets/game-energy.svg'
import electricityPicture from './assets/game-electricity.webp'
const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
</script>
<template>
  <main class="layout player child-layout" dir="rtl">
    <UpdatePoint />
    <section class="panel stack">
      <header class="split"><h1>کارگاه کوچک علوم</h1><BackButton :to="path" label="بازگشت به بازی‌ها" /></header>
      <div class="workshop-cards">
        <router-link v-if="games.prediction" :to="path + '/science/prediction'" class="workshop-card prediction">
          <img :src="predictionPicture" alt="" />
          <strong>حدس و پیش‌بینی</strong><span>حدس بزن، پیش‌بینی کن، آزمایش کن!</span>
        </router-link>
        <router-link v-if="games.energy" :to="path + '/science/energy'" class="workshop-card energy">
          <img :src="energyPicture" alt="" />
          <strong>انرژی‌ها</strong><span>شکل‌های انرژی و تبدیل آن‌ها</span>
        </router-link>
        <router-link v-if="games.electricity" :to="path + '/science/electricity'" class="workshop-card electricity">
          <img :src="electricityPicture" alt="" />
          <strong>مهندس کوچک برق</strong><span>شش مرحله آزمایش و کشف مدارها</span>
        </router-link>
      </div>
    </section>
  </main>
</template>
<style scoped>
h1 { margin:0; font-size:clamp(1.2rem,4vw,1.6rem); }
.workshop-cards { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.8rem; }
.workshop-card { display:flex; flex-direction:column; align-items:center; gap:.35rem; padding:.7rem; border-radius:1.2rem; text-decoration:none; text-align:center; box-shadow:0 4px 0 #d9c5e5; color:#49345d; }
.prediction { background:#e5f7ea; color:#24574e; }
.energy { background:#e4f4ff; color:#24576b; }
.electricity { background:#f6e5ff; }
.workshop-card img { width:100%; aspect-ratio:8/5; object-fit:contain; border-radius:.8rem; }
.workshop-card strong { font-size:1.3rem; }
.workshop-card span { font-size:.95rem; }
.workshop-card:focus-visible { outline:3px solid #6c459d; outline-offset:3px; }
@media(max-width:360px) { .workshop-cards { grid-template-columns:1fr; } }
</style>
