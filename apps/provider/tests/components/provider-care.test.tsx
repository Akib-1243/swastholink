import {
  cleanup,
  fireEvent,
  render,
  screen,
  within,
  waitFor,
} from "@testing-library/react"
import { afterEach, describe, expect, it, vi } from "vitest"
import { Appointments, Bookings } from "@/features/workspace"
import { Directory } from "@/features/workspace"
import { Orders, Records } from "@/features/workspace"
import { OrganizationPage } from "@/features/workspace"
import Dashboard from "@/app/(provider)/w/[workspaceId]/dashboard/page"
import WorkspaceOverview from "@/app/(provider)/w/[workspaceId]/page"

const { fetcher, redirect, push, workspaceId, route } = vi.hoisted(() => ({
  fetcher: vi.fn<typeof fetch>(),
  redirect: vi.fn(),
  push: vi.fn(),
  workspaceId: "11111111-1111-4111-8111-111111111111",
  route: { encounterId: undefined as string | undefined },
}))
vi.mock("next/navigation", () => ({
  redirect,
  push,
  useParams: () => ({ workspaceId, ...route }),
  useRouter: () => ({ push }),
}))
// nextjs-toploader/app is CommonJS and loads next/navigation through require, which
// bypasses the mock above; give it the same router so Appointments can push.
vi.mock("nextjs-toploader/app", () => ({
  useRouter: () => ({ push, replace: push }),
}))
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
  redirect.mockReset()
  push.mockReset()
  route.encounterId = undefined
})
const page = (data: unknown[] = []) =>
  Response.json({ data, meta: { page: 1, total: data.length, perPage: 10 } })
