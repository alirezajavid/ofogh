import { ref } from 'vue'

export const version = __OFOGH_VERSION__
export const pending = ref('')
const receipt = 'ofogh:updating'
const shown = 'ofogh:update-shown'
let checking = false
let navigating = false
let previousAttempt = ''

try {
  previousAttempt = sessionStorage.getItem(receipt) || ''
  sessionStorage.removeItem(receipt)
} catch {}

export function takeNotice() {
  if (previousAttempt !== version) return false
  previousAttempt = ''
  try {
    if (localStorage.getItem(shown) === version) return false
    localStorage.setItem(shown, version)
  } catch {}
  return true
}

export function applyRelease() {
  if (!pending.value || navigating || document.hidden || !navigator.onLine ||
      document.querySelector('dialog[open]')) return
  navigating = true
  try { sessionStorage.setItem(receipt, pending.value) } catch {}
  const url = new URL(location.href)
  url.searchParams.set('_build', pending.value)
  location.replace(url.href)
}

export async function checkRelease() {
  if (checking || navigating || document.hidden || !navigator.onLine) return
  checking = true
  const controller = new AbortController()
  const timer = setTimeout(() => controller.abort(), 10000)
  try {
    const response = await fetch('/version.json', {
      cache: 'no-store', credentials: 'omit', signal: controller.signal,
    })
    if (!response.ok) return
    const { version: next } = await response.json()
    if (!/^\d{13}-[a-f0-9]{8}$/.test(next)) return
    // Do not reload on rollback or loop if a proxy returned stale HTML.
    if (next.slice(0, 13) <= version.slice(0, 13) || next === previousAttempt) {
      pending.value = ''
      return
    }
    if (pending.value !== next && 'serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistration('/play/').then(reg => reg?.update()).catch(() => {})
    }
    pending.value = next
  } catch {
    // Network failures are retried on focus, reconnect and the next interval.
  } finally {
    clearTimeout(timer)
    checking = false
  }
}

if (import.meta.env.PROD) {
  const url = new URL(location.href)
  if (url.searchParams.has('_build')) {
    url.searchParams.delete('_build')
    history.replaceState(history.state, '', url.href)
  }
  setInterval(checkRelease, 60000)
  document.addEventListener('visibilitychange', checkRelease)
  window.addEventListener('online', checkRelease)
  window.addEventListener('pageshow', checkRelease)
  window.addEventListener('vite:preloadError', () => { void checkRelease() })
}
