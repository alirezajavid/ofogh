<script setup>
import { onMounted, onUnmounted } from 'vue'
import trainPicture from './assets/student-welcome-train.webp'

const emit = defineEmits(['finished'])
let timer

function finish() {
  clearTimeout(timer)
  emit('finished')
}

function holdPicture() {
  clearTimeout(timer)
  timer = setTimeout(finish, 2200)
}

onMounted(() => { timer = setTimeout(finish, 4500) })
onUnmounted(() => clearTimeout(timer))
</script>

<template>
  <div class="student-welcome">
    <figure class="welcome-picture">
      <img :src="trainPicture" alt="" width="1200" height="800" fetchpriority="high"
           @load="holdPicture" @error="finish" />
      <figcaption class="welcome-message">
        <span>به کلاس خانم طوسی</span>
        <span>در مدرسه افق خوش آمدید</span>
      </figcaption>
    </figure>
  </div>
</template>

<style scoped>
.student-welcome {
  position: fixed;
  inset: 0;
  z-index: 20;
  display: grid;
  place-items: center;
  padding: .8rem;
  background: linear-gradient(155deg, #cceef2, #fff4d7 55%, #f8e4ed);
}
.welcome-picture {
  position: relative;
  width: min(100%, 53rem, 135vh);
  width: min(100%, 53rem, 135dvh);
  margin: 0;
  overflow: hidden;
  border-radius: clamp(.85rem, 3vw, 1.5rem);
  background: #fae3a9;
  box-shadow: 0 .65rem 2rem #41594438;
}
.welcome-picture img { display: block; width: 100%; height: auto; }
.welcome-message {
  position: absolute;
  inset: 5% 12% auto;
  height: 22%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  color: #861f12;
  text-align: center;
  font-size: clamp(.82rem, min(5vw, 6.5vh), 2.5rem);
  font-weight: 800;
  line-height: 1.15;
}
.student-welcome-leave-active { transition: opacity .4s ease; }
.student-welcome-leave-to { opacity: 0; }
@media (prefers-reduced-motion: reduce) {
  .student-welcome-leave-active { transition: none; }
}
</style>
