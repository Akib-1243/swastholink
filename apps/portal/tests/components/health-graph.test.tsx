import type { HealthGraph } from "@swastholink/contracts"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, describe, expect, it, vi } from "vitest"
import { HealthGraphFilters, HealthGraphList } from "@/features/health-graph"

const api = vi.hoisted(() => ({ get: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    personalHealth: { graph: { get: api.get } },
  }),
}))
vi.mock("@/lib/clinical/patient-context", () => ({
  getOwnPatientId: async () => "patient",
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function graph(overrides: Partial<HealthGraph> = {}): HealthGraph {
  return {
    nodes: [
      {
        id: "record-1",
        type: "diagnosis",
        label: "Type 2 diabetes",
        eventAt: "2026-03-09T09:00:00Z",
      },
      { id: "patient", type: "patient", label: "Rahim Uddin", eventAt: null },
      {
        id: "workspace-1",
        type: "workspace",
        label: "City Clinic",
        eventAt: null,
      },
    ],
    edges: [
      { from: "record-1", to: "patient", type: "record_of" },
      { from: "record-1", to: "workspace-1", type: "recorded_at" },
    ],
    meta: { page: 1, perPage: 20, total: 3 },
    ...overrides,
  }
}

it("reads the signed-in patient's own health graph", async () => {
  api.get.mockResolvedValue(graph())

  render(await HealthGraphList({ page: 1 }))

  expect(api.get).toHaveBeenCalledWith("patient", {
    page: 1,
    perPage: 20,
    recordKind: undefined,
  })
  expect(screen.getAllByText("Type 2 diabetes").length).toBeGreaterThan(0)
  expect(screen.getAllByText("Diagnosis").length).toBeGreaterThan(0)
  expect(screen.getByText("9 Mar 2026")).toBeTruthy()
  expect(screen.getAllByText("Rahim Uddin").length).toBeGreaterThan(0)
  expect(screen.getAllByText("Patient").length).toBeGreaterThan(0)
  expect(screen.getAllByText("City Clinic").length).toBeGreaterThan(0)
})

it("passes the chosen record kind to the server", async () => {
  api.get.mockResolvedValue(graph())

  render(await HealthGraphList({ recordKind: "diagnosis", page: 1 }))

  expect(api.get).toHaveBeenCalledWith("patient", {
    page: 1,
    perPage: 20,
    recordKind: "diagnosis",
  })
})

it("reads a link out loud from both the node and the other end", async () => {
  api.get.mockResolvedValue(graph())

  render(await HealthGraphList({ page: 1 }))

  expect(screen.getAllByText(/is a record of/).length).toBe(2)
  expect(screen.getAllByText(/was recorded at/).length).toBe(2)
  expect(screen.getAllByText(/Rahim Uddin/).length).toBeGreaterThan(0)
})

it("counts the nodes and links on the page", async () => {
  api.get.mockResolvedValue(graph())

  render(await HealthGraphList({ page: 1 }))

  expect(
    screen.getByText("3 nodes and 2 links on this page. 3 in total.")
  ).toBeTruthy()
})

it("says when the health graph is empty", async () => {
  api.get.mockResolvedValue(
    graph({ nodes: [], edges: [], meta: { page: 1, perPage: 20, total: 0 } })
  )

  render(await HealthGraphList({ page: 1 }))

  expect(screen.getByText("Your health graph is empty")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.get.mockResolvedValue(
    graph({ nodes: [], edges: [], meta: { page: 4, perPage: 20, total: 0 } })
  )

  render(await HealthGraphList({ recordKind: "diagnosis", page: 4 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health/graph?recordKind=diagnosis")
})

it("reports a failed load of the health graph", async () => {
  api.get.mockRejectedValue(new Error("unavailable"))

  render(await HealthGraphList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your health graph could not be loaded")).toBeTruthy()
})

it("pages through the health graph", async () => {
  api.get.mockResolvedValue(
    graph({ meta: { page: 1, perPage: 20, total: 40 } })
  )

  render(await HealthGraphList({ recordKind: "diagnosis", page: 1 }))

  expect(screen.getByText("Page 1 of 2")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Go to next page" }).getAttribute("href")
  ).toBe("/health/graph?recordKind=diagnosis&page=2")
  expect(screen.queryByRole("link", { name: "Go to previous page" })).toBeNull()
})

it("links back to the previous page from a later page", async () => {
  api.get.mockResolvedValue(
    graph({ meta: { page: 2, perPage: 20, total: 40 } })
  )

  render(await HealthGraphList({ page: 2 }))

  expect(
    screen
      .getByRole("link", { name: "Go to previous page" })
      .getAttribute("href")
  ).toBe("/health/graph")
  expect(screen.queryByRole("link", { name: "Go to next page" })).toBeNull()
})

describe("HealthGraphFilters", () => {
  it("renders a filter link for everything and every record kind", () => {
    render(<HealthGraphFilters activeKind="diagnosis" />)

    const allLink = screen.getByRole("link", { name: "Everything" })
    expect(allLink.getAttribute("href")).toBe("/health/graph")
    expect(allLink.getAttribute("aria-current")).toBeNull()

    const diagnosisLink = screen.getByRole("link", { name: "Diagnosis" })
    expect(diagnosisLink.getAttribute("href")).toBe(
      "/health/graph?recordKind=diagnosis"
    )
    expect(diagnosisLink.getAttribute("aria-current")).toBe("page")
  })

  it("marks everything as current when no kind is selected", () => {
    render(<HealthGraphFilters />)

    expect(
      screen
        .getByRole("link", { name: "Everything" })
        .getAttribute("aria-current")
    ).toBe("page")
  })
})
