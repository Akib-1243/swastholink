import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import {
  MaternalEpisodeDetail,
  MaternalEpisodeList,
  MeasurementList,
  MonitoringPlanDetail,
  MonitoringPlanList,
  PreventivePlanList,
} from "@/features/health-tracking"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  listMeasurements: vi.fn(),
  getById: vi.fn(),
  listPreventive: vi.fn(),
  declinePreventive: vi.fn(),
  listMaternal: vi.fn(),
  getMaternal: vi.fn(),
}))
const router = vi.hoisted(() => ({ refresh: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: router.refresh, push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    personalHealth: {
      monitoring: {
        list: api.list,
        listMeasurements: api.listMeasurements,
        getById: api.getById,
      },
      preventive: { list: api.listPreventive },
      maternal: { list: api.listMaternal, getById: api.getMaternal },
    },
  }),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    personalHealth: { preventive: { decline: api.declinePreventive } },
  },
}))
vi.mock("@/lib/clinical/patient-context", () => ({
  getOwnPatientId: async () => "patient",
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function plan(overrides: Record<string, unknown> = {}) {
  return {
    id: "plan-1",
    version: 1,
    patientId: "patient",
    workspaceId: "workspace-1",
    metricCode: "blood_pressure",
    frequencyText: "daily",
    unitCode: "mmHg",
    targetLow: null,
    targetHigh: 120,
    startsOn: "2026-01-01",
    endsOn: null,
    orderedByProfessionalId: null,
    status: "active",
    record: { id: "plan-1", patientId: "patient" },
    display: "Blood pressure",
    createdAt: "2026-01-01T08:00:00Z",
    updatedAt: "2026-01-01T08:00:00Z",
    ...overrides,
  }
}

function measurement(overrides: Record<string, unknown> = {}) {
  return {
    id: "measurement-1",
    planId: "plan-1",
    metricCode: "blood_pressure",
    value: 128,
    valueSecond: null,
    unitCode: "mmHg",
    measuredAt: "2026-01-10T08:00:00Z",
    source: "manual",
    deviceLabel: null,
    recordedByPatient: true,
    ...overrides,
  }
}

function page(data: unknown[], meta: Record<string, unknown> = {}) {
  return {
    data,
    meta: { page: 1, perPage: 20, total: data.length, ...meta },
  }
}

it("lists the patient's own tracking plans", async () => {
  api.list.mockResolvedValue(page([plan()]))

  render(await MonitoringPlanList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
    metricType: undefined,
  })
  expect(screen.getByText("Blood pressure")).toBeTruthy()
  expect(screen.getByText("daily")).toBeTruthy()
  expect(screen.getByText("Target at or below 120 mmHg.")).toBeTruthy()
})

it("asks for one metric only when asked", async () => {
  api.list.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 1, metricType: "weight" }))

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
    metricType: "weight",
  })
})

