// Columns are indexed from the units place, including a possible final carry.
export function sumColumns(addends) {
  const columns = []
  let carry = 0
  for (let place = 1; place === 1 || carry || addends.some(n => n >= place); place *= 10) {
    const digits = addends.map(n => n < place && place > 1 ? null : Math.floor(n / place) % 10)
    const total = digits.reduce((sum, digit) => sum + (digit ?? 0), carry)
    columns.push({ digits, carry, result: total % 10 })
    carry = Math.floor(total / 10)
  }
  return columns
}
