import { NextResponse, type NextRequest } from "next/server"
import { RETURN_PATH_HEADER } from "@/config/return-path"

/**
 * Layouts cannot see the address, so this passes it on for the return after sign-in.
 * Keep it to that: access is decided by the layouts and Laravel.
 */
export function proxy(request: NextRequest) {
  const headers = new Headers(request.headers)
  headers.set(RETURN_PATH_HEADER, request.nextUrl.pathname)
  return NextResponse.next({ request: { headers } })
}

export const config = { matcher: ["/((?!_next/|.*\\..*).*)"] }
