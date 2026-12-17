import "server-only"
import { createServerApiClient } from "@/lib/api/server"

export async function getPatientPhoto(patientId: string, workspaceId: string) {
  const api = await createServerApiClient()
  const photo = await api.healthcareNetwork.patients.getPhoto(
    patientId,
    workspaceId
  )
  return photo.jpegBase64
}
