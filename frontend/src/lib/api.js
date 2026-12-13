const API_BASE = '/api/v1'

export class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message)
    this.status = status
    this.errors = errors
  }
}

async function request(path, options = {}) {
  let response
  try {
    response = await fetch(`${API_BASE}${path}`, {
      ...options,
      headers: {
        Accept: 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...options.headers,
      },
    })
  } catch {
    throw new ApiError('Network error. Please check your internet connection and try again.', 0)
  }

  const data = await response.json().catch(() => ({}))
  if (!response.ok) {
    throw new ApiError(data.message || 'Something went wrong. Please try again.', response.status, data.errors || {})
  }
  return data
}

/**
 * Website content. In production Laravel embeds it in the page
 * (window.__GETRIDER__) so no extra request is needed on first load.
 */
export async function fetchSiteContent() {
  if (window.__GETRIDER__) return window.__GETRIDER__
  const { data } = await request('/site')
  return data
}

export function submitContactForm(payload) {
  return request('/contact', { method: 'POST', body: JSON.stringify(payload) })
}
