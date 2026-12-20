import type { HealthGraph } from "@swastholink/contracts"
import { describe, expect, it, vi } from "vitest"
import {
  buildHealthGraphHref,
  graphEdgeLabels,
  graphNodeLabel,
  graphNodeLinks,
  graphNodeTypeLabel,
} from "@/features/health-graph"

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({}),
}))
vi.mock("@/lib/clinical/patient-context", () => ({
  getOwnPatientId: async () => "patient",
}))

const graph: HealthGraph = {
  nodes: [
    {
      id: "record-1",
      type: "diagnosis",
      label: "Type 2 diabetes",
      eventAt: null,
    },
    { id: "patient", type: "patient", label: "Rahim Uddin", eventAt: null },
    {
      id: "workspace-1",
      type: "workspace",
      label: "City Clinic",
      eventAt: null,
    },
    { id: "record-2", type: "observation", label: null, eventAt: null },
  ],
  edges: [
    { from: "record-1", to: "patient", type: "record_of" },
    { from: "record-1", to: "workspace-1", type: "recorded_at" },
    { from: "record-2", to: "record-1", type: "part_of_report" },
  ],
  meta: { page: 1, perPage: 20, total: 4 },
}

describe("buildHealthGraphHref", () => {
  it("builds URLs omitting page 1 and empty filters", () => {
    expect(buildHealthGraphHref({})).toBe("/health/graph")
    expect(buildHealthGraphHref({ page: 1 })).toBe("/health/graph")
    expect(buildHealthGraphHref({ recordKind: "diagnosis" })).toBe(
      "/health/graph?recordKind=diagnosis"
    )
    expect(buildHealthGraphHref({ page: 2 })).toBe("/health/graph?page=2")
    expect(buildHealthGraphHref({ recordKind: "diagnosis", page: 3 })).toBe(
      "/health/graph?recordKind=diagnosis&page=3"
    )
  })
})

describe("graphNodeTypeLabel", () => {
  it("labels entities and record kinds, and falls back to a humanised type", () => {
    expect(graphNodeTypeLabel("patient")).toBe("Patient")
    expect(graphNodeTypeLabel("workspace")).toBe("Workspace")
    expect(graphNodeTypeLabel("professional")).toBe("Professional")
    expect(graphNodeTypeLabel("diagnosis")).toBe("Diagnosis")
    expect(graphNodeTypeLabel("diagnostic_report")).toBe("Diagnostic report")
    expect(graphNodeTypeLabel("some_other_kind")).toBe("some other kind")
  })
})

describe("graphNodeLabel", () => {
  it("uses the node's label, falling back to its kind when blank", () => {
    expect(graphNodeLabel(graph.nodes[0]!)).toBe("Type 2 diabetes")
    expect(graphNodeLabel(graph.nodes[3]!)).toBe("Observation")
  })
})

describe("graphNodeLinks", () => {
  it("lists links on both ends of every edge, pointing at the other node", () => {
    const rows = graphNodeLinks(graph)

    expect(rows.map((row) => row.node.id)).toEqual([
      "record-1",
      "patient",
      "workspace-1",
      "record-2",
    ])

    const record = rows[0]!
    expect(record.links).toEqual([
      {
        edgeLabel: "is a record of",
        direction: "to",
        node: graph.nodes[1],
      },
      {
        edgeLabel: "was recorded at",
        direction: "to",
        node: graph.nodes[2],
      },
      {
        edgeLabel: "is part of",
        direction: "from",
        node: graph.nodes[3],
      },
    ])

    const record2 = rows[3]!
    expect(record2.links).toEqual([
      {
        edgeLabel: "is part of",
        direction: "to",
        node: graph.nodes[0],
      },
    ])

    const patient = rows[1]!
    expect(patient.links).toEqual([
      {
        edgeLabel: "is a record of",
        direction: "from",
        node: graph.nodes[0],
      },
    ])
  })

  it("ignores links that point at a node outside the page", () => {
    const rows = graphNodeLinks({
      ...graph,
      edges: [{ from: "record-1", to: "missing", type: "record_of" }],
    })

    expect(rows[0]!.links).toEqual([])
  })
})

describe("graphEdgeLabels", () => {
  it("has a readable phrase for every edge type", () => {
    expect(graphEdgeLabels).toEqual({
      record_of: "is a record of",
      recorded_at: "was recorded at",
      recorded_by: "was recorded by",
      during_encounter: "happened during",
      part_of_report: "is part of",
    })
  })
})
