import { apiClient } from "@/lib/api/client"
import type { FamilyMember } from "@swastholink/contracts"

/** Withdraws a family member. The record is kept so the history stays. */
export function revokeFamilyMember(id: string): Promise<FamilyMember> {
  return apiClient.personalHealth.family.revokeMember<FamilyMember>(id)
}

/** Adds a family member to the signed-in patient's own list. */
export function createFamilyMember(payload: {
  displayName: string
  relationshipType: string
  phone?: string
  email?: string
  isEmergencyContact?: boolean
  isEmergencyPrimary?: boolean
  notes?: string
}): Promise<FamilyMember> {
  return apiClient.personalHealth.family.createMember<FamilyMember>(payload)
}
