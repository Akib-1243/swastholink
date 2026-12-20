import { createClient } from "../src"
import { describe, expect, it } from "vitest"

/**
 * The Intelligence state-change endpoints of the api-client.
 *
 * Each call carries the version the record was read at, so the server can
 * refuse a change that would overwrite someone else's work.
 */
describe("intelligence state-change endpoints", () => {
  const CONVERSATION_ID = "00000000-0000-4000-8000-000000000001"
  const TASK_ID = "00000000-0000-4000-8000-000000000002"
  const WORKFLOW_ID = "00000000-0000-4000-8000-000000000003"
  const SOURCE_ID = "00000000-0000-4000-8000-000000000004"

  it("archives a conversation", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)

        return Response.json({
          id: CONVERSATION_ID,
          version: 2,
          status: "archived",
        })
      },
    })

    await client.intelligence.conversations.archive(CONVERSATION_ID, 1)

    expect(seen).toEqual([
      `POST https://example.test/api/v1/intelligence/conversations/${CONVERSATION_ID}/archive`,
    ])
  })

  it("accepts, rejects and completes an assisted task", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: TASK_ID, version: 2, status: "accepted" })
      },
    })

    await client.intelligence.assistedTasks.accept(TASK_ID, 1)
    await client.intelligence.assistedTasks.reject(TASK_ID, 2)
    await client.intelligence.assistedTasks.complete(TASK_ID, 3)

    expect(seen).toEqual([
      `https://example.test/api/v1/intelligence/assisted-tasks/${TASK_ID}/accept`,
      `https://example.test/api/v1/intelligence/assisted-tasks/${TASK_ID}/reject`,
      `https://example.test/api/v1/intelligence/assisted-tasks/${TASK_ID}/complete`,
    ])
  })

  it("approves and retires an assisted workflow", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: WORKFLOW_ID,
          version: 2,
          status: "approved",
        })
      },
    })

    await client.intelligence.assistedWorkflows.approve(WORKFLOW_ID, 1)
    await client.intelligence.assistedWorkflows.retire(WORKFLOW_ID, 2)

    expect(seen).toEqual([
      `https://example.test/api/v1/intelligence/assisted-workflows/${WORKFLOW_ID}/approve`,
      `https://example.test/api/v1/intelligence/assisted-workflows/${WORKFLOW_ID}/retire`,
    ])
  })

  it("approves and retires a knowledge source", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: SOURCE_ID, version: 2, status: "approved" })
      },
    })

    await client.intelligence.knowledgeAccess.approve(SOURCE_ID, 1)
    await client.intelligence.knowledgeAccess.retire(SOURCE_ID, 2)

    expect(seen).toEqual([
      `https://example.test/api/v1/intelligence/knowledge-access/${SOURCE_ID}/approve`,
      `https://example.test/api/v1/intelligence/knowledge-access/${SOURCE_ID}/retire`,
    ])
  })

  it("sends the version a state change was read at", async () => {
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (_url, init) => {
        body = JSON.parse(String(init?.body))

        return Response.json({ id: TASK_ID, version: 8, status: "accepted" })
      },
    })

    await client.intelligence.assistedTasks.accept(TASK_ID, 7)

    expect(body).toEqual({ version: 7 })
  })
})
