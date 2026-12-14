export type ApiErrorCode =
  | "BAD_REQUEST"
  | "UNAUTHORIZED"
  | "FORBIDDEN"
  | "NOT_FOUND"
  | "CONFLICT"
  | "CSRF_MISMATCH"
  | "UNPROCESSABLE_ENTITY"
  | "RATE_LIMITED"
  | "SERVER_ERROR"
  | "SERVICE_UNAVAILABLE"
  | "NETWORK_ERROR"
  | "TIMEOUT_ERROR"
  | "INVALID_RESPONSE"

export function statusToErrorCode(status: number): ApiErrorCode {
  switch (status) {
    case 400:
      return "BAD_REQUEST"
    case 401:
      return "UNAUTHORIZED"
    case 403:
      return "FORBIDDEN"
    case 404:
      return "NOT_FOUND"
    case 409:
      return "CONFLICT"
    case 419:
      return "CSRF_MISMATCH"
    case 422:
      return "UNPROCESSABLE_ENTITY"
    case 429:
      return "RATE_LIMITED"
    case 503:
      return "SERVICE_UNAVAILABLE"
    default:
      return status >= 500 ? "SERVER_ERROR" : "BAD_REQUEST"
  }
}
