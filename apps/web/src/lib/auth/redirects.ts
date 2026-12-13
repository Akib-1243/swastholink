import { sanitizeReturnUrl } from "@swastholink/auth"

export function safeLocalRedirect(
  value: string | null | undefined,
  fallback = "/"
): string {
  return sanitizeReturnUrl(value, fallback)
}
