const FORBIDDEN_HEADER_PREFIXES = [
  "x-forwarded-",
  "x-original-",
  "x-authenticated-",
  "x-auth-",
  "x-internal-",
  "x-user-",
  "x-account-",
  "x-tenant-",
  "x-organization-",
] as const

const FORBIDDEN_HEADERS = new Set([
  "host",
  "x-real-ip",
  "x-client-ip",
  "forwarded",
])

const IDEMPOTENCY_KEY_PATTERN = /^[A-Za-z0-9][A-Za-z0-9._:-]{7,127}$/

function hasHeaderControlChar(value: string): boolean {
  for (let i = 0; i < value.length; i++) {
    const code = value.charCodeAt(i)
    if (code === 0x00 || code === 0x0a || code === 0x0d) {
      return true
    }
  }
  return false
}

function assertSafeHeaderEntry(name: string, value: string): void {
  const lower = name.trim().toLowerCase()
  if (
    lower.length === 0 ||
    hasHeaderControlChar(name) ||
    hasHeaderControlChar(value)
  ) {
    throw new Error("Invalid HTTP header")
  }
  if (
    FORBIDDEN_HEADERS.has(lower) ||
    FORBIDDEN_HEADER_PREFIXES.some((prefix) => lower.startsWith(prefix))
  ) {
    throw new Error(`Disallowed HTTP header: ${name}`)
  }
}

export interface BuildHeadersOptions {
  readonly defaultHeaders?: Readonly<Record<string, string>>
  readonly headers?: Readonly<Record<string, string>>
  readonly hasJsonBody?: boolean
  readonly requestId?: string
  readonly idempotencyKey?: string
}

export function buildRequestHeaders(options: BuildHeadersOptions): Headers {
  const headers = new Headers()
  headers.set("Accept", "application/json")

  if (options.hasJsonBody) {
    headers.set("Content-Type", "application/json")
  }

  if (options.defaultHeaders) {
    for (const [key, value] of Object.entries(options.defaultHeaders)) {
      assertSafeHeaderEntry(key, value)
      headers.set(key, value)
    }
  }

  if (options.headers) {
    for (const [key, value] of Object.entries(options.headers)) {
      assertSafeHeaderEntry(key, value)
      headers.set(key, value)
    }
  }

  if (options.requestId) {
    assertSafeHeaderEntry("X-Request-ID", options.requestId)
    headers.set("X-Request-ID", options.requestId)
  }

  if (options.idempotencyKey !== undefined) {
    if (!IDEMPOTENCY_KEY_PATTERN.test(options.idempotencyKey)) {
      throw new Error("Invalid Idempotency-Key format")
    }
    headers.set("Idempotency-Key", options.idempotencyKey)
  }

  return headers
}
