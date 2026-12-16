import { ApiError } from "@swastholink/api-client"
import { apiClient } from "@/lib/api/client"

export async function uploadDocument(file: File, title: string, key: string) {
  try {
    return await apiClient.sharedServices.documents.upload(file, title, key)
  } catch (error) {
    throw new Error(failureMessage(error), { cause: error })
  }
}

function failureMessage(error: unknown): string {
  if (error instanceof ApiError) {
    switch (error.status) {
      case 401:
      case 419:
        return "Your session expired. Sign in again before uploading."
      case 403:
        return "An active patient profile is required to upload documents."
      case 409:
        return "This upload conflicts with an earlier request. Re-select the file to start a new upload."
      case 413:
        return "The file is too large for the server."
      case 422:
        return (
          error.fieldErrors?.file?.[0] ??
          error.fieldErrors?.title?.[0] ??
          "Check your file and title."
        )
      case 429:
        return "Too many requests. Wait a moment and try again."
      case 503:
        return "Private storage is temporarily unavailable. Re-select the file when you are ready to start another upload."
    }
  }

  return "The upload could not be confirmed. Try again with the same file and title."
}