it("says there is nothing tracked yet", async () => {
  api.list.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 1 }))

  expect(screen.getByText("Nothing tracked yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.list.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 4 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load of the plans", async () => {
  api.list.mockRejectedValue(new Error("unavailable"))

  render(await MonitoringPlanList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("Your health tracking could not be loaded")
  ).toBeTruthy()
})

it("lists the readings the patient recorded", async () => {
  api.listMeasurements.mockResolvedValue(page([measurement()]))

  render(await MeasurementList({ page: 1 }))

  expect(api.listMeasurements).toHaveBeenCalledWith({
    page: 1,
    perPage: 20,
    metricType: undefined,
  })
  expect(screen.getByText("128 mmHg")).toBeTruthy()
})

it("says when a reading is above the target", async () => {
  api.listMeasurements.mockResolvedValue(page([measurement()]))

  render(
    await MeasurementList({ page: 1, target: 120, targetDirection: "below" })
  )

  expect(screen.getByText("Above the target")).toBeTruthy()
})

it("says when a reading is on target", async () => {
  api.listMeasurements.mockResolvedValue(page([measurement({ value: 110 })]))

  render(
    await MeasurementList({ page: 1, target: 120, targetDirection: "below" })
  )

  expect(screen.getByText("On target")).toBeTruthy()
})

it("says there are no readings yet", async () => {
  api.listMeasurements.mockResolvedValue(page([]))

  render(await MeasurementList({ page: 1 }))

  expect(screen.getByText("No readings yet")).toBeTruthy()
})

it("reports a failed load of the readings", async () => {
  api.listMeasurements.mockRejectedValue(new Error("unavailable"))

  render(await MeasurementList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})

it("reads one plan with the readings recorded against it", async () => {
  api.getById.mockResolvedValue({
    plan: plan(),
    measurements: [measurement()],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(api.getById).toHaveBeenCalledWith("plan-1")
  expect(screen.getByText("Blood pressure")).toBeTruthy()
  expect(screen.getByText("128 mmHg")).toBeTruthy()
})

it("says a plan has no readings yet", async () => {
  api.getById.mockResolvedValue({
    plan: plan(),
    measurements: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(screen.getByText("No readings yet")).toBeTruthy()
})

it("reports a failed load of one plan", async () => {
  api.getById.mockRejectedValue(new Error("unavailable"))

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("This tracking plan could not be loaded")
  ).toBeTruthy()
})

function preventive(overrides: Record<string, unknown> = {}) {
  return {
    id: "preventive-1",
    status: "due",
    version: 1,
    createdAt: "2026-01-01T08:00:00Z",
    patientId: "patient",
    workspaceId: "workspace-1",
    interventionCode: "vaccine",
    title: "Tetanus booster",
    dueOn: "2026-02-01",
    completedRecordId: null,
    ...overrides,
  }
}

function episode(overrides: Record<string, unknown> = {}) {
  return {
    id: "episode-1",
    status: "active",
    version: 2,
    createdAt: "2025-12-20T08:00:00Z",
    patientId: "patient",
    workspaceId: "workspace-1",
    leadProfessionalId: null,
    startedOn: "2025-12-20",
    lastMenstrualOn: "2025-11-15",
    estimatedDueOn: "2026-09-26",
    endedOn: null,
    outcomeCode: null,
    ...overrides,
  }
}

const showPreventive = async (page: number) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await PreventivePlanList({ page })}
    </QueryClientProvider>
  )

it("lists the patient's own preventive plans", async () => {
  api.listPreventive.mockResolvedValue(page([preventive()]))

  await showPreventive(1)

  expect(api.listPreventive).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("Tetanus booster")).toBeTruthy()
  expect(screen.getByText("Due")).toBeTruthy()
  expect(screen.getByText("Due 1 Feb 2026")).toBeTruthy()
  expect(screen.getByRole("button", { name: "Decline" })).toBeTruthy()
})

it("offers no decline for a preventive plan that is not due", async () => {
  api.listPreventive.mockResolvedValue(
    page([preventive({ status: "completed" })])
  )

  await showPreventive(1)

  expect(screen.getByText("Completed")).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Decline" })).toBeNull()
})

it("says there is nothing due", async () => {
  api.listPreventive.mockResolvedValue(page([]))

  await showPreventive(1)

  expect(screen.getByText("Nothing due")).toBeTruthy()
})

it("offers a way back to the first page when a later preventive page is empty", async () => {
  api.listPreventive.mockResolvedValue(page([]))

  await showPreventive(4)

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health-tracking/preventive")
})

it("reports a failed load of the preventive plans", async () => {
  api.listPreventive.mockRejectedValue(new Error("unavailable"))

  await showPreventive(1)

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("Your preventive health could not be loaded")
  ).toBeTruthy()
})

it("pages through the preventive plans", async () => {
  api.listPreventive.mockResolvedValue(
    page([preventive()], { page: 1, total: 40 })
  )

  await showPreventive(1)

  expect(screen.getByText("Page 1 of 2")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Go to next page" }).getAttribute("href")
  ).toBe("/health-tracking/preventive?page=2")
  expect(screen.queryByRole("link", { name: "Go to previous page" })).toBeNull()
})

it("lets the patient decline a due preventive plan", async () => {
  api.listPreventive.mockResolvedValue(page([preventive({ version: 3 })]))
  api.declinePreventive.mockResolvedValue(
    preventive({ status: "declined", version: 4 })
  )

  await showPreventive(1)

  fireEvent.click(screen.getByRole("button", { name: "Decline" }))

  await waitFor(() =>
    expect(api.declinePreventive).toHaveBeenCalledWith("preventive-1", 3)
  )
  expect(
    await screen.findByText("You have declined this preventive item.")
  ).toBeTruthy()
  expect(router.refresh).toHaveBeenCalled()
})

it("says when a preventive plan could not be declined", async () => {
  api.listPreventive.mockResolvedValue(page([preventive()]))
  api.declinePreventive.mockRejectedValue(new Error("unavailable"))

  await showPreventive(1)

  fireEvent.click(screen.getByRole("button", { name: "Decline" }))

  expect(
    await screen.findByText(
      "This item could not be declined. Please try again in a moment."
    )
  ).toBeTruthy()
  expect(router.refresh).not.toHaveBeenCalled()
})

it("lists the patient's own maternal health episodes", async () => {
  api.listMaternal.mockResolvedValue(page([episode()]))

  render(await MaternalEpisodeList({ page: 1 }))

  expect(api.listMaternal).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("Maternal health episode")).toBeTruthy()
  expect(screen.getByText("Ongoing")).toBeTruthy()
  expect(
    screen.getByText(/Started 20 Dec 2025 · Due 26 Sept 2026/)
  ).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "View episode" }).getAttribute("href")
  ).toBe("/health-tracking/maternal/episode-1")
})

