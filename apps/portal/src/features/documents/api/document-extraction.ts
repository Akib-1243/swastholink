import { apiClient } from "@/lib/api/client"

export const latestDocumentExtraction = (id: string) =>
  apiClient.sharedServices.documents.latestExtraction(id)

export const startDocumentExtraction = (id: string) =>
  apiClient.sharedServices.documents.startExtraction(id)

export function reviewDocumentExtraction(
  input: Parameters<
    typeof apiClient.sharedServices.documents.reviewExtraction
  >[0]
) {
  return apiClient.sharedServices.documents.reviewExtraction(input)
}

export async function getDocumentPreview(id: string, signal: AbortSignal) {
  const response = await fetch(
    "/api/v1/documents/" + encodeURIComponent(id) + "/download",
    {
      credentials: "same-origin",
      redirect: "error",
      cache: "no-store",
      signal,
    }
  )
  const type = response.headers.get("Content-Type")
  if (!response.ok || (type !== "image/jpeg" && type !== "image/png")) {
    throw new Error("Image preview unavailable.")
  }

  return response.blob()
}
