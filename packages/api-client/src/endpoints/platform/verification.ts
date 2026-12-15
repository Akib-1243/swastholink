import { clampPageSize } from "@swastholink/contracts"
import type {
  AccountVerificationRequest,
  OffsetPage,
  VerificationApprovalReason,
  VerificationRejectionReason,
} from "@swastholink/contracts"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"
import type { EnrollProfessionalPayload } from "./identity"

export interface VerificationFilters {
  readonly status?: "submitted" | "approved" | "rejected"
  readonly subjectType?: "professional" | "organization"
}

export function createPlatformVerificationEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    list(
      page = 1,
      perPage = 20,
      filters: VerificationFilters = {}
    ): Promise<OffsetPage<AccountVerificationRequest>> {
      return transport.get<OffsetPage<AccountVerificationRequest>>(
        "/api/v1/verification-requests",
        { query: { page, perPage: clampPageSize(perPage), ...filters } }
      )
    },

    getById(id: string): Promise<AccountVerificationRequest> {
      return transport.get<AccountVerificationRequest>(
        `/api/v1/verification-requests/${encodeURIComponent(id)}`
      )
    },

    submit(
      subjectType: "professional" | "organization",
      subjectId: string,
      credential?: EnrollProfessionalPayload["credential"],
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountVerificationRequest> {
      return csrf.withCsrf((token) =>
        transport.post<AccountVerificationRequest>(
          "/api/v1/verification-requests",
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: {
              subjectType,
              subjectId,
              ...(credential ? { credential } : {}),
            },
          }
        )
      )
    },

    approve(
      id: string,
      reasonCode?: VerificationApprovalReason,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountVerificationRequest> {
      return csrf.withCsrf((token) =>
        transport.post<AccountVerificationRequest>(
          `/api/v1/verification-requests/${encodeURIComponent(id)}/approve`,
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: reasonCode ? { reasonCode } : {},
          }
        )
      )
    },

    reject(
      id: string,
      reasonCode: VerificationRejectionReason,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountVerificationRequest> {
      return csrf.withCsrf((token) =>
        transport.post<AccountVerificationRequest>(
          `/api/v1/verification-requests/${encodeURIComponent(id)}/reject`,
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: { reasonCode },
          }
        )
      )
    },
  }
}
