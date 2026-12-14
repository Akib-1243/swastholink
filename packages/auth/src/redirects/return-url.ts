function hasAsciiControlOrSpace(value: string): boolean {
  for (let i = 0; i < value.length; i++) {
    const code = value.charCodeAt(i)
    if (code <= 0x20 || code === 0x7f) {
      return true
    }
  }
  return false
}

export function sanitizeReturnUrl(
  value: string | null | undefined,
  fallback = "/",
  allowedOrigins: readonly string[] = []
): string {
  if (
    !value ||
    value.startsWith("//") ||
    value.includes("\\") ||
    hasAsciiControlOrSpace(value)
  ) {
    return fallback
  }

  if (value.startsWith("/")) {
    try {
      const parsed = new URL(value, "https://return.swastholink.invalid")
      if (
        parsed.origin !== "https://return.swastholink.invalid" ||
        parsed.pathname.startsWith("//")
      ) {
        return fallback
      }
      return `${parsed.pathname}${parsed.search}${parsed.hash}`
    } catch {
      return fallback
    }
  }

  if (allowedOrigins.length === 0) {
    return fallback
  }

  try {
    const parsed = new URL(value)
    if (
      (parsed.protocol !== "http:" && parsed.protocol !== "https:") ||
      parsed.username ||
      parsed.password
    ) {
      return fallback
    }
    const normalizedAllowed = allowedOrigins
      .map((origin) => {
        try {
          return new URL(origin).origin
        } catch {
          return null
        }
      })
      .filter((origin): origin is string => origin !== null)

    if (!normalizedAllowed.includes(parsed.origin)) {
      return fallback
    }

    return `${parsed.origin}${parsed.pathname}${parsed.search}${parsed.hash}`
  } catch {
    return fallback
  }
}
