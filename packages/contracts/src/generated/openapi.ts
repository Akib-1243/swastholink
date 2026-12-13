import type { HealthResponse, ProblemDetails } from "../common/api-response"
import type { DiscoveryResponse } from "../types/discovery"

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
  readonly "/api/v1/demo/discovery": {
    readonly get: {
      readonly response: DiscoveryResponse
      readonly error: ProblemDetails
    }
  }
}
