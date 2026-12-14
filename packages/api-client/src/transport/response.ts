import { isProblemDetails } from "@swastholink/contracts"
import { ApiError } from "../errors/api-error"

export type ResponseValidator<T> = (payload: unknown) => T

export async function parseTransportResponse<T>(
  response: Response,
  validate?: ResponseValidator<T>
): Promise<T> {
  const headerRequestId = response.headers.get("x-request-id")

  if (!response.ok) {
    let payload: unknown = null
    const contentType = response.headers.get("content-type") ?? ""
    if (
      contentType.includes("application/json") ||
      contentType.includes("application/problem+json")
    ) {
      try {
        payload = await response.json()
      } catch {
        payload = null
      }
    }

    const problem = isProblemDetails(payload) ? payload : null
    const record =
      typeof payload === "object" && payload !== null && !Array.isArray(payload)
        ? (payload as Record<string, unknown>)
        : null
    const detail =
      typeof record?.detail === "string"
        ? record.detail
        : typeof record?.message === "string"
          ? record.message
          : null
    const rawErrors =
      typeof record?.errors === "object" &&
      record.errors !== null &&
      !Array.isArray(record.errors)
        ? (record.errors as Record<string, unknown>)
        : null
    const fieldErrors: Record<string, readonly string[]> | null = rawErrors
      ? Object.fromEntries(
          Object.entries(rawErrors).map(([field, messages]) => [
            field,
            Array.isArray(messages)
              ? messages.filter((m): m is string => typeof m === "string")
              : typeof messages === "string"
                ? [messages]
                : [],
          ])
        )
      : null

    throw new ApiError({
      status: response.status,
      detail,
      fieldErrors,
      requestId: problem?.request_id ?? headerRequestId,
      problem,
    })
  }

  if (response.status === 204) {
    return (validate ? validate(undefined) : undefined) as T
  }

  let data: unknown
  try {
    data = await response.json()
  } catch (cause) {
    throw new ApiError({
      status: response.status,
      code: "INVALID_RESPONSE",
      message: "Expected JSON response from API",
      requestId: headerRequestId,
      cause,
    })
  }

  if (!validate) {
    return data as T
  }

  try {
    return validate(data)
  } catch (cause) {
    throw new ApiError({
      status: response.status,
      code: "INVALID_RESPONSE",
      message:
        cause instanceof Error
          ? cause.message
          : "Response failed contract validation",
      requestId: headerRequestId,
      cause,
    })
  }
}
