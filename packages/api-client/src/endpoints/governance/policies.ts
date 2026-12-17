import type { GovernancePolicy } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/policies"

type PolicyFilters = { workspaceId?: string; status?: string }

/**
 * The policies of the platform and of the workspaces.
 *
 * A policy is written as a draft, approved once, and then retired. A retired
 * policy is kept, because the record of what was in force when matters.
 */
export function createGovernancePoliciesEndpoints(transport: Transport) {
  const step = (id: string, name: "approve" | "retire", version: number) =>
    transport.post<GovernancePolicy>(
      `${resourcePath(BASE_PATH, id)}/${name}`,
      { body: { version } }
    )

  return {
    ...createResourceReader<GovernancePolicy, PolicyFilters>(
      transport,
      BASE_PATH
    ),

    create(body: {
      workspaceId?: string | null
      policyKey: string
      release: string
      title: string
      documentId?: string | null
      effectiveFrom?: string | null
      reviewOn?: string | null
    }): Promise<GovernancePolicy> {
      return transport.post<GovernancePolicy>(BASE_PATH, { body })
    },

    /** Only a draft may be edited. */
    update(
      id: string,
      version: number,
      changes: {
        title?: string
        documentId?: string | null
        effectiveFrom?: string | null
        reviewOn?: string | null
      }
    ): Promise<GovernancePolicy> {
      return transport.patch<GovernancePolicy>(resourcePath(BASE_PATH, id), {
        body: { version, ...changes },
      })
    },

    /** The policy is approved and comes into force. */
    approve: (id: string, version: number) => step(id, "approve", version),
    /** The policy is no longer in force, but the record of it is kept. */
    retire: (id: string, version: number) => step(id, "retire", version),
  }
}
