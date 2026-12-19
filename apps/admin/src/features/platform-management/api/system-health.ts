import { adminRequests } from "@/lib/api/requests"

export interface HealthReport {
  readonly status?: string
  readonly [key: string]: unknown
}

/** The API's own health probe. */
export function getHealth() {
  return adminRequests.get<HealthReport>("/api/v1/health")
}

/** The API's readiness probe: dependencies reachable. */
export function getReady() {
  return adminRequests.get<HealthReport>("/api/v1/health/ready")
}
