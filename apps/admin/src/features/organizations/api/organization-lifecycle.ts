import { adminRequests } from "@/lib/api/requests"
import type {
  LifecycleAction,
  OrganizationStanding,
} from "../types/organization-lifecycle"

const path = (id: string) =>
  `/api/v1/platform/organizations/${encodeURIComponent(id)}`

export function getOrganizationStanding(id: string) {
  return adminRequests.get<OrganizationStanding>(path(id))
}

export function changeOrganizationStanding(
  id: string,
  action: LifecycleAction,
  reasonCode: string
) {
  return adminRequests.request<OrganizationStanding>(
    "POST",
    `${path(id)}/${action}`,
    { body: { reasonCode } }
  )
}
