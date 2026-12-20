"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { careApi } from "../api/care-api"
import type { CarePage, CareRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface CareMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "care"] as const

function asPage(result: CarePage | readonly CareRow[]): CarePage {
  return Array.isArray(result) ? { data: result } : (result as CarePage)
}

/** One page of care delivery records for a resource. */
export function useCareList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await careApi.list(resource, query)),
  })
}

/** One care delivery record by id. */
export function useCareRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => careApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the care delivery lists refresh afterwards. */
export function useCareCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      careApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the care delivery lists refresh afterwards. */
export function useCareAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: CareMutation) =>
      careApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
