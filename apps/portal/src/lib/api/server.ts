import "server-only"
import { headers } from "next/headers"
import { createServerClient } from "@swastholink/api-client/server"
import { serverRequestContext } from "@swastholink/auth/server"

export async function serverRequestOptions() {
  const incoming = await headers()
  return {
    apiUrl:
      process.env.API_INTERNAL_URL?.trim() ||
      (process.env.NODE_ENV === "production"
        ? undefined
        : "http://localhost:8000"),
    sessionCookieName: process.env.SESSION_COOKIE,
    cookieHeader: incoming.get("cookie"),
    requestId: incoming.get("x-request-id"),
  }
}

export async function createServerApiClient() {
  const context = serverRequestContext(await serverRequestOptions())
  return createServerClient(context.origin, { defaultHeaders: context.headers })
}
