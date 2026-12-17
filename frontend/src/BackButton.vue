<script setup>
defineProps({
  to: String,
  label: { type: String, default: 'بازگشت' },
  disabled: Boolean,
})
</script>
<template>
  <component :is="to && !disabled ? 'router-link' : 'button'"
    v-bind="to && !disabled ? { to } : { type: 'button', disabled }"
    class="ofogh-back" :aria-label="label">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false">
      <path d="M4 12h16m-7-7 7 7-7 7" fill="none" stroke="currentColor"
        stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </component>
</template>
<style scoped>
:is(a,button).ofogh-back {
  display:inline-grid; place-items:center; box-sizing:border-box; flex:0 0 46px;
  width:46px; height:46px; min-height:46px; padding:0; border-radius:50%;
  border:2px solid #d6c6f5; color:#573692; background:#fff;
  box-shadow:0 3px #d6c6f5; cursor:pointer; touch-action:manipulation;
}
.ofogh-back:active { transform:translateY(2px); box-shadow:none }
.ofogh-back:focus-visible { outline:3px solid #126b87; outline-offset:3px }
.ofogh-back:disabled { opacity:.55; cursor:wait }
</style>
