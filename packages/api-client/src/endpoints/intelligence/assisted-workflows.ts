import type { AiWorkflow } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/intelligence/assisted-workflows"

/**
 * The workflows the assistant may follow.
 *
 * A workflow is drafted, approved once it may be used, and retired when it may
 * no longer be used. A retired workflow is kept, because the runs it produced
 * are part of the record.
 */
export function createIntelligenceAssistedWorkflowsEndpoints(
  transport: Transport
) {
  const step = (id: string, name: "approve" | "retire", version: number) =>
    transport.post<AiWorkflow>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    /** The workflow may now be used. */
    approve: (id: string, version: number) => step(id, "approve", version),
    /** The workflow may no longer be used, but the record of it is kept. */
    retire: (id: string, version: number) => step(id, "retire", version),
  }
}
