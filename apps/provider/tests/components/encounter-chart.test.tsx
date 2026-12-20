import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest"
import { EncounterChart } from "@/features/clinical-records"

const { fetcher } = vi.hoisted(() => ({ fetcher: vi.fn<typeof fetch>() }))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/client", async () => {
  const { createBrowserClient } =
    await import("@swastholink/api-client/browser")
  return {
    apiClient: createBrowserClient("http://localhost:3000", false, { fetcher }),
  }
})

const workspaceId = "11111111-1111-4111-8111-111111111111"
const encounterId = "22222222-2222-4222-8222-222222222222"
const patientId = "33333333-3333-4333-8333-333333333333"
const recordId = "44444444-4444-4444-8444-444444444444"

let notes: { id: string; body: string }[] = []
let completed = false
let posted: { url: string; body: Record<string, unknown> }[] = []
let requested: string[] = []

const record = () => ({
  id: recordId,
  patientId,
  recordKind: "encounter",
  status: completed ? "completed" : "active",
  eventAt: "2026-12-20T09:00:00Z",
  recordedAt: "2026-12-20T09:00:00Z",
  workspace: { id: workspaceId, name: "Synthetic Clinic" },
  author: { name: "Dr Synthetic" },
  version: completed ? 4 : 3,
  hasContent: true,
})

const encounter = () => ({
  id: encounterId,
  appointmentId: null,
  encounterType: "outpatient",
  facilityId: null,
  status: completed ? "completed" : "in_progress",
  endedAt: completed ? "2026-12-20T10:00:00Z" : null,
  record: record(),
})

function urlOf(input: RequestInfo | URL): string {
  if (typeof input === "string") {
    return input
  }

  if (input instanceof URL) {
    return input.href
  }

  return input.url
}

beforeEach(() => {
  notes = []
  completed = false
  posted = []
  requested = []

  fetcher.mockImplementation(async (input, init) => {
    const url = urlOf(input as RequestInfo | URL)
    const method = init?.method ?? "GET"
    requested = [...requested, `${method} ${url}`]
    if (url.includes("/csrf")) {
      return Response.json({ token: "fixture" })
    }

    if (method === "POST") {
      posted = [
        ...posted,
        {
          url,
          body: JSON.parse(String(init?.body ?? "{}")) as Record<
            string,
            unknown
          >,
        },
      ]

      if (url.includes("/complete")) {
        completed = true

        return Response.json(encounter())
      }

      if (url.includes("/clinical-notes")) {
        notes = [...notes, { id: "note-1", body: "Patient reports relief." }]

        return Response.json({ id: "note-1" }, { status: 201 })
      }

      return Response.json({ id: "other" }, { status: 201 })
    }

    if (url.includes("/clinical-notes")) {
      return Response.json({
        data: notes.map((note) => ({
          id: note.id,
          encounterId,
          body: note.body,
          record: record(),
        })),
      })
    }

    if (url.includes("/diagnoses") || url.includes("/allergies")) {
      return Response.json({ data: [] })
    }

    if (url.includes("/prescriptions")) {
      return Response.json({ data: [] })
    }

    return Response.json(encounter())
  })
})

afterEach(() => {
  cleanup()
  fetcher.mockReset()
})

function renderChart() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })

  return render(
    <QueryClientProvider client={client}>
      <EncounterChart workspaceId={workspaceId} encounterId={encounterId} />
    </QueryClientProvider>
  )
}

describe("encounter chart", () => {
  it("opens the encounter from its own url and loads the visit", async () => {
    renderChart()

    expect(await screen.findByText("Outpatient")).toBeTruthy()
    expect(screen.getByText("In progress")).toBeTruthy()

    await waitFor(() =>
      expect(
        requested.some(
          (line) =>
            line.startsWith("GET") &&
            line.includes("/clinical-notes") &&
            line.includes(`workspaceId=${workspaceId}`) &&
            line.includes(`patientId=${patientId}`) &&
            line.includes(`encounterId=${encounterId}`)
        )
      ).toBe(true)
    )

    expect(
      requested.some(
        (line) => line.includes("/allergies") && line.includes(patientId)
      )
    ).toBe(true)
  })

  it("saves a note against the encounter", async () => {
    renderChart()
    await screen.findByText("Outpatient")

    const field = screen.getByLabelText("Note")
    fireEvent.change(field, { target: { value: "Patient reports relief." } })
    expect((field as HTMLTextAreaElement).value).toBe("Patient reports relief.")

    fireEvent.click(screen.getByRole("button", { name: "Save note" }))

    await waitFor(() =>
      expect(posted.some((call) => call.url.includes("/clinical-notes"))).toBe(
        true
      )
    )

    const note = posted.find((call) => call.url.includes("/clinical-notes"))
    expect(note?.body.encounterId).toBe(encounterId)
    expect(note?.body.patientId).toBe(patientId)
    expect(note?.body.workspaceId).toBe(workspaceId)
    expect(note?.body.body).toBe("Patient reports relief.")
    expect(await screen.findByText("Note saved.")).toBeTruthy()
  })

  it("completes the encounter with the version it read", async () => {
    renderChart()
    await screen.findByText("In progress")

    fireEvent.click(screen.getByRole("button", { name: "Complete encounter" }))
    fireEvent.click(screen.getByRole("button", { name: "Confirm complete" }))

    await waitFor(() =>
      expect(posted.some((entry) => entry.url.includes("/complete"))).toBe(true)
    )

    const call = posted.find((entry) => entry.url.includes("/complete"))
    expect(call?.body.version).toBe(3)
    expect(call?.body.workspaceId).toBe(workspaceId)

    expect(await screen.findByText("Completed")).toBeTruthy()
  })
})
