import { sanitizeReturnUrl } from "@swastholink/auth"
import { siteConfig } from "@/config/site"

const ALLOWED_ORIGINS = [
  siteConfig.webUrl,
  siteConfig.accountUrl,
  siteConfig.portalUrl,
  siteConfig.providerUrl,
  siteConfig.adminUrl,
]

export function safeLocalRedirect(
  value: string | null | undefined,
  fallback = "/"
): string {
  return sanitizeReturnUrl(value, fallback, ALLOWED_ORIGINS)
}
