import type {
  CorrectiveAction,
  QualityEvent,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/quality-management"

type EventFilters = { workspaceId?: string; status?: string }

/**
 * The quality events of a workspace, and the work they cause.
 *
 * An event is reviewed, then closed, which means the work it caused is done.
 * The work itself is completed, verified by someone other than its owner, or
 * cancelled when it turns out not to be needed.
 */
export function createGovernanceQualityManagementEndpoints(transport: Transport) {
  const actionPath = (actionId: string, name: string) =>
    `${BASE_PATH}/actions/${encodeURIComponent(actionId)}/${name}`

  const actionStep = (
    actionId: string,
    name: "complete" | "verify" | "cancel",
    version: number
  ) =>
    transport.post<CorrectiveAction>(actionPath(actionId, name), {
      body: { version },
    })

  return {
    ...createResourceReader<QualityEvent, EventFilters>(transport, BASE_PATH),

    create(body: {
      workspaceId: string
      category: string
      title: string
      details?: string | null
      occurredAt: string
    }): Promise<QualityEvent> {
      return transport.post<QualityEvent>(BASE_PATH, { body })
    },

    /** The event is taken up for review. */
    review: (id: string, version: number) =>
      transport.post<QualityEvent>(
        `${resourcePath(BASE_PATH, id)}/review`,
        { body: { version } }
      ),

    /** The event is closed, which means the work it caused is done. */
    close: (id: string, version: number) =>
      transport.post<QualityEvent>(
        `${resourcePath(BASE_PATH, id)}/close`,
        { body: { version } }
      ),

    /** The work that answers this event is started. */
    createAction(
      id: string,
      body: {
        title: string
        ownerId: string
        dueOn: string
      }
    ): Promise<CorrectiveAction> {
      return transport.post<CorrectiveAction>(
        `${resourcePath(BASE_PATH, id)}/actions`,
        { body }
      )
    },

    /** The work is finished. */
    completeAction: (actionId: string, version: number) =>
      actionStep(actionId, "complete", version),
    /** Someone other than the owner checks the work. */
    verifyAction: (actionId: string, version: number) =>
      actionStep(actionId, "verify", version),
    /** The work is no longer needed. */
    cancelAction: (actionId: string, version: number) =>
      actionStep(actionId, "cancel", version),
  }
}
