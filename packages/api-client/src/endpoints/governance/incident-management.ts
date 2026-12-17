import type { Incident } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/incident-management"

type IncidentFilters = { workspaceId?: string; status?: string }

/**
 * The incidents of a workspace.
 *
 * An incident is contained when the harm has been stopped, and closed when the
 * matter has been settled.
 */
export function createGovernanceIncidentManagementEndpoints(transport: Transport) {
  const step = (id: string, name: "contain" | "close", version: number) =>
    transport.post<Incident>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<Incident, IncidentFilters>(transport, BASE_PATH),

    create(body: {
      workspaceId?: string | null
      incidentNumber: string
      category: string
      severity: string
      title: string
      details: string
      occurredAt: string
      detectedAt: string
    }): Promise<Incident> {
      return transport.post<Incident>(BASE_PATH, { body })
    },

    /** The harm has been stopped. */
    contain: (id: string, version: number) => step(id, "contain", version),
    /** The matter has been settled. */
    close: (id: string, version: number) => step(id, "close", version),
  }
}
