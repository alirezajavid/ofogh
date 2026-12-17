import { ref, shallowRef } from 'vue'

export const installEvent = shallowRef(null)
export const installed = ref(false)
const standalone = matchMedia('(display-mode: standalone)')
const student = location.pathname.match(/^\/play\/([a-f0-9]{48})(?:\/|$)/)?.[1]
const key = 'ofogh:installed:' + student?.slice(-16)

export function remember() {
  installed.value = true
  installEvent.value = null
  try { localStorage.setItem(key, '1') } catch {}
}

if (student) {
  const link = document.createElement('link')
  link.rel = 'manifest'
  link.href = '/api/play/' + student + '/manifest.webmanifest'
  document.head.append(link)
  const inApp = () => standalone.matches || navigator.standalone === true
  try { installed.value = localStorage.getItem(key) === '1' } catch {}
  if (inApp()) remember()
  standalone.addEventListener?.('change', () => { if (inApp()) remember() })
  window.addEventListener('appinstalled', remember)
  window.addEventListener('beforeinstallprompt', event => {
    event.preventDefault()
    if (inApp()) return
    // A new native invitation also covers reinstallation after removal.
    installed.value = false
    installEvent.value = event
  })
  if (import.meta.env.PROD && 'serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js', { scope: '/play/', updateViaCache: 'none' }).catch(() => {})
  }
}
