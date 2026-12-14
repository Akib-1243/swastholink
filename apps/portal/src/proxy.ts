import { acceptsGatewayRequest } from "@swastholink/auth/server"
import { NextResponse, type NextRequest } from "next/server"

export function proxy(request: NextRequest) {
  const headers = new Headers(request.headers)
  if (
    !acceptsGatewayRequest(
      headers.get("x-gateway-secret"),
      process.env.REQUIRE_GATEWAY,
      process.env.GATEWAY_SHARED_SECRET
    )
  ) {
    return new NextResponse(null, {
      status: 403,
      headers: { "Cache-Control": "no-store" },
    })
  }
  headers.delete("x-gateway-secret")
  return NextResponse.next({ request: { headers } })
}
