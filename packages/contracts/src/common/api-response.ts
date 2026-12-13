export interface ApiSuccessEnvelope<T> {
  readonly data: T
  readonly requestId?: string
}

export interface ProblemDetails {
  readonly type: string
  readonly title: string
  readonly status: number
  readonly detail?: string
  readonly instance?: string
  readonly request_id?: string
}

export interface HealthResponse {
  readonly status: "ok" | "unavailable"
}

export function isProblemDetails(value: unknown): value is ProblemDetails {
  if (typeof value !== "object" || value === null) {
    return false
  }
  const record = value as Record<string, unknown>
  return (
    typeof record.type === "string" &&
    typeof record.title === "string" &&
    typeof record.status === "number"
  )
}

export function parseHealthResponse(value: unknown): HealthResponse {
  if (typeof value !== "object" || value === null) {
    throw new Error("Invalid health response")
  }
  const status = (value as Record<string, unknown>).status
  if (status !== "ok" && status !== "unavailable") {
    throw new Error("Invalid health status")
  }
  return { status }
}
