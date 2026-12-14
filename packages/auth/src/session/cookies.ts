export const SESSION_COOKIE_NAME = "swastholink-session"
export const CSRF_COOKIE_NAME = "XSRF-TOKEN"

function hasInvalidCookieChar(value: string): boolean {
  for (let i = 0; i < value.length; i++) {
    const code = value.charCodeAt(i)
    if (code <= 0x20 || code === 0x7f || value[i] === ";") {
      return true
    }
  }
  return false
}

export function sanitizeCookieValue(raw: unknown): string | null {
  if (typeof raw !== "string") {
    return null
  }
  const trimmed = raw.trim()
  if (trimmed.length === 0 || hasInvalidCookieChar(trimmed)) {
    return null
  }
  return trimmed
}
