import { resolvePublicUrls } from "@swastholink/auth"
import { appConfig } from "@/config/app"

// One public origin. All app mount paths are fixed by the corresponding Next config.
export const env = resolvePublicUrls(appConfig.id, {
  canonicalOrigin:
    process.env.NEXT_PUBLIC_APP_URL ??
    (process.env.NODE_ENV === "production" ? "" : "http://localhost:3000"),
})

export type Env = typeof env
