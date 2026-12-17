import { apiClient } from "@/lib/api/client"
import type { PatientProfileUpdate } from "../schemas/patient-profile-update"

export function updatePatientProfile(
  input: PatientProfileUpdate & { id: string; version: number }
) {
  const { id, ...data } = input
  return apiClient.healthcareNetwork.patients.update(id, data)
}
