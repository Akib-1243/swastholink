import { describe, expect, it } from "vitest"
import { createBrowserClient } from "../src/browser"

const id = "00000000-0000-4000-8000-000000000001"
const workspace = "00000000-0000-4000-8000-000000000002"
const result = {
  id,
  task: "clinical_intelligence",
  output: "Fictional summary",
  status: "awaiting_review",
  execution_id: null,
  vector: null,
  source_refs: ["synthetic:report#L1"],
}
describe("intelligence browser contracts", () => {
  it("uses CSRF, sends the chosen scope and checks summary reads", async () => {
    const requests: string[] = []
    const { intelligence } = createBrowserClient("https://example.test", true, {
      fetcher: async (url, init) => {
        const path = new URL(String(url))
        if (path.pathname.endsWith("/auth/csrf"))
          return Response.json({ token: "test-csrf" })
        requests.push(path.pathname + path.search)
        if (init?.method === "POST") {
          expect(new Headers(init.headers).get("X-CSRF-TOKEN")).toBe(
            "test-csrf"
          )
          expect(JSON.parse(String(init.body))).toEqual({
            workspace_id: workspace,
            fixture: "complete",
          })
        }
        return Response.json(result)
      },
    })
    await expect(
      intelligence.examples.run("clinical_intelligence", "complete", workspace)
    ).resolves.toEqual(result)
    await expect(
      intelligence.examples.result("support", id, workspace)
    ).resolves.toEqual(result)
    expect(requests).toEqual([
      "/api/v1/intelligence/assisted-tasks",
      "/api/v1/clinical/clinical-decision-support/" +
        id +
        "?workspace_id=" +
        workspace,
    ])
  })
  it("calls all three administrator workflow routes and rejects malformed vectors", async () => {
    const requests: string[] = []
    const { governance } = createBrowserClient("https://example.test", true, {
      fetcher: async (url, init) => {
        const path = new URL(String(url)).pathname
        if (path.endsWith("/auth/csrf"))
          return Response.json({ token: "test-csrf" })
        requests.push(String(init?.method) + " " + path)
        if (init?.method === "POST")
          return Response.json({ ...result, vector: [1] })
        return Response.json(path.endsWith(id) ? result : [])
      },
    }).intelligence
    await governance.workflows()
    await governance.workflow(id)
    await expect(governance.run("embeddings", "complete")).rejects.toThrow()
    const base = "/api/v1/intelligence/assisted-workflows"
    expect(requests).toEqual([
      "GET " + base,
      "GET " + base + "/" + id,
      "POST " + base,
    ])
  })
})
