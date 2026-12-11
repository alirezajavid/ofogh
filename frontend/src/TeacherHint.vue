<script setup>
import teacherImage from './assets/teacher-toosi.png'
defineProps({ message: { type: String, required: true } })
defineEmits(['close'])
</script>

<template>
  <Teleport to="body">
    <aside class="teacher-hint" dir="rtl" aria-label="راهنمایی خانم طوسی">
      <div class="teacher-bubble">
        <strong>خانم طوسی</strong>
        <p role="status">{{ message }}</p>
        <button type="button" class="teacher-close" @click="$emit('close')">فهمیدم، ممنون!</button>
      </div>
      <img :src="teacherImage" alt="شخصیت کارتونی خانم طوسی" />
    </aside>
  </Teleport>
</template>

<style scoped>
.teacher-hint { position:fixed; bottom: max(12px, env(safe-area-inset-bottom)); left:12px; z-index:2000; display:flex; flex-direction:column; align-items:flex-start; width:min(340px, calc(100vw - 24px)); max-height:85dvh; animation:teacher-enter .55s cubic-bezier(.2,.8,.2,1) both; }
.teacher-bubble { position:relative; width:100%; box-sizing:border-box; background:#fff; border:2px solid #e72b8c; color:#28334b; border-radius:20px; padding:14px; box-shadow:0 6px 24px #17254438; font:inherit; }
.teacher-bubble::after { content:''; position:absolute; bottom:-10px; left:45px; width:16px; height:16px; background:white; border-right:2px solid #e72b8c; border-bottom:2px solid #e72b8c; transform:rotate(45deg); }
.teacher-bubble strong { color:#9b2167; }
.teacher-bubble p { margin:8px 0 12px; max-height:35dvh; overflow:auto; line-height:1.75; font-size:1.08rem; }
.teacher-close { font:inherit; font-weight:bold; background:#26365f; color:white; border:0; border-radius:12px; min-height:44px; padding:8px 16px; cursor:pointer; }
.teacher-hint img { width:min(210px, 54vw); height:min(210px, 28dvh); object-fit:contain; object-position:left bottom; align-self:flex-end; margin-top:10px; pointer-events:none; }
@keyframes teacher-enter { from { transform:translateX(calc(-100% - 24px)); opacity:0; } to { transform:translateX(0); opacity:1; } }
@media(prefers-reduced-motion:reduce) { .teacher-hint {animation:none} }
</style>
