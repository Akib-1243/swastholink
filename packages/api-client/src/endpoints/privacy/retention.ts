import type { RetentionRule } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/privacy/data-retention"

export function createPrivacyRetentionEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      RetentionRule,
      {
        recordKind?: string
        jurisdiction?: string
        status?: RetentionRule["status"]
      }
    >(transport, BASE_PATH),

    /** Activating a draft retires the active rule it replaces. */
    review(
      id: string,
      body: { decision: "activate" | "retire"; version: number }
    ): Promise<RetentionRule> {
      return transport.post<RetentionRule>(
        `${resourcePath(BASE_PATH, id)}/review`,
        { body }
      )
    },
  }
}
