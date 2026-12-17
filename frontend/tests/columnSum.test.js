import test from 'node:test'
import assert from 'node:assert/strict'
import { sumColumns } from '../src/columnSum.js'

test('70 + 14 starts at the units and ends at the tens', () => {
  assert.deepEqual(sumColumns([70, 14]), [
    { digits: [0, 4], carry: 0, result: 4 },
    { digits: [7, 1], carry: 0, result: 8 },
  ])
})

test('exactly ten creates a new hundreds column', () => {
  assert.deepEqual(sumColumns([90, 18]).map(c => [c.result, c.carry]), [[8,0],[0,0],[1,1]])
})

test('four parts can carry two into hundreds', () => {
  assert.deepEqual(sumColumns([200, 180, 90, 81]).map(c => [c.result, c.carry]), [[1,0],[5,0],[5,2]])
})

test('a carry can propagate across multiple places', () => {
  assert.deepEqual(sumColumns([99, 1]).map(c => [c.result, c.carry]), [[0,0],[0,1],[1,1]])
})
