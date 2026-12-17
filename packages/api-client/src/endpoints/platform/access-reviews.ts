import type { AccessReview, AccessReviewDecision } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/authorization/access-reviews"

export function createPlatformAccessReviewsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      AccessReview,
      {
        workspaceId?: string
        membershipId?: string
        decision?: AccessReviewDecision
      }
    >(transport, BASE_PATH),

    /** Records a recommendation; the membership does not change. */
    create(body: {
      membershipId: string
      decision: AccessReviewDecision
      comment?: string | null
    }): Promise<AccessReview> {
      return transport.post<AccessReview>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        decision?: AccessReviewDecision
        comment?: string | null
        version: number
      }
    ): Promise<AccessReview> {
      return transport.patch<AccessReview>(resourcePath(BASE_PATH, id), {
        body,
      })
    },
  }
}
