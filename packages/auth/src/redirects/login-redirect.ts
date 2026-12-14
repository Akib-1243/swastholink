import { resolveApplicationOrigin } from "./application-url"
import { sanitizeReturnUrl } from "./return-url"

export interface BuildLoginRedirectOptions {
  readonly accountOrigin: string
  readonly returnTo?: string | null
  readonly allowedReturnOrigins?: readonly string[]
  readonly loginPath?: string
  readonly requireHttps?: boolean
}

export function buildLoginRedirectUrl(
  options: BuildLoginRedirectOptions
): string {
  const account = new URL(options.accountOrigin)
  if (!["/", "/account", "/account/"].includes(account.pathname)) {
    throw new Error("Invalid account mount")
  }
  const mount = account.pathname === "/" ? "" : "/account"
  account.pathname = "/"
  const origin = resolveApplicationOrigin(
    account.href,
    options.requireHttps ?? false
  )
  const loginPath = sanitizeReturnUrl(options.loginPath ?? "/login", "/login")
  const url = new URL(mount + loginPath, origin)

  if (options.returnTo) {
    const safeReturnTo = sanitizeReturnUrl(options.returnTo, "/", [
      origin,
      ...(options.allowedReturnOrigins ?? []),
    ])
    if (safeReturnTo !== "/") {
      url.searchParams.set("returnTo", safeReturnTo)
    }
  }

  return url.toString()
}
