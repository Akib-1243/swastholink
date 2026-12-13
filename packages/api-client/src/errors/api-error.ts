import type { ProblemDetails } from "@swastholink/contracts"
import { statusToErrorCode, type ApiErrorCode } from "./error-codes"

export interface ApiErrorOptions {
  readonly status: number
  readonly code?: ApiErrorCode
  readonly message?: string
  readonly requestId?: string | null
  readonly problem?: ProblemDetails | null
  readonly cause?: unknown
}

export class ApiError extends Error {
  public readonly status: number
  public readonly code: ApiErrorCode
  public readonly requestId: string | null
  public readonly problem: ProblemDetails | null

  constructor(optionsOrStatus: ApiErrorOptions | number) {
    if (typeof optionsOrStatus === "number") {
      super(`API request failed (${optionsOrStatus})`)
      this.name = "ApiError"
      this.status = optionsOrStatus
      this.code = statusToErrorCode(optionsOrStatus)
      this.requestId = null
      this.problem = null
      return
    }

    const message =
      optionsOrStatus.message ??
      optionsOrStatus.problem?.title ??
      `API request failed (${optionsOrStatus.status})`
    super(
      message,
      optionsOrStatus.cause ? { cause: optionsOrStatus.cause } : undefined
    )
    this.name = "ApiError"
    this.status = optionsOrStatus.status
    this.code =
      optionsOrStatus.code ?? statusToErrorCode(optionsOrStatus.status)
    this.requestId =
      optionsOrStatus.requestId ?? optionsOrStatus.problem?.request_id ?? null
    this.problem = optionsOrStatus.problem ?? null
  }
}