describe("provider API integration", () => {
  it("opens the dashboard for the workspace root", async () => {
    await WorkspaceOverview({
      params: Promise.resolve({ workspaceId }),
    })
    expect(redirect).toHaveBeenCalledWith(`/w/${workspaceId}/dashboard`)
  })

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
  it("lists slot requests from patients and declines one", async () => {
    vi.stubGlobal("confirm", () => true)
    let declined = false
    fetcher.mockImplementation(async (input, init) => {
      const url = new URL(String(input))
      if (url.pathname === "/api/v1/auth/csrf") {
        return Response.json({ token: "fixture" })
      }
      if (init?.method === "POST") {
        declined = true
        return Response.json({ status: "declined" })
      }
      return declined
        ? page()
        : page([
            {
              id: "visit",
              patientId: "patient",
              startsAt: "2099-01-02T09:00:00Z",
              status: "requested",
              version: 1,
              slotId: "slot",
              professionalId: "doctor",
            },
          ])
    })
    render(<Appointments view="requests" />)
    expect(await screen.findByText("Confirm appointment")).toBeTruthy()
    const [listUrl] = fetcher.mock.calls[0]!
    expect(new URL(String(listUrl)).searchParams.get("status")).toBe(
      "pending,requested"
    )
    fireEvent.click(screen.getByText("Decline request"))
    await screen.findByText("No matching records.")
    const post = fetcher.mock.calls.find(([, init]) => init?.method === "POST")!
    expect(String(post[0])).toContain("/api/v1/appointments/visit/decline")
    expect(JSON.parse(String(post[1]?.body))).toEqual({
      workspaceId,
      version: 1,
    })
    vi.unstubAllGlobals()
  })
  it("offers to close a visit once it has started, and no longer to cancel it", async () => {
    fetcher.mockResolvedValueOnce(
      page([
        {
          id: "visit",
          patientId: "patient",
          startsAt: "2020-01-02T09:00:00Z",
          status: "confirmed",
          version: 2,
        },
      ])
    )
    render(<Appointments view="calendar" />)
    expect(await screen.findByText("Mark completed")).toBeTruthy()
    expect(screen.getByText("Mark no-show")).toBeTruthy()
    expect(screen.queryByText("Cancel appointment")).toBeNull()
    expect(screen.queryByText("Change time")).toBeNull()
  })
  it("starts a visit from a confirmed past appointment and opens the encounter", async () => {
    vi.stubGlobal("confirm", () => true)
    fetcher.mockImplementation(async (url, init) => {
      const path = new URL(String(url)).pathname
      if (path.endsWith("/csrf")) return Response.json({ token: "fixture" })
      if (init?.method === "POST")
        return Response.json({ id: "encounter-synthetic" }, { status: 201 })
      return page([
        {
          id: "visit",
          patientId: "patient",
          startsAt: "2020-01-02T09:00:00Z",
          status: "confirmed",
          version: 2,
        },
      ])
    })
    render(<Appointments view="calendar" />)
    fireEvent.click(await screen.findByText("Start visit"))
    await waitFor(() =>
      expect(push).toHaveBeenCalledWith(
        `/w/${workspaceId}/clinical/encounters/encounter-synthetic`
      )
    )
    const post = fetcher.mock.calls.find(([, init]) => init?.method === "POST")!
    expect(String(post[0])).toContain("/api/v1/encounters")
    expect(JSON.parse(String(post[1]?.body))).toMatchObject({
      appointmentId: "visit",
      encounterType: "outpatient",
    })
    expect(JSON.parse(String(post[1]?.body))).not.toHaveProperty("patientId")
    expect(JSON.parse(String(post[1]?.body))).not.toHaveProperty("workspaceId")
    vi.unstubAllGlobals()
  })
  it("lists the workspace's service bookings and confirms one", async () => {
    let confirmed = false
    fetcher.mockImplementation(async (input, init) => {
      const url = new URL(String(input))
      if (url.pathname === "/api/v1/auth/csrf") {
        return Response.json({ token: "fixture" })
      }
      if (init?.method === "POST") {
        confirmed = true
        return Response.json({ status: "confirmed" })
      }
      return confirmed
        ? page()
        : page([
            {
              id: "booking",
              version: 1,
              patientId: "patient",
              serviceOfferingId: "offering",
              appointmentId: null,
              status: "requested",
              patientNote: null,
              createdAt: "2026-12-19T09:00:00Z",
            },
          ])
    })
    render(<Bookings />)
    fireEvent.click(await screen.findByText("Confirm booking"))
    await screen.findByText("No bookings yet.")
    const [listUrl] = fetcher.mock.calls[0]!
    expect(new URL(String(listUrl)).pathname).toBe(
      "/api/v1/healthcare-access/bookings"
    )
    expect(new URL(String(listUrl)).searchParams.get("workspaceId")).toBe(
      workspaceId
    )
    const post = fetcher.mock.calls.find(([, init]) => init?.method === "POST")!
    expect(String(post[0])).toContain(
      "/api/v1/healthcare-access/bookings/booking/confirm"
    )
    expect(JSON.parse(String(post[1]?.body))).toEqual({ version: 1 })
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
  it("adds a visit note, completes the encounter, and issues a linked synthetic prescription", async () => {
    vi.stubGlobal("confirm", () => true)
    route.encounterId = "encounter-synthetic"
    let completed = false
    const visit = () =>
      Response.json({
        id: "encounter-synthetic",
        appointmentId: "appointment-synthetic",
        encounterType: "outpatient",
        status: completed ? "completed" : "in_progress",
        endedAt: completed ? "2026-03-10T09:30:00Z" : null,
        record: {
          id: "visit-record",
          patientId: "patient-synthetic",
          eventAt: "2026-03-10T09:00:00Z",
          version: completed ? 2 : 1,
          status: "final",
          recordKind: "encounter",
          author: { name: "Synthetic Provider" },
        },
      })
    fetcher.mockImplementation(async (input, init) => {
      const url = new URL(String(input))
      if (url.pathname === "/api/v1/auth/csrf")
        return Response.json({ token: "fixture" })
      if (url.pathname === "/api/v1/encounters/encounter-synthetic")
        return visit()
      if (init?.method === "POST") {
        if (url.pathname === "/api/v1/clinical-notes")
          return Response.json({ id: "note-synthetic" }, { status: 201 })
        if (
          url.pathname === "/api/v1/encounters/encounter-synthetic/complete"
        ) {
          completed = true
          return Response.json({ status: "completed" })
        }
        if (url.pathname === "/api/v1/prescriptions")
          return Response.json(
            { id: "prescription-synthetic" },
            { status: 201 }
          )
      }
      return page()
    })

    render(<Records kind="encounters" />)
    await screen.findByText("Complete encounter")
    expect(screen.queryByText("Issue demo prescription")).toBeNull()

    fireEvent.click(screen.getByText("Add visit note"))
    fireEvent.change(await screen.findByLabelText("Visit note"), {
      target: { value: "Synthetic visit note." },
    })
    fireEvent.click(screen.getByText("Save visit note"))
    await waitFor(() =>
      expect(
        fetcher.mock.calls.some(
          ([input, init]) =>
            new URL(String(input)).pathname === "/api/v1/clinical-notes" &&
            init?.method === "POST"
        )
      ).toBe(true)
    )
    const noteRequest = fetcher.mock.calls.find(
      ([input, init]) =>
        new URL(String(input)).pathname === "/api/v1/clinical-notes" &&
        init?.method === "POST"
    )
    expect(JSON.parse(String(noteRequest?.[1]?.body))).toMatchObject({
      workspaceId,
      patientId: "patient-synthetic",
      encounterId: "encounter-synthetic",
      eventAt: "2026-03-10T09:00:00Z",
      body: "Synthetic visit note.",
    })

    await screen.findByText("Complete encounter")
    fireEvent.click(screen.getByText("Complete encounter"))
    await screen.findByText("Issue demo prescription")
    fireEvent.click(screen.getByText("Issue demo prescription"))
    fireEvent.click(await screen.findByText("Issue synthetic prescription"))
    await waitFor(() =>
      expect(
        fetcher.mock.calls.some(
          ([input, init]) =>
            new URL(String(input)).pathname === "/api/v1/prescriptions" &&
            init?.method === "POST"
        )
      ).toBe(true)
    )
    const prescriptionRequest = fetcher.mock.calls.find(
      ([input, init]) =>
        new URL(String(input)).pathname === "/api/v1/prescriptions" &&
        init?.method === "POST"
    )
    expect(JSON.parse(String(prescriptionRequest?.[1]?.body))).toMatchObject({
      workspaceId,
      patientId: "patient-synthetic",
      encounterId: "encounter-synthetic",
      medication: "Synthetic demo medication - not for clinical use",
      instructions: "Synthetic demonstration only. Not for clinical use.",
    })
    vi.unstubAllGlobals()
  })
  it("carries encounter and patient context into diagnosis and allergy writes", async () => {
    route.encounterId = "encounter-synthetic"
    fetcher.mockImplementation(async (input, init) => {
      const url = new URL(String(input))
      if (url.pathname === "/api/v1/auth/csrf") {
        return Response.json({ token: "fixture" })
      }
      if (url.pathname === "/api/v1/encounters/encounter-synthetic") {
        return Response.json({
          id: "encounter-synthetic",
          encounterType: "outpatient",
          status: "in_progress",
          record: {
            id: "visit-record",
            patientId: "patient-synthetic",
            eventAt: "2026-03-10T09:00:00Z",
            version: 1,
            status: "final",
            recordKind: "encounter",
          },
        })
      }
      if (init?.method === "POST") {
        return Response.json({ id: "entry-synthetic" }, { status: 201 })
      }
      return page()
    })

    render(<Records kind="encounters" />)
    fireEvent.click(await screen.findByText("Add encounter diagnosis"))
    fireEvent.change(await screen.findByLabelText("Diagnosis"), {
      target: { value: "Synthetic diagnosis" },
    })
    fireEvent.change(screen.getByLabelText("Clinical status"), {
      target: { value: "active" },
    })
    fireEvent.click(screen.getByText("Save diagnosis"))
    await waitFor(() =>
      expect(
        fetcher.mock.calls.some(
          ([input, init]) =>
            new URL(String(input)).pathname === "/api/v1/diagnoses" &&
            init?.method === "POST"
        )
      ).toBe(true)
    )
    const diagnosisRequest = fetcher.mock.calls.find(
      ([input, init]) =>
        new URL(String(input)).pathname === "/api/v1/diagnoses" &&
        init?.method === "POST"
    )
    expect(JSON.parse(String(diagnosisRequest?.[1]?.body))).toMatchObject({
      workspaceId,
      patientId: "patient-synthetic",
      encounterId: "encounter-synthetic",
      eventAt: "2026-03-10T09:00:00Z",
      display: "Synthetic diagnosis",
      clinicalStatus: "active",
    })

    await screen.findByText("Add patient allergy")
    fireEvent.click(screen.getByText("Add patient allergy"))
    fireEvent.change(await screen.findByLabelText("Substance"), {
      target: { value: "Synthetic allergen" },
    })
    const allergyForm = screen.getByText("Save allergy").closest("form")!
    fireEvent.change(within(allergyForm).getByLabelText("Clinical status"), {
      target: { value: "active" },
    })
    fireEvent.click(screen.getByText("Save allergy"))
    await waitFor(() =>
      expect(
        fetcher.mock.calls.some(
          ([input, init]) =>
            new URL(String(input)).pathname === "/api/v1/allergies" &&
            init?.method === "POST"
        )
      ).toBe(true)
    )
    const allergyRequest = fetcher.mock.calls.find(
      ([input, init]) =>
        new URL(String(input)).pathname === "/api/v1/allergies" &&
        init?.method === "POST"
    )
    expect(JSON.parse(String(allergyRequest?.[1]?.body))).toMatchObject({
      workspaceId,
      patientId: "patient-synthetic",
      eventAt: "2026-03-10T09:00:00Z",
      substance: "Synthetic allergen",
      clinicalStatus: "active",
    })
  })
  it.each([
    ["allergies", "Reaction (optional)", { reaction: "Wrong reaction" }],
    [
      "observations",
      "Encounter ID (optional)",
      { encounterId: "encounter", valueKind: "text", value: "Normal" },
    ],
    [
      "diagnostic-results",
      "Conclusion (optional)",
      { conclusion: "Wrong conclusion", observationIds: ["observation"] },
    ],
  ] as const)(
    "clears an optional field when correcting %s",
    async (kind, label, content) => {
      fetcher.mockImplementation(async (url, init) => {
        if (String(url).endsWith("/csrf"))
          return Response.json({ token: "fixture" })
        if (init?.method === "POST") return Response.json({ id: "entry" })
        return page([
          {
            id: "entry",
            display: "Synthetic",
            ...content,
            record: {
              patientId: "patient",
              eventAt: "2026-01-02T09:00:00Z",
              version: 1,
              status: "final",
              recordKind: kind,
            },
          },
        ])
      })
      render(<Records kind={kind} />)
      fireEvent.click(await screen.findByText("Correct record"))
      const field = await screen.findByLabelText(label)
      fireEvent.change(field, { target: { value: "" } })
      fireEvent.submit(field.closest("form")!)
      await screen.findByText("Up to date")
      const request = fetcher.mock.calls.find(
        ([, init]) => init?.method === "POST"
      )
      const name = field.getAttribute("name")!
      expect(JSON.parse(String(request?.[1]?.body))).toHaveProperty(name, null)
    }
  )
  it("does not mention an optional field that was already empty", async () => {
    fetcher.mockImplementation(async (url, init) => {
      if (String(url).endsWith("/csrf"))
        return Response.json({ token: "fixture" })
      if (init?.method === "POST") return Response.json({ id: "entry" })
      return page([
        {
          id: "entry",
          substance: "Synthetic dust",
          reaction: null,
          record: {
            patientId: "patient",
            eventAt: "2026-01-02T09:00:00Z",
            version: 1,
            status: "final",
            recordKind: "allergy",
          },
        },
      ])
    })
    render(<Records kind="allergies" />)
    fireEvent.click(await screen.findByText("Correct record"))
    const field = await screen.findByLabelText("Substance")
    fireEvent.submit(field.closest("form")!)
    await screen.findByText("Up to date")
    const request = fetcher.mock.calls.find(
      ([, init]) => init?.method === "POST"
    )
    expect(JSON.parse(String(request?.[1]?.body))).not.toHaveProperty(
      "reaction"
    )
  })
  it("signs the current version of a clinical record", async () => {
    vi.stubGlobal("confirm", () => true)
    let signed = false
    fetcher.mockImplementation(async (input, init) => {
      const url = new URL(String(input))
      if (url.pathname === "/api/v1/auth/csrf") {
        return Response.json({ token: "fixture" })
      }
      if (init?.method === "POST") {
        signed = true
        return Response.json(
          {
            id: "signature-synthetic",
            recordId: "record-synthetic",
            recordVersion: 3,
            signedBy: { id: "user-synthetic", name: "Synthetic Provider" },
            signedAt: "2026-03-10T09:05:00Z",
            contentHash: "synthetic-hash",
          },
          { status: 201 }
        )
      }
      return signed
        ? page()
        : page([
            {
              id: "entry",
              body: "Synthetic note",
              record: {
                id: "record-synthetic",
                patientId: "patient-synthetic",
                eventAt: "2026-03-10T09:00:00Z",
                version: 3,
                status: "final",
                recordKind: "clinical_note",
              },
            },
          ])
    })
    render(<Records kind="clinical-notes" />)
    fireEvent.click(await screen.findByText("Sign record"))
    await screen.findByText("No matching records.")
    const post = fetcher.mock.calls.find(([, init]) => init?.method === "POST")
    expect(String(post?.[0])).toContain(
      "/api/v1/patient-records/record-synthetic/sign"
    )
    expect(JSON.parse(String(post?.[1]?.body))).toEqual({ version: 3 })
    vi.unstubAllGlobals()
  })
  it("does not offer to sign a record entered in error", async () => {
    fetcher.mockResolvedValueOnce(
      page([
        {
          id: "entry",
          body: "Synthetic note",
          record: {
            id: "record-synthetic",
            patientId: "patient-synthetic",
            eventAt: "2026-03-10T09:00:00Z",
            version: 2,
            status: "entered_in_error",
            recordKind: "clinical_note",
          },
        },
      ])
    )
    render(<Records kind="clinical-notes" />)
    expect(await screen.findByText(/Entered in error/)).toBeTruthy()
    expect(screen.queryByText("Sign record")).toBeNull()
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
