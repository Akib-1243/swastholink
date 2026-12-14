import type { HealthResponse, ProblemDetails } from "../common/api-response"

export interface OpenApiPaths {
  readonly "/api/health": {
    readonly get: {
      readonly response: HealthResponse
    }
  }
  readonly "/api/v1/health": {
    readonly get: {
      readonly response: HealthResponse
    }
  }
  readonly "/api/health/ai": {
    readonly get: {
      readonly response: HealthResponse
      readonly error: ProblemDetails
    }
  }
}
