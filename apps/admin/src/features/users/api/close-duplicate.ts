import { apiClient } from "@/lib/api/client"

/** Closes the duplicate and keeps the other account. Nothing is copied. */
export function closeDuplicate(keptId: string, duplicateId: string) {
  return apiClient.platform.governance.reconcilePerson(keptId, duplicateId)
}
