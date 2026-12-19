import { NextRequest } from "next/server"
import { expect, it, vi } from "vitest"
import { getReturnPath } from "@/lib/auth/return-path"
import { proxy } from "@/proxy"

const incoming = vi.hoisted(() => ({ headers: new Headers() }))
vi.mock("server-only", () => ({}))
vi.mock("next/headers", () => ({ headers: async () => incoming.headers }))

it("passes on the opened page and replaces a value sent by the browser", () => {
  const response = proxy(
    new NextRequest("http://localhost/admin/security/permissions?from=email", {
      headers: { "x-return-path": "/forged" },
      nextConfig: { basePath: "/admin" },
    })
  )
  expect(response.headers.get("x-middleware-request-x-return-path")).toBe(
    "/security/permissions"
  )
})

it("returns to the opened page after sign-in", async () => {
  incoming.headers = new Headers({ "x-return-path": "/security/permissions" })
  expect(await getReturnPath("/dashboard")).toBe("/security/permissions")
})

it("falls back to the layout's page when the opened page is unknown", async () => {
  incoming.headers = new Headers()
  expect(await getReturnPath("/dashboard")).toBe("/dashboard")
})
