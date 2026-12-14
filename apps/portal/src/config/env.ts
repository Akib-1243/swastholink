/**
 * Environment configuration for the patient portal application.
 *
 * Every value is read once at module load so that both server and client
 * bundles observe the same configuration. Missing variables fall back to the
 * local development origins so the app stays runnable without a `.env` file.
 */

const DEFAULT_ORIGINS = {
  web: "http://localhost:3000",
  account: "http://localhost:3001",
  portal: "http://localhost:3002",
  provider: "http://localhost:3003",
  admin: "http://localhost:3004",
  api: "http://localhost:8000",
} as const

/** Strips any trailing slash so URLs can be concatenated safely. */
function normalizeOrigin(value: string | undefined, fallback: string): string {
  const candidate = value?.trim()
  if (!candidate) return fallback
  return candidate.replace(/\/+$/, "")
}

export const env = {
  /** Origin this application is served from. */
  appUrl: normalizeOrigin(
    process.env.NEXT_PUBLIC_APP_URL,
    DEFAULT_ORIGINS.portal
  ),
  webUrl: normalizeOrigin(process.env.NEXT_PUBLIC_WEB_URL, DEFAULT_ORIGINS.web),
  accountUrl: normalizeOrigin(
    process.env.NEXT_PUBLIC_ACCOUNT_URL,
    DEFAULT_ORIGINS.account
  ),
  portalUrl: normalizeOrigin(
    process.env.NEXT_PUBLIC_PORTAL_URL,
    DEFAULT_ORIGINS.portal
  ),
  providerUrl: normalizeOrigin(
    process.env.NEXT_PUBLIC_PROVIDER_URL,
    DEFAULT_ORIGINS.provider
  ),
  adminUrl: normalizeOrigin(
    process.env.NEXT_PUBLIC_ADMIN_URL,
    DEFAULT_ORIGINS.admin
  ),
  apiUrl: normalizeOrigin(process.env.NEXT_PUBLIC_API_URL, DEFAULT_ORIGINS.api),
  /** Optional Next.js basePath when mounted behind a single-origin gateway. */
  basePath: (process.env.NEXT_PUBLIC_BASE_PATH ?? "").trim().replace(/\/+$/, ""),
} as const

export type Env = typeof env
