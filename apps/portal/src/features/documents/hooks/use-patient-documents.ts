import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import type { DocumentFilters } from "@swastholink/contracts"
import {
  archivePatientDocument,
  getPatientDocument,
  listPatientDocuments,
} from "../api/patient-documents"

export function usePatientDocuments(filters: DocumentFilters) {
  return useQuery({
    queryKey: ["patient-documents", filters],
    queryFn: () => listPatientDocuments(filters),
    retry: false,
  })
}

export function usePatientDocument(id: string) {
  return useQuery({
    queryKey: ["patient-document", id],
    queryFn: () => getPatientDocument(id),
    retry: false,
  })
}

export function useArchiveDocument(id: string) {
  const client = useQueryClient()

  return useMutation({
    mutationFn: (version: number) => archivePatientDocument(id, version),
    onSuccess: (document) => {
      client.setQueryData(["patient-document", id], document)
      return client.invalidateQueries({ queryKey: ["patient-documents"] })
    },
  })
}
