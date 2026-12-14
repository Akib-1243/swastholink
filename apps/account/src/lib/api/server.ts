import "server-only"
import { headers } from "next/headers"
import { createServerClient } from "@swastholink/api-client/server"
import { serverRequestContext } from "@swastholink/auth/server"
import { env } from "@/config/env"

export async function serverRequestOptions() {
  const incoming = await headers()
  return {
    apiUrl:
      process.env.API_INTERNAL_URL ||
      (process.env.REQUIRE_GATEWAY === "true" ? undefined : env.apiUrl),
    requireGateway: process.env.REQUIRE_GATEWAY,
    gatewaySecret: process.env.GATEWAY_SHARED_SECRET,
    sessionCookieName: process.env.SESSION_COOKIE,
    cookieHeader: incoming.get("cookie"),
    requestId: incoming.get("x-request-id"),
  }
}

export async function createServerApiClient() {
  const context = serverRequestContext(await serverRequestOptions())
  return createServerClient(context.origin, { defaultHeaders: context.headers })
}
