<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const props = defineProps({
  origin: Array, target: Array, selection: Array,
  zoom: { type: Number, default: 13 },
})
const emit = defineEmits(['pick', 'ready', 'unavailable'])
const canvas = ref(null)
const bounds = [[35.4, 50.9], [36, 51.9]]
const tehran = [35.71, 51.38]
let map
const markers = {}

function drawMarker(name, position, color, size, label) {
  markers[name]?.remove()
  if (!position || !map) return
  markers[name] = L.circleMarker(position, {
    radius: size, color: '#fff', weight: 2, fillColor: color,
    fillOpacity: 1, interactive: false,
  }).bindTooltip(label, { direction: 'top' }).addTo(map)
}

function drawMarkers() {
  drawMarker('origin', props.origin, '#17689a', 8, 'مبدا')
  drawMarker('target', props.target, '#a02f35', 5, 'مقصد')
  drawMarker('selection', props.selection, '#23744d', 9, 'انتخاب شما')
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
  drawMarkers()
})
watch(() => [props.origin, props.target, props.selection], drawMarkers)
onUnmounted(() => map?.remove())
defineExpose({ resetView })
</script>

<template>
  <div ref="canvas" class="tehran-map" role="region" aria-label="نقشه تهران"></div>
</template>

<style scoped>
.tehran-map { height: min(58vh, 29rem); min-height: 16rem; width: 100%; border: 1px solid #aebfc8; border-radius: .75rem; background: #e7eef0; direction: ltr; z-index: 0 }
</style>
