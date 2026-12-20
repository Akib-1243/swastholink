import type { ClinicalRecordKind, HealthGraph } from "@swastholink/contracts"
import { routes } from "@/config/routes"
import { timelineKindLabels } from "@/features/health-timeline"

export const GRAPH_PER_PAGE = 20

type GraphNode = HealthGraph["nodes"][number]
type GraphEdge = HealthGraph["edges"][number]

/** How a link reads in a sentence. */
export const graphEdgeLabels = {
  record_of: "is a record of",
  recorded_at: "was recorded at",
  recorded_by: "was recorded by",
  during_encounter: "happened during",
  part_of_report: "is part of",
} as const satisfies Readonly<Record<GraphEdge["type"], string>>

/** The people and places a node can point at; everything else is a record kind. */
const graphEntityTypeLabels = {
  patient: "Patient",
  workspace: "Workspace",
  professional: "Professional",
} as const

export function graphNodeTypeLabel(type: string): string {
  if (type in graphEntityTypeLabels) {
    return graphEntityTypeLabels[type as keyof typeof graphEntityTypeLabels]
  }
  if (type in timelineKindLabels) {
    return timelineKindLabels[type as ClinicalRecordKind]
  }
  return type.replaceAll("_", " ")
}

/** The text on a node: its label, or its kind when the server sent none. */
export function graphNodeLabel(node: GraphNode): string {
  if (node.label && node.label.trim() !== "") {
    return node.label
  }
  return graphNodeTypeLabel(node.type)
}

/** One node shown with the other nodes it is linked to and how. */
export interface GraphLink {
  readonly edgeLabel: string
  readonly direction: "from" | "to"
  readonly node: GraphNode
}

/** Every node in the page, each with its links, in a stable order. */
export function graphNodeLinks(
  graph: HealthGraph
): readonly {
  readonly node: GraphNode
  readonly links: readonly GraphLink[]
}[] {
  const byId = new Map(graph.nodes.map((node) => [node.id, node]))

  return graph.nodes.map((node) => {
    const links: GraphLink[] = []
    for (const edge of graph.edges) {
      if (edge.from === node.id) {
        const other = byId.get(edge.to)
        if (other) {
          links.push({
            edgeLabel: graphEdgeLabels[edge.type],
            direction: "to",
            node: other,
          })
        }
      } else if (edge.to === node.id) {
        const other = byId.get(edge.from)
        if (other) {
          links.push({
            edgeLabel: graphEdgeLabels[edge.type],
            direction: "from",
            node: other,
          })
        }
      }
    }
    return { node, links }
  })
}

export function buildHealthGraphHref(params: {
  recordKind?: ClinicalRecordKind
  page?: number
}): string {
  const search = new URLSearchParams()
  if (params.recordKind) {
    search.set("recordKind", params.recordKind)
  }
  if (params.page && params.page > 1) {
    search.set("page", String(params.page))
  }
  const query = search.toString()
  return query ? `${routes.health.graph}?${query}` : routes.health.graph
}