it("says there are no maternal health episodes", async () => {
  api.listMaternal.mockResolvedValue(page([]))

  render(await MaternalEpisodeList({ page: 1 }))

  expect(screen.getByText("No maternal health episodes")).toBeTruthy()
})

it("offers a way back to the first page when a later maternal page is empty", async () => {
  api.listMaternal.mockResolvedValue(page([]))

  render(await MaternalEpisodeList({ page: 3 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health-tracking/maternal")
})

it("reports a failed load of the maternal episodes", async () => {
  api.listMaternal.mockRejectedValue(new Error("unavailable"))

  render(await MaternalEpisodeList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("Your maternal health could not be loaded")
  ).toBeTruthy()
})

it("reads one maternal health episode with its dates and outcome", async () => {
  api.getMaternal.mockResolvedValue(
    episode({ outcomeCode: "live_birth", endedOn: "2026-06-30" })
  )

  render(await MaternalEpisodeDetail({ episodeId: "episode-1" }))

  expect(api.getMaternal).toHaveBeenCalledWith("episode-1")
  expect(screen.getByText("Ongoing")).toBeTruthy()
  expect(screen.getByText("20 Dec 2025")).toBeTruthy()
  expect(screen.getByText("15 Nov 2025")).toBeTruthy()
  expect(screen.getByText("26 Sept 2026")).toBeTruthy()
  expect(screen.getByText("30 Jun 2026")).toBeTruthy()
  expect(screen.getByText("live birth")).toBeTruthy()
})

it("says an episode that is not the patient's was not found", async () => {
  api.getMaternal.mockRejectedValue(new ApiError(404))

  render(await MaternalEpisodeDetail({ episodeId: "someone-elses" }))

  expect(screen.getByText("Episode not found")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Back to maternal health" })
      .getAttribute("href")
  ).toBe("/health-tracking/maternal")
})

it("hides an episode that belongs to another patient", async () => {
  api.getMaternal.mockResolvedValue(episode({ patientId: "another-patient" }))

  render(await MaternalEpisodeDetail({ episodeId: "episode-1" }))

  expect(screen.getByText("Episode not found")).toBeTruthy()
})

it("reports a failed load of one episode", async () => {
  api.getMaternal.mockRejectedValue(new Error("unavailable"))

  render(await MaternalEpisodeDetail({ episodeId: "episode-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("This episode could not be loaded")).toBeTruthy()
})
