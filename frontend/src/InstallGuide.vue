<script setup>
import { onMounted, ref, watch } from 'vue'
import { installEvent, installed, remember } from './install'

const props = defineProps({ token: String })
const later = 'ofogh:install-later:' + props.token.slice(-16)
const ios = /iPad|iPhone|iPod/.test(navigator.userAgent) ||
  (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
const android = /Android/i.test(navigator.userAgent)
const dialog = ref(null)
const prompting = ref(false)
const manual = ref(false)
let snoozed = false
try { snoozed = Number(localStorage.getItem(later)) > Date.now() } catch {}

function open() {
  if (!installed.value && !dialog.value.open) dialog.value.showModal()
}
function dismiss() {
  snoozed = true
  try { localStorage.setItem(later, String(Date.now() + 7 * 86400000)) } catch {}
  dialog.value?.close()
}
async function install() {
  const invitation = installEvent.value
  if (!invitation || prompting.value) return
  prompting.value = true
  try {
    await invitation.prompt()
    await invitation.userChoice
    dismiss()
  } catch {
    manual.value = true
  } finally {
    installEvent.value = null
    prompting.value = false
  }
}
onMounted(() => { if (!snoozed) open() })
watch(installed, value => {
  if (value) dialog.value?.close()
  else if (!snoozed) open()
})
</script>
<template>
  <button v-if="!installed" class="guide-link" @click="open">راهنمای نصب افق</button>
  <dialog ref="dialog" aria-labelledby="install-title" @cancel.prevent="dismiss">
    <img src="/ofogh-192.png" alt="" width="76" height="76">
    <h2 id="install-title">افق رو روی دستگاهت بذار!</h2>
    <p>دفعه بعد روی این آیکون بزن تا مستقیم وارد بازی‌هات بشی.</p>
    <template v-if="ios">
      <ol>
        <li>در Safari روی «اشتراک‌گذاری» <bdi>Share</bdi> بزن. شاید اول لازم باشه منوی سه‌نقطه رو باز کنی.</li>
        <li>«افزودن به صفحه اصلی» <bdi>Add to Home Screen</bdi> رو انتخاب کن.</li>
        <li>اگر <bdi>Open as Web App</bdi> رو دیدی روشنش کن و «افزودن» <bdi>Add</bdi> رو بزن.</li>
      </ol>
    </template>
    <button v-else-if="installEvent && !manual" class="install" :disabled="prompting" @click="install">نصب افق</button>
    <ol v-else-if="android">
      <li>لینک بازی رو در Chrome باز کن و روی سه‌نقطه ⋮ بزن.</li>
      <li>«افزودن به صفحه اصلی» یا «نصب برنامه» رو انتخاب کن و تأیید کن.</li>
    </ol>
    <p v-else>در Chrome یا Edge از کنار نوار آدرس یا منوی مرورگر «نصب برنامه» رو انتخاب کن. در Safari روی مک از منوی File گزینه Add to Dock رو بزن.</p>
    <small>فقط روی دستگاه خودت نصب کن. برای بازی اینترنت لازمه.</small>
    <button v-if="!installEvent" class="already" @click="remember">قبلاً نصب کردم</button>
    <button class="later" @click="dismiss">فعلاً بازی می‌کنم</button>
  </dialog>
</template>
<style scoped>
dialog{margin:auto;box-sizing:border-box;max-width:min(92vw,410px);max-height:90dvh;padding:20px;border:0;border-radius:26px;background:#fffdf6;color:#423059;text-align:center;line-height:1.55;font-weight:600;box-shadow:0 12px 45px #251d5144}
dialog::backdrop{background:#292044a8}
dialog[open]{display:grid;justify-items:center;gap:12px}
img{border-radius:22px}
h2{font-size:1.35rem;font-weight:900;line-height:1.4;letter-spacing:normal}
ol{margin:0;padding:12px 32px 12px 12px;text-align:right;background:#f2ecff;border-radius:16px}
li+li{margin-top:8px}
li::marker{color:#7146ad;font-weight:bold}
bdi{font:600 .82em sans-serif;color:#553b8a}
button{border:0;border-radius:14px;cursor:pointer;min-height:44px;background:transparent;color:#594283;font-weight:bold}
.install,.later{width:100%;padding:7px}
.install{background:#7044b1;color:white;box-shadow:0 4px #4e3080}
.later{background:#eee9fa}
.already{font-size:.92em;min-height:32px}
.guide-link{text-decoration:underline}
small{color:#655875}
</style>
