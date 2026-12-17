<script setup>
import BackButton from './BackButton.vue'
import UpdatePoint from './UpdatePoint.vue'
import { games } from './availability'
import multiplicationPicture from './assets/game-multiplication.svg'
import divisionPicture from './assets/game-division.svg'
import fractionPicture from './assets/game-fractions.svg'
const props = defineProps({ token: String })
const path = '/play/' + encodeURIComponent(props.token)
</script>
<template>
  <main class="layout player child-layout" dir="rtl">
    <UpdatePoint />
    <section class="panel stack">
      <header class="split"><h1>بازی ریاضی</h1><BackButton :to="path" label="بازگشت به بازی‌ها" /></header>
      <div class="math-cards">
        <router-link v-if="games.multiplication" :to="path + '/math/multiplication'" class="math-card multiplication">
          <img :src="multiplicationPicture" alt="" />
          <strong>جدول ضرب</strong><span>مرحله به مرحله با عددها دوست شو!</span>
        </router-link>
        <router-link v-if="games.division" :to="path + '/math/division'" class="math-card division">
          <img :src="divisionPicture" alt="" />
          <strong>بازی تقسیم‌ها</strong><span>تقسیم مساوی و پیدا کردن باقی‌مانده</span>
        </router-link>
        <router-link v-if="games.columns" :to="path + '/math/columns'" class="math-card columns">
          <div class="example" dir="ltr" aria-hidden="true"><b>۸۴</b><b>۴</b><b>−۸</b><b>۲۱</b></div>
          <strong>تقسیم ستونی</strong><span>رقم به رقم با چیکو</span>
        </router-link>
        <router-link v-if="games.factory" :to="path + '/math/factory'" class="math-card factory">
          <div class="scene" aria-hidden="true">🏭</div><strong>کارخانه ضرب</strong><span>ضرب فرایندی، رقم به رقم</span>
        </router-link>
        <router-link v-if="games.estimate" :to="path + '/math/estimate'" class="math-card estimate">
          <div class="scene" aria-hidden="true">🎯</div><strong>شهر تقریب</strong><span>نزدیک‌ترین عدد را پیدا کن!</span>
        </router-link>
        <router-link v-if="games.fractions" :to="path + '/math/fractions'" class="math-card fractions">
          <img :src="fractionPicture" alt="" />
          <strong>بازی کسرها</strong><span>با پیتزا، شکلات و رنگ‌آمیزی یاد بگیر!</span>
        </router-link>
        <router-link v-if="games.area" :to="path + '/math/area'" class="math-card area"><div class="tile-icon" aria-hidden="true">▦</div><strong>کاشی‌کار مدرسه</strong><span>ضرب مساحتی با کاشی‌های رنگی</span></router-link>
      </div>
    </section>
  </main>
</template>
<style scoped>
h1 { margin:0; font-size:clamp(1.2rem,4vw,1.6rem); }
.math-cards { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.8rem; }
.math-card { display:flex; flex-direction:column; align-items:center; gap:.35rem; padding:.7rem; border-radius:1.2rem; text-decoration:none; text-align:center; box-shadow:0 4px 0 #d9c5e5; color:#49345d; }
.multiplication { background:#f6e5ff; }
.columns { background:#ffeddc; color:#833d17; justify-content:center; }
.example { display:grid; grid-template-columns:1fr 1fr; width:95px; background:#fffaf4; border-radius:14px; padding:8px; margin:5px auto; font-size:23px; line-height:1.35; transform:rotate(-4deg); box-shadow:0 4px #edba92; }
.example b:nth-child(2) { border-left:3px solid; border-bottom:3px solid; }
.example b:last-child { color:#14745a; }
.division { background:#e4f7ed; color:#24574e; }
.area { background:#e4efff; color:#24578a; container-type:inline-size; }
.tile-icon { width:100%; aspect-ratio:8/5; display:grid; place-items:center; font-size:60cqw; line-height:1; font-family:Arial,sans-serif; }
.factory { background:#eee5ff; container-type:inline-size; }
.estimate { background:#d8f6f3; color:#145957; container-type:inline-size; }
.scene { display:grid; place-items:center; width:100%; aspect-ratio:8/5; font-size:43cqw; }
.fractions { background:#fff3d8; color:#70452d; }
.math-card img { width:100%; aspect-ratio:8/5; object-fit:contain; border-radius:.8rem; }
.math-card strong { font-size:1.3rem; }
.math-card span { font-size:.95rem; }
.math-card:focus-visible { outline:3px solid #6c459d; outline-offset:3px; }
@media(max-width:360px) { .math-cards { grid-template-columns:1fr; } }
</style>
