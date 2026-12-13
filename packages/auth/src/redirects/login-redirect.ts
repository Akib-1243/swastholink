import { resolveApplicationOrigin } from "./application-url"
import { sanitizeReturnUrl } from "./return-url"

export interface BuildLoginRedirectOptions {
  readonly accountOrigin: string
  readonly returnTo?: string | null
  readonly loginPath?: string
  readonly requireHttps?: boolean
}

export function buildLoginRedirectUrl(
  options: BuildLoginRedirectOptions
): string {
  const origin = resolveApplicationOrigin(
    options.accountOrigin,
    options.requireHttps ?? false
  )
  const loginPath = sanitizeReturnUrl(options.loginPath ?? "/login", "/login")
  const url = new URL(loginPath, origin)

  if (options.returnTo) {
    const safeReturnTo = sanitizeReturnUrl(options.returnTo, "/")
    if (safeReturnTo !== "/") {
      url.searchParams.set("returnTo", safeReturnTo)
    }
  }

  return url.toString()
}
