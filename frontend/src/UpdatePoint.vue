<script setup>
// Only mount on menus where a refresh cannot discard a game or an edit.
import { onMounted, onUnmounted, ref, watch } from 'vue'
import { applyRelease, pending, takeNotice } from './release'

const visible = ref(false)
let timer
onMounted(() => {
  if (takeNotice()) {
    visible.value = true
    timer = setTimeout(() => { visible.value = false }, 2800)
  }
  document.addEventListener('close', applyRelease, true)
  document.addEventListener('visibilitychange', applyRelease)
  window.addEventListener('online', applyRelease)
  applyRelease()
})
watch(pending, applyRelease, { flush: 'post' })
onUnmounted(() => {
  clearTimeout(timer)
  document.removeEventListener('close', applyRelease, true)
  document.removeEventListener('visibilitychange', applyRelease)
  window.removeEventListener('online', applyRelease)
})
</script>
<template>
  <Teleport to="body">
    <Transition name="notice">
      <div v-if="visible" class="updated" role="status">✓ افق به‌روز شد</div>
    </Transition>
  </Teleport>
</template>
<style scoped>
.updated{position:fixed;inset-block-start:calc(env(safe-area-inset-top,0px) + 10px);left:50%;transform:translateX(-50%);z-index:5000;pointer-events:none;background:#175e52;color:white;font-weight:bold;padding:6px 18px;border-radius:20px;box-shadow:0 3px 12px #163c3433;white-space:nowrap}
.notice-leave-active{transition:opacity .25s}
.notice-leave-to{opacity:0}
</style>
