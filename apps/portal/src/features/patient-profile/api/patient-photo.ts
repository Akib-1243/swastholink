import { apiClient } from "@/lib/api/client"

export function getPatientPhoto(id: string) {
  return apiClient.healthcareNetwork.patients.getPhoto(id)
}

export function savePatientPhoto(id: string, file: File | null) {
  const patients = apiClient.healthcareNetwork.patients
  return file ? patients.uploadPhoto(id, file) : patients.removePhoto(id)
}
