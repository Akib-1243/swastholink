"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { documentsApi } from "../api/documents-api"
import type { DocumentsPage, DocumentsRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface DocumentsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "documents"] as const

function asPage(
  result: DocumentsPage | readonly DocumentsRow[]
): DocumentsPage {
  return Array.isArray(result) ? { data: result } : (result as DocumentsPage)
}

/** One page of documents records for a resource. */
export function useDocumentsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await documentsApi.list(resource, query)),
  })
}

/** One documents record by id. */
export function useDocumentsRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => documentsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the documents lists refresh afterwards. */
export function useDocumentsCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      documentsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the documents lists refresh afterwards. */
export function useDocumentsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: DocumentsMutation) =>
      documentsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
