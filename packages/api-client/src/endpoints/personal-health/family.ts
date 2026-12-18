import {
  assertIdentifier,
  clampPageSize,
  type AnswerRelationshipInvitation,
  type PagePaginationParams,
  type RelationshipStatus,
  type WithdrawRelationship,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const FAMILY_MEMBERS_PATH = "/api/v1/family-members"
const RELATIONSHIPS_PATH = "/api/v1/patient-relationships"

export function createPersonalHealthFamilyEndpoints(transport: Transport) {
  return {
    /** The patient's own family members and emergency contacts. */
    listMembers<T = unknown>(
      params: PagePaginationParams & { readonly emergency?: boolean } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(FAMILY_MEMBERS_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getMember<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${FAMILY_MEMBERS_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    createMember<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(FAMILY_MEMBERS_PATH, {
        ...options,
        body: payload,
      })
    },

    /** Withdraws a family member. The record is kept, so the history stays. */
    revokeMember<TResponse = unknown>(
      id: string,
      options: TransportRequestOptions<TResponse> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.post<TResponse>(
        `${FAMILY_MEMBERS_PATH}/${encodeURIComponent(safeId)}/revoke`,
        options
      )
    },

    /** The people the patient allows to act for them. */
    listRelationships<T = unknown>(
      params: PagePaginationParams & { readonly status?: RelationshipStatus } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(RELATIONSHIPS_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getRelationship<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${RELATIONSHIPS_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    createRelationship<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(RELATIONSHIPS_PATH, {
        ...options,
        body: payload,
      })
    },

    /**
     * Withdraws a relationship.
     *
     * The version is optional. A relationship recorded before the invitation
     * lifecycle existed is withdrawn without one, but a stale version is
     * refused the same way a stale answer is.
     */
    revokeRelationship<
      TResponse = unknown,
      TInput = WithdrawRelationship,
    >(
      id: string,
      payload: TInput = {} as TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.post<TResponse>(
        `${RELATIONSHIPS_PATH}/${encodeURIComponent(safeId)}/revoke`,
        { ...options, body: payload }
      )
    },

    /**
     * The named invitee accepts the invitation.
     *
     * The invitation id is the credential. The signed-in account must be the
     * one named on the invitation and must have a verified email address.
     * Accepting records the relationship and grants no access, no authority
     * and no consent.
     */
    acceptRelationshipInvitation<
      TResponse = unknown,
      TInput = AnswerRelationshipInvitation,
    >(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.post<TResponse>(
        `${RELATIONSHIPS_PATH}/${encodeURIComponent(safeId)}/accept`,
        { ...options, body: payload }
      )
    },

    /** The named invitee declines the invitation. */
    declineRelationshipInvitation<
      TResponse = unknown,
      TInput = AnswerRelationshipInvitation,
    >(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.post<TResponse>(
        `${RELATIONSHIPS_PATH}/${encodeURIComponent(safeId)}/decline`,
        { ...options, body: payload }
      )
    },
  }
}
