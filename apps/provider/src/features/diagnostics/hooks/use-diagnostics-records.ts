"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { diagnosticsApi } from "../api/diagnostics-api"
import type { DiagnosticsPage, DiagnosticsRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface DiagnosticsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "diagnostics"] as const

function asPage(
  result: DiagnosticsPage | readonly DiagnosticsRow[]
): DiagnosticsPage {
  return Array.isArray(result) ? { data: result } : (result as DiagnosticsPage)
}

/** One page of diagnostics records for a resource. */
export function useDiagnosticsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await diagnosticsApi.list(resource, query)),
  })
}

/** One diagnostics record by id. */
export function useDiagnosticsRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => diagnosticsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the diagnostics lists refresh afterwards. */
export function useDiagnosticsCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      diagnosticsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the diagnostics lists refresh afterwards. */
export function useDiagnosticsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: DiagnosticsMutation) =>
      diagnosticsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
