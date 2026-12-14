import { resolvePublicUrls } from "@swastholink/auth"
import { appConfig } from "@/config/app"

// Keep static property accesses so Next.js can inline public values at build time.
export const env = resolvePublicUrls(appConfig.id, {
  app: process.env.NEXT_PUBLIC_APP_URL,
  web: process.env.NEXT_PUBLIC_WEB_URL,
  account: process.env.NEXT_PUBLIC_ACCOUNT_URL,
  portal: process.env.NEXT_PUBLIC_PORTAL_URL,
  provider: process.env.NEXT_PUBLIC_PROVIDER_URL,
  admin: process.env.NEXT_PUBLIC_ADMIN_URL,
  api: process.env.NEXT_PUBLIC_API_URL,
  basePath: process.env.NEXT_PUBLIC_BASE_PATH,
})

export type Env = typeof env
