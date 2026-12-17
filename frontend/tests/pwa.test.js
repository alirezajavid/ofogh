import test from 'node:test'
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { runInNewContext } from 'node:vm'

const source = readFileSync(new URL('../sw.js', import.meta.url), 'utf8')
function worker() {
  const handlers = {}
  const removed = []
  const cached = []
  const keys = ['other-app', 'ofogh-assets-1', 'ofogh-assets-2', 'ofogh-assets-3']
  const context = {
    self: {
      location: new URL('https://example.test/'),
      addEventListener(name, fn) { handlers[name] = fn },
      skipWaiting() {}, clients: { claim() {} },
    },
    URL,
    Request: class { constructor(path) { this.path = path } },
    caches: {
      keys: async () => keys,
      delete: async k => removed.push(k),
      open: async () => ({ addAll: async files => cached.push(...files.map(f => f.path)) }),
      match: async () => 'cached',
    },
  }
  runInNewContext(source.replace('__VERSION__','3').replace('__FILES__','["assets/index-abc.js"]'), context)
  return { handlers, cached, removed }
}

test('updates keep the previous release and do not clear unrelated caches', async () => {
  const { handlers, cached, removed } = worker()
  let job
  for (const step of ['install', 'activate']) {
    handlers[step]({ waitUntil(task) { job = task } })
    await job
  }
  assert.deepEqual(cached, ['/assets/index-abc.js'])
  assert.deepEqual(removed, ['ofogh-assets-1'])
})

test('service worker skips private data, mutations and external sites', async () => {
  const { handlers } = worker()
  function request(path, method = 'GET') {
    let result
    handlers.fetch({
      request: { url: new URL(path, 'https://example.test').href, method },
      respondWith(promise) { result = promise },
    })
    return result
  }
  for (const path of ['/api/session', '/api/play/student/games', '/api/play/student/manifest.webmanifest',
    '/version.json', 'https://elsewhere.test/assets/index-abc.js']) {
    assert.equal(request(path), undefined)
  }
  assert.equal(request('/api/play/student/answer', 'POST'), undefined)
  assert.equal(await request('/assets/index-abc.js'), 'cached')
})
