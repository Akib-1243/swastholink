import "server-only"
import { createServerClient } from "@swastholink/api-client/server"
import { env } from "@/config/env"

export const serverApiClient = createServerClient(
  process.env.API_INTERNAL_URL ?? env.apiUrl
)
