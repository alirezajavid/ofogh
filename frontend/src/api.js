let csrf = ''

export async function api(path, body, method = body ? 'POST' : 'GET') {
  const response = await fetch('/api' + path, {
    method,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
    body: body ? JSON.stringify(body) : undefined,
  })
  const data = await response.json()
  if (!response.ok) {
    const firstError = Object.values(data.errors || {}).flat()[0]
    throw new Error(firstError || 'ارتباط با برنامه برقرار نشد. دوباره تلاش کن.')
  }
  if (data.csrf) csrf = data.csrf
  return data
}

export const fa = (number) => Number(number).toLocaleString('fa-IR')
