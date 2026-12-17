import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import { randomUUID } from 'node:crypto'
import { readFileSync } from 'node:fs'

const version = Date.now() + '-' + randomUUID().slice(0, 8)
const release = {
  name: 'ofogh-release',
  apply: 'build',
  enforce: 'post',
  generateBundle(_, bundle) {
    const assets = Object.keys(bundle).filter(file => /^assets\/.+\.(js|css)$/.test(file))
    const worker = readFileSync(new URL('./sw.js', import.meta.url), 'utf8')
    this.emitFile({ type: 'asset', fileName: 'version.json', source: JSON.stringify({ version }) })
    this.emitFile({
      type: 'asset', fileName: 'sw.js',
      source: worker.replace('__VERSION__', version).replace('__FILES__', JSON.stringify(assets)),
    })
  },
}

export default defineConfig({
  plugins: [vue(), release],
  define: { __OFOGH_VERSION__: JSON.stringify(version) },
  server: { proxy: { '/api': 'http://127.0.0.1:8000' } },
})
