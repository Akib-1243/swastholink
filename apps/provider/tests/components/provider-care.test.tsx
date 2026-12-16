import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, describe, expect, it, vi } from "vitest"
import { Appointments } from "@/features/workspace/appointments"
import { Directory } from "@/features/workspace/patients"
import { Orders, Records } from "@/features/workspace/records"
import { OrganizationPage } from "@/features/workspace/organization"
import Dashboard from "@/app/(provider)/w/[workspaceId]/dashboard/page"

const { fetcher, workspaceId } = vi.hoisted(() => ({
  fetcher: vi.fn<typeof fetch>(),
  workspaceId: "11111111-1111-4111-8111-111111111111",
}))
vi.mock("next/navigation", () => ({ useParams: () => ({ workspaceId }) }))
vi.mock("@/lib/api/client", async () => {
  const { createBrowserClient } =
    await import("@swastholink/api-client/browser")
  return {
    apiClient: createBrowserClient("http://localhost:3000", false, { fetcher }),
  }
})
afterEach(() => {
  cleanup()
  fetcher.mockReset()
})
const page = (data: unknown[] = []) =>
  Response.json({ data, meta: { page: 1, total: data.length, perPage: 10 } })
describe("provider API integration", () => {
  it("sends the selected workspace and retries a denied patient list", async () => {
    fetcher
      .mockResolvedValueOnce(Response.json({}, { status: 403 }))
      .mockResolvedValueOnce(
        page([
          {
            id: "patient",
            displayName: "Synthetic patient",
            access: "connected",
          },
        ])
      )
    render(<Directory />)
    await screen.findByRole("alert")
    fireEvent.click(screen.getByText("Retry"))
    await screen.findByText("Synthetic patient")
    const [url, options] = fetcher.mock.calls[0]!
    expect(new URL(String(url)).searchParams.get("workspaceId")).toBe(
      workspaceId
    )
    expect(options).toMatchObject({ credentials: "include", cache: "no-store" })
  })
  it("confirms a versioned request using the browser CSRF flow and reloads the queue", async () => {
    fetcher
      .mockResolvedValueOnce(
        page([
          {
            id: "visit",
            patientId: "patient",
            startsAt: "2099-01-02T09:00:00Z",
            status: "pending",
            version: 4,
          },
        ])
      )
      .mockResolvedValueOnce(Response.json({ token: "fixture" }))
      .mockResolvedValueOnce(Response.json({ status: "confirmed" }))
      .mockResolvedValueOnce(page())
    render(<Appointments view="requests" />)
    fireEvent.click(await screen.findByText("Confirm appointment"))
    await screen.findByText("No matching records.")
    const [url, init] = fetcher.mock.calls[2]!
    expect(String(url)).toContain("/api/v1/appointments/visit/confirm")
    expect(new Headers(init?.headers).get("X-CSRF-TOKEN")).toBe("fixture")
    expect(JSON.parse(String(init?.body))).toEqual({ workspaceId, version: 4 })
  })
  it("loads totals and activity from the workspace", async () => {
    fetcher.mockImplementation(async (url) =>
      String(url).includes("/dashboards/workspace")
        ? Response.json({ patients: 17, today: 2, pending: 3, completed: 4 })
        : page()
    )
    render(await Dashboard({ params: Promise.resolve({ workspaceId }) }))
    await screen.findByText("17")
    await screen.findByText("No recent records")
  })
  it.each([
    "encounters",
    "clinical-notes",
    "diagnoses",
    "allergies",
    "observations",
    "prescriptions",
    "diagnostic-results",
  ] as const)("requests %s with scope", async (kind) => {
    fetcher.mockResolvedValueOnce(page())
    render(<Records kind={kind} />)
    await screen.findByText("No matching records.")
    expect(String(fetcher.mock.calls[0]?.[0])).toContain(
      "/api/v1/" + kind + "?workspaceId=" + workspaceId
    )
  })
  it("saves a workspace-scoped note and converts Dhaka time to UTC", async () => {
    fetcher.mockImplementation(async (url, init) => {
      const path = new URL(String(url)).pathname
      if (path.endsWith("/csrf")) return Response.json({ token: "fixture" })
      if (path.endsWith("/patients"))
        return page([{ id: "synthetic-id", displayName: "Fixture" }])
      if (init?.method === "POST")
        return Response.json({ id: "note" }, { status: 201 })
      return page()
    })
    render(<Records kind="clinical-notes" />)
    fireEvent.click(await screen.findByText("Add record"))
    await screen.findByText(/Fixture/)
    fireEvent.change(screen.getByRole("combobox"), {
      target: { value: "synthetic-id" },
    })
    fireEvent.change(screen.getByLabelText("Event time in Dhaka"), {
      target: { value: "2026-01-02T12:00" },
    })
    fireEvent.change(screen.getByLabelText("Clinical note"), {
      target: { value: "Synthetic note" },
    })
    fireEvent.click(screen.getByText("Save record"))
    await screen.findByText("Up to date")
    const request = fetcher.mock.calls.find(
      ([, init]) => init?.method === "POST"
    )
    expect(JSON.parse(String(request?.[1]?.body))).toEqual({
      workspaceId,
      patientId: "synthetic-id",
      body: "Synthetic note",
      eventAt: "2026-01-02T06:00:00.000Z",
    })
  })
  it("reads diagnostic orders", async () => {
    fetcher.mockResolvedValueOnce(
      page([
        {
          id: "order",
          patientId: "patient",
          testName: "Synthetic test",
          status: "ordered",
        },
      ])
    )
    render(<Orders />)
    await screen.findByText(/Synthetic test/)
  })
  it("limits facility lookup to the linked healthcare organization", async () => {
    fetcher.mockImplementation(async (url) => {
      const path = new URL(String(url)).pathname
      if (path.includes("/workspaces/"))
        return Response.json({
          id: workspaceId,
          organizationId: "org",
          name: "Clinic",
        })
      if (path.includes("/platform/organizations/"))
        return Response.json({ id: "org", name: "Synthetic" })
      if (path.includes("healthcare-organizations"))
        return page([{ id: "profile" }])
      return page()
    })
    render(<OrganizationPage view="locations" />)
    await waitFor(() =>
      expect(
        fetcher.mock.calls.some(([url]) =>
          String(url).includes(
            "healthcare-facilities?healthcareOrganizationId=profile"
          )
        )
      ).toBe(true)
    )
  })
})
