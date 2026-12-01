<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const props = defineProps({
  origin: Array, target: Array, selection: Array,
  revealTargetNearby: Boolean,
  zoom: { type: Number, default: 13 },
})
const emit = defineEmits(['pick', 'ready', 'unavailable', 'viewport-change'])
const canvas = ref(null)
const bounds = [[35.4, 50.9], [36, 51.9]]
const tehran = [35.71, 51.38]
let map
const markers = {}

function pin(color, symbol) {
  return L.divIcon({
    className: 'map-pin',
    iconSize: [36, 44],
    iconAnchor: [18, 42],
    html: `<svg width="36" height="44" viewBox="0 0 36 44" aria-hidden="true">
      <path d="M18 42C16 39 2 27 2 18a16 16 0 1 1 32 0c0 9-14 21-16 24Z"
            fill="${color}" stroke="#fff" stroke-width="2.5" stroke-linejoin="round"/>
      <path d="${symbol}" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`,
  })
}

const originIcon = pin('#17689a', 'M11 18l7-7 7 7 M13 16v9h10v-9')
const targetIcon = pin('#b03842', 'M12 25V11m0 1c4-3 8 3 12 0v9c-4 3-8-3-12 0')

function drawPin(name, position, icon) {
  markers[name]?.remove()
  if (!position || !map) return
  markers[name] = L.marker(position, { icon, interactive: false, keyboard: false }).addTo(map)
}

function showTarget() {
  if (!map || !props.target) return false
  if (!props.revealTargetNearby) return true
  return map.getZoom() >= 16 && map.distance(map.getCenter(), props.target) <= 350
}

function drawTarget() {
  drawPin('target', showTarget() ? props.target : null, targetIcon)
}

function drawMarkers() {
  drawPin('origin', props.origin, originIcon)
  drawTarget()
  markers.selection?.remove()
  if (props.selection && map) {
    markers.selection = L.circleMarker(props.selection, {
      radius: 11, color: '#23744d', weight: 3, fill: false, interactive: false,
    }).addTo(map)
  }
}

function resetView() {
  map?.setView(props.origin || tehran, props.zoom)
}

onMounted(() => {
  map = L.map(canvas.value, { maxBounds: bounds, maxBoundsViscosity: 0.8, minZoom: 11, maxZoom: 19 })
  resetView()
  const tiles = L.tileLayer(import.meta.env.VITE_MAP_TILE_URL || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright" rel="noreferrer">مشارکت‌کنندگان OpenStreetMap</a>',
    referrerPolicy: 'origin',
  })
  let loaded = false
  tiles.once('tileload', () => { loaded = true })
  tiles.once('load', () => emit(loaded ? 'ready' : 'unavailable'))
  tiles.addTo(map)
  map.on('click', event => emit('pick', [event.latlng.lat, event.latlng.lng]))
  if (props.revealTargetNearby) {
    map.on('moveend zoomend', drawTarget)
    map.on('moveend', () => emit('viewport-change'))
  }
  drawMarkers()
})
watch(() => [props.origin, props.target, props.selection], drawMarkers)
onUnmounted(() => map?.remove())
function destinationCandidate(radius) {
  if (!showTarget()) return null
  const center = map.getCenter()
  return map.distance(center, props.target) <= radius ? center : null
}

defineExpose({ getCenter: () => map.getCenter(), destinationCandidate })
</script>

<template>
  <div ref="canvas" class="tehran-map" role="region" aria-label="نقشه تهران"></div>
</template>

<style scoped>
.tehran-map { height: min(58vh, 29rem); min-height: 16rem; width: 100%; border: 1px solid #aebfc8; border-radius: .75rem; background: #e7eef0; direction: ltr; z-index: 0 }
</style>
