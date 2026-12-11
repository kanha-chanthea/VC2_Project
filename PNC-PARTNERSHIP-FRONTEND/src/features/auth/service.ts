const API_BASE = import.meta.env.VITE_API_BASE_URL || ''

export interface LoginPayload {
  email: string
  password: string
}

export interface AuthResponse {
  token: string
  user: {
    id: string
    email: string
    name: string
    role: string
  }
}

export interface ApiError {
  message: string
  status?: number
}

function getApiUrl(path: string): string {
  if (!API_BASE) return path
  return `${API_BASE.replace(/\/$/, '')}${path}`
}

export async function login(payload: LoginPayload): Promise<AuthResponse> {
    const res = await fetch(getApiUrl('/api/login'), {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  })

  if (!res.ok) {
    let message = `Login failed (${res.status})`
    try {
      const body = await res.json()
      if (body.message) message = body.message
    } catch {
      // ignore parse failure
    }
    throw { message, status: res.status } satisfies ApiError
  }

  return res.json()
}

export async function forgotPassword(email: string): Promise<{ message: string }> {
    const res = await fetch(getApiUrl('/api/forgot-password'), {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email }),
  })

  if (!res.ok) {
    let message = `Request failed (${res.status})`
    try {
      const body = await res.json()
      if (body.message) message = body.message
    } catch {
      // ignore
    }
    throw { message, status: res.status } satisfies ApiError
  }

  return res.json()
}
