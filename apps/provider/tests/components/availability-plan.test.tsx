import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest"
import { AvailabilityPlan } from "@/features/appointments"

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
const planId = "22222222-2222-4222-8222-222222222222"

type Plan = {
  id: string
  version: number
  visitMode: string
  slotMinutes: number
  timezone: string
  bookingMode: string
  status: string
  feeMinor: number | null
  currency: string | null
  rules: unknown[]
  exceptions: unknown[]
}

let plans: Plan[] = []
let posted: { url: string; body: Record<string, unknown> }[] = []
let generated = 0

function urlOf(input: RequestInfo | URL): string {
  if (typeof input === "string") {
    return input
  }

  if (input instanceof URL) {
    return input.href
  }

  return input.url
}

const emptyPlan = (): Plan => ({
  id: planId,
  version: 1,
  visitMode: "in_person",
  slotMinutes: 15,
  timezone: "Asia/Dhaka",
  bookingMode: "automatic",
  status: "active",
  feeMinor: null,
  currency: null,
  rules: [],
  exceptions: [],
})

beforeEach(() => {
  plans = []
  posted = []
  generated = 0

  fetcher.mockImplementation(async (input, init) => {
    const url = urlOf(input as RequestInfo | URL)
    const method = init?.method ?? "GET"

    if (url.includes("/csrf")) {
      return Response.json({ token: "fixture" })
    }

    if (method === "POST") {
      const body = JSON.parse(String(init?.body ?? "{}")) as Record<
        string,
        unknown
      >
      posted = [...posted, { url, body }]

      if (url.includes("/generate")) {
        generated += 1

        return Response.json({ created: 8 })
      }

      if (url.includes("/rules")) {
        plans = [
          {
            ...(plans[0] ?? emptyPlan()),
            rules: [
              {
                id: "rule-1",
                weekday: 0,
                startsAt: "09:00:00",
                endsAt: "13:00:00",
                capacity: 1,
                validFrom: "2026-12-20",
                validUntil: null,
              },
            ],
          },
        ]

        return Response.json({ id: "rule-1" }, { status: 201 })
      }

      if (url.endsWith("/schedule-plans")) {
        plans = [emptyPlan()]

        return Response.json({ id: planId }, { status: 201 })
      }

      return Response.json({ id: "other" }, { status: 201 })
    }

    return Response.json({ data: plans })
  })
})

afterEach(() => {
  cleanup()
  fetcher.mockReset()
})

function renderPlan() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })

  return render(
    <QueryClientProvider client={client}>
      <AvailabilityPlan workspaceId={workspaceId} />
    </QueryClientProvider>
  )
}

describe("weekly availability plan", () => {
  it("says when no plan exists yet", async () => {
    renderPlan()

    expect(
      await screen.findByText(/No plan yet\. A plan turns your weekly hours/i)
    ).toBeTruthy()
  })

  it("creates a plan and keeps the confirmation on screen", async () => {
    renderPlan()
    await screen.findByRole("button", { name: "New plan" })

    fireEvent.click(screen.getByRole("button", { name: "New plan" }))
    fireEvent.change(
      screen.getByLabelText("Each appointment lasts (minutes)"),
      { target: { value: "20" } }
    )
    fireEvent.click(screen.getByRole("button", { name: "Create plan" }))

    expect(
      await screen.findByText("Plan created. Add the weekly hours below.")
    ).toBeTruthy()

    const call = posted.find((entry) => entry.url.endsWith("/schedule-plans"))
    expect(call?.body.visitMode).toBe("in_person")
    expect(call?.body.slotMinutes).toBe(20)
    expect(call?.body.bookingMode).toBe("automatic")
  })

  it("adds weekly hours and lists them", async () => {
    plans = [emptyPlan()]
    renderPlan()

    await screen.findByText(/No hours yet/i)

    fireEvent.change(screen.getByLabelText("Day of the week"), {
      target: { value: "0" },
    })
    fireEvent.click(screen.getByRole("button", { name: "Add hours" }))

    await waitFor(() =>
      expect(posted.some((entry) => entry.url.includes("/rules"))).toBe(true)
    )

    const rule = posted.find((entry) => entry.url.includes("/rules"))
    expect(rule?.body.weekday).toBe(0)
    expect(rule?.body.startsAt).toBe("09:00")
    expect(rule?.body.capacity).toBe(1)
    expect(await screen.findByText("Hours added.")).toBeTruthy()
    const hours = await screen.findAllByText(/09:00–13:00/)
    expect(hours.some((node) => node.closest("li") !== null)).toBe(true)
  })

  it("generates slots and reports how many were created", async () => {
    plans = [emptyPlan()]
    renderPlan()

    fireEvent.click(
      await screen.findByRole("button", { name: "Generate slots" })
    )

    await waitFor(() => expect(generated).toBe(1))
    expect(await screen.findByText("8 slots created.")).toBeTruthy()

    const call = posted.find((entry) => entry.url.includes("/generate"))
    expect(call?.body.from).toMatch(/^\d{4}-\d{2}-\d{2}$/)
    expect(call?.body.to).toMatch(/^\d{4}-\d{2}-\d{2}$/)
  })
})
