import type { AiTask } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/intelligence/assisted-tasks"

/**
 * The tasks the assistant proposes for a person to do.
 *
 * The person the task is assigned to accepts it and finishes it. A task that
 * will not be done is rejected by a manager of the workspace.
 */
export function createIntelligenceAssistedTasksEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "accept" | "reject" | "complete",
    version: number
  ) =>
    transport.post<AiTask>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    /** The person the task is assigned to takes it on. */
    accept: (id: string, version: number) => step(id, "accept", version),
    /** The task will not be done. */
    reject: (id: string, version: number) => step(id, "reject", version),
    /** The task is finished. */
    complete: (id: string, version: number) => step(id, "complete", version),
  }
}
