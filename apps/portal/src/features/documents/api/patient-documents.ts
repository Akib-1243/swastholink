import { ApiError } from "@swastholink/api-client"
import type { DocumentFilters } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function listPatientDocuments(filters: DocumentFilters) {
  return apiClient.sharedServices.documents.listOwned(filters)
}

export async function getPatientDocument(id: string) {
  try {
    return await apiClient.sharedServices.documents.getOwned(id)
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) {
      throw new Error("Document unavailable.", { cause: error })
    }
    throw new Error("The document could not be loaded.", { cause: error })
  }
}

export async function archivePatientDocument(id: string, version: number) {
  try {
    return await apiClient.sharedServices.documents.archive(id, version)
  } catch (error) {
    if (error instanceof ApiError && error.status === 409) {
      throw new Error(
        "The document changed. Refresh the details before trying again.",
        { cause: error }
      )
    }

    throw new Error("The document could not be archived. Try again.", {
      cause: error,
    })
  }
}
