import { shallowRef } from 'vue'
import { api } from './api'

export const games = shallowRef({})
export const mathGames = ['multiplication', 'division', 'fractions', 'area', 'columns', 'factory', 'estimate']
export const scienceGames = ['energy', 'electricity', 'prediction']

export async function checkRoute(to) {
  if (!to.params.token) return
  const root = '/play/' + encodeURIComponent(to.params.token)
  const game = to.path.split('/').filter(Boolean).at(-1)
  try {
    games.value = await api(root + '/games')
  } catch {
    games.value = {}
    if (to.path !== root) return root
    return
  }
  if (to.path === root) return
  if (game === 'math' && mathGames.some(k => games.value[k])) return
  if (game === 'science' && scienceGames.some(k => games.value[k])) return
  if (games.value[game] !== true) return root
}
