import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  getDocumentPreview,
  latestDocumentExtraction,
  reviewDocumentExtraction,
  startDocumentExtraction,
} from "../api/document-extraction"

export function useDocumentExtraction(id: string) {
  const client = useQueryClient()
  const queryKey = ["document-extraction", id]
  const latest = useQuery({
    queryKey,
    queryFn: () => latestDocumentExtraction(id),
    retry: false,
  })
  const start = useMutation({
    mutationFn: () => startDocumentExtraction(id),
    onSuccess: (data) => client.setQueryData(queryKey, data),
  })
  const review = useMutation({
    mutationFn: reviewDocumentExtraction,
    onSuccess: (data) => client.setQueryData(queryKey, data),
  })

  return { latest, start, review }
}

export function useDocumentPreview(id: string) {
  return useQuery({
    queryKey: ["document-preview", id],
    queryFn: ({ signal }) => getDocumentPreview(id, signal),
    gcTime: 0,
    retry: false,
  })
}
