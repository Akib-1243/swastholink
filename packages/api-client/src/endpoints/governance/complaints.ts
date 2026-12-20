import type { Complaint } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/complaints"

type ComplaintFilters = { workspaceId?: string; status?: string }

/**
 * The complaints made against a workspace.
 *
 * A complaint is reviewed, answered when the person who made it has been told
 * what was done, and closed when the matter is settled.
 */
export function createGovernanceComplaintsEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "review" | "answer" | "close",
    version: number
  ) =>
    transport.post<Complaint>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<Complaint, ComplaintFilters>(transport, BASE_PATH),

    create(body: {
      workspaceId?: string | null
      patientId?: string | null
      complaintNumber: string
      category: string
      body: string
    }): Promise<Complaint> {
      return transport.post<Complaint>(BASE_PATH, { body })
    },

    /** The complaint is taken up for review. */
    review: (id: string, version: number) => step(id, "review", version),
    /** The person who made the complaint is told what was done. */
    answer: (id: string, version: number) => step(id, "answer", version),
    /** The matter is settled and the complaint is closed. */
    close: (id: string, version: number) => step(id, "close", version),
  }
}
