import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import {
  MeasurementList,
  MonitoringPlanDetail,
  MonitoringPlanList,
} from "@/features/health-tracking"

const api = vi.hoisted(() => ({
  listPlans: vi.fn(),
  listMeasurements: vi.fn(),
  getPlan: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    personalHealth: {
      monitoring: {
        listPlans: api.listPlans,
        listMeasurements: api.listMeasurements,
        getPlan: api.getPlan,
      },
    },
  }),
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
    name: "Morning blood pressure",
    metricType: "blood_pressure",
    metricLabel: "Blood pressure",
    unit: "mmHg",
    targetValue: 120,
    targetDirection: "below",
    targetLabel: "below the target",
    frequencyDays: 1,
    startedAt: "2026-01-01T08:00:00Z",
    endedAt: null,
    notes: null,
    createdAt: "2026-01-01T08:00:00Z",
    ...overrides,
  }
}

function measurement(overrides: Record<string, unknown> = {}) {
  return {
    id: "measurement-1",
    version: 1,
    patientId: "patient",
    planId: "plan-1",
    metricType: "blood_pressure",
    metricLabel: "Blood pressure",
    unit: "mmHg",
    value: 128,
    measuredAt: "2026-01-10T08:00:00Z",
    source: "manual",
    notes: null,
    createdAt: "2026-01-10T08:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

it("lists the patient's own tracking plans", async () => {
  api.listPlans.mockResolvedValue(page([plan()]))

  render(await MonitoringPlanList({ page: 1 }))

  expect(api.listPlans).toHaveBeenCalledWith({
    page: 1,
    perPage: 20,
    metricType: undefined,
  })
  expect(screen.getByText("Morning blood pressure")).toBeTruthy()
  expect(screen.getByText("Blood pressure")).toBeTruthy()
  expect(screen.getByText("Target 120 mmHg below the target.")).toBeTruthy()
})

it("asks for one metric only when asked", async () => {
  api.listPlans.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 1, metricType: "weight" }))

  expect(api.listPlans).toHaveBeenCalledWith({
    page: 1,
    perPage: 20,
    metricType: "weight",
  })
})

it("says there is nothing tracked yet", async () => {
  api.listPlans.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 1 }))

  expect(screen.getByText("Nothing tracked yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.listPlans.mockResolvedValue(page([]))

  render(await MonitoringPlanList({ page: 4 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load of the plans", async () => {
  api.listPlans.mockRejectedValue(new Error("unavailable"))

  render(await MonitoringPlanList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your health tracking could not be loaded")).toBeTruthy()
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

  render(await MeasurementList({ page: 1, target: 120, targetDirection: "below" }))

  expect(screen.getByText("Above the target")).toBeTruthy()
})

it("says when a reading is on target", async () => {
  api.listMeasurements.mockResolvedValue(page([measurement({ value: 110 })]))

  render(await MeasurementList({ page: 1, target: 120, targetDirection: "below" }))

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
  api.getPlan.mockResolvedValue({
    plan: plan(),
    measurements: [measurement()],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(api.getPlan).toHaveBeenCalledWith("plan-1")
  expect(screen.getByText("Morning blood pressure")).toBeTruthy()
  expect(screen.getByText("128 mmHg")).toBeTruthy()
})

it("says a plan has no readings yet", async () => {
  api.getPlan.mockResolvedValue({
    plan: plan(),
    measurements: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(screen.getByText("No readings yet")).toBeTruthy()
})

it("reports a failed load of one plan", async () => {
  api.getPlan.mockRejectedValue(new Error("unavailable"))

  render(await MonitoringPlanDetail({ id: "plan-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("This tracking plan could not be loaded")
  ).toBeTruthy()
})
