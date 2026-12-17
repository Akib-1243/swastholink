import type { Dispute } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/disputes"

type DisputeFilters = { workspaceId?: string; status?: string }

/**
 * The disputes raised about a complaint, an invoice or a payment.
 *
 * A dispute is decided once, either in favour of the person who raised it or
 * against them, and the decision is kept.
 */
export function createGovernanceDisputesEndpoints(transport: Transport) {
  return {
    ...createResourceReader<Dispute, DisputeFilters>(transport, BASE_PATH),

    create(body: {
      workspaceId: string
      complaintId?: string | null
      invoiceId?: string | null
      paymentId?: string | null
      details: string
    }): Promise<Dispute> {
      return transport.post<Dispute>(BASE_PATH, { body })
    },

    /** The dispute is taken up for review. */
    review: (id: string, version: number) =>
      transport.post<Dispute>(`${resourcePath(BASE_PATH, id)}/review`, {
        body: { version },
      }),

    /** The claim stands and the dispute is settled. */
    resolve: (id: string, version: number, resolution: string) =>
      transport.post<Dispute>(`${resourcePath(BASE_PATH, id)}/resolve`, {
        body: { version, resolution },
      }),

    /** The claim does not stand and the dispute is rejected. */
    reject: (id: string, version: number) =>
      transport.post<Dispute>(`${resourcePath(BASE_PATH, id)}/reject`, {
        body: { version },
      }),
  }
}
