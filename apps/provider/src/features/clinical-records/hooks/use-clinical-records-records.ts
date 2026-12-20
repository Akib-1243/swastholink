"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { clinicalRecordsApi } from "../api/clinical-records-api"
import type { ClinicalPage, ClinicalRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface ClinicalMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "clinical-records"] as const

function asPage(result: ClinicalPage | readonly ClinicalRow[]): ClinicalPage {
  return Array.isArray(result) ? { data: result } : (result as ClinicalPage)
}

/** One page of clinical records records for a resource. */
export function useClinicalList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await clinicalRecordsApi.list(resource, query)),
  })
}

/** One clinical records record by id. */
export function useClinicalRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => clinicalRecordsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the clinical records lists refresh afterwards. */
export function useClinicalCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      clinicalRecordsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the clinical records lists refresh afterwards. */
export function useClinicalAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ClinicalMutation) =>
      clinicalRecordsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
