import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ModerationStatus,
  OffsetPage,
  PagePaginationParams,
  Review,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"

const BASE_PATH = "/api/v1/healthcare-access/reviews"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

function reportPath(reportId: string, step: "uphold" | "dismiss"): string {
  return `${BASE_PATH}/reports/${encodeURIComponent(
    assertIdentifier(reportId)
  )}/${step}`
}

/**
 * The reviews the signed-in account may read, and the reports about them.
 *
 * The provider that gave the service decides a report: upholding it takes the
 * review down, dismissing it leaves the review as it was. Every change names
 * the version the caller read.
 */
export function createHealthcareReviewsEndpoints(transport: Transport) {
  return {
    list<TResult = OffsetPage<Review>>(
      params?: PagePaginationParams & { moderationStatus?: ModerationStatus },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = Review>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    /** The report is upheld, so the review it is about is taken down. */
    uphold: (reportId: string, version: number) =>
      transport.post<Review>(reportPath(reportId, "uphold"), {
        body: { version },
      }),
    /** The report is dismissed, so the review stands. */
    dismiss: (reportId: string, version: number) =>
      transport.post<Review>(reportPath(reportId, "dismiss"), {
        body: { version },
      }),
    /** The patient reviews a completed visit; it waits for moderation. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
    /** Reports a published review for the provider or the platform to decide. */
    report: <T = unknown>(
      id: string,
      body: { reasonCode: string; details?: string }
    ) => transport.post<T>(`${path(id)}/report`, { body }),
  }
}
