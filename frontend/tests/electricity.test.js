import test from 'node:test'
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { stages, materials, lampStates } from '../src/electricity.js'

test('all six stages have two questions matching the server answer key', () => {
  const php = readFileSync(new URL('../../backend/app/Http/Controllers/QuizController.php', import.meta.url), 'utf8')
  const keys = php.match(/'electricity' => \[([^\]]+)\]/)[1].match(/\d/g).map(Number)
  assert.equal(stages.length, 6)
  assert.ok(stages.every(stage => stage.questions.length === 2))
  assert.deepEqual(stages.flatMap(stage => stage.questions.map(q => q[2])), keys)
})

test('open paths, series and independent parallel branches', () => {
  for (const wireA of [false,true]) for (const wireB of [false,true]) for (const removed of [false,true]) {
    assert.deepEqual(lampStates(0,{wireA,wireB}),[wireA&&wireB,false])
    assert.deepEqual(lampStates(2,{wireA,wireB,removed}),[wireA&&wireB&&!removed,wireA&&wireB&&!removed])
    assert.deepEqual(lampStates(3,{wireA,wireB,removed}),[wireA&&!removed,wireB])
  }
})

test('switches, opposing batteries and electric conductors', () => {
  for (const switchOn of [false,true]) assert.deepEqual(lampStates(1,{switchOn}),[switchOn,false])
  for (let battery=0;battery<=2;battery++) assert.deepEqual(lampStates(4,{battery}),[battery!==2,false])
  assert.deepEqual(lampStates(5), [false,false])
  for (const material of materials) assert.deepEqual(lampStates(5,{material}),[material.conducts,false])
})
