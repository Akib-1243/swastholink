import type { RiskRegister } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/risk-management"

type RiskFilters = { workspaceId?: string; status?: string }

/**
 * The risks a workspace has registered.
 *
 * A risk is accepted when the workspace agrees it is real, reduced when the
 * treatment has brought it down, and closed when it no longer stands.
 */
export function createGovernanceRiskManagementEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "accept" | "reduce" | "close",
    version: number
  ) =>
    transport.post<RiskRegister>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<RiskRegister, RiskFilters>(transport, BASE_PATH),

    create(body: {
      workspaceId?: string | null
      title: string
      description: string
      likelihood: number
      impact: number
      ownerId: string
      treatment?: string | null
      reviewOn?: string | null
    }): Promise<RiskRegister> {
      return transport.post<RiskRegister>(BASE_PATH, { body })
    },

    /** The workspace agrees the risk is a real one. */
    accept: (id: string, version: number) => step(id, "accept", version),
    /** The treatment has brought the risk down. */
    reduce: (id: string, version: number) => step(id, "reduce", version),
    /** The risk no longer stands. */
    close: (id: string, version: number) => step(id, "close", version),
  }
}
