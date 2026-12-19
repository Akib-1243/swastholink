import { NextRequest } from "next/server"
import { expect, it, vi } from "vitest"
import { getReturnPath } from "@/lib/auth/return-path"
import { proxy } from "@/proxy"

const incoming = vi.hoisted(() => ({ headers: new Headers() }))
vi.mock("server-only", () => ({}))
vi.mock("next/headers", () => ({ headers: async () => incoming.headers }))

it("passes on the opened page and replaces a value sent by the browser", () => {
  const response = proxy(
    new NextRequest("http://localhost/account/settings/profile?from=email", {
      headers: { "x-return-path": "/forged" },
      nextConfig: { basePath: "/account" },
    })
  )
  expect(response.headers.get("x-middleware-request-x-return-path")).toBe(
    "/settings/profile"
  )
})

it("returns to the opened page after sign-in", async () => {
  incoming.headers = new Headers({ "x-return-path": "/settings/profile" })
  expect(await getReturnPath("/overview")).toBe("/settings/profile")
})

it("falls back to the layout's page when the opened page is unknown", async () => {
  incoming.headers = new Headers()
  expect(await getReturnPath("/overview")).toBe("/overview")
})
