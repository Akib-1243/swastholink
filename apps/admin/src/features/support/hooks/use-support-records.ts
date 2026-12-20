"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { supportApi } from "../api/support-api"
import type { SupportPage, SupportRow } from "../types/support-records"

type Query = Record<string, string | number | undefined>

export interface SupportMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "support"] as const

function asPage(result: SupportPage | readonly SupportRow[]): SupportPage {
  return Array.isArray(result) ? { data: result } : (result as SupportPage)
}

/** One page of support records for a resource. */
export function useSupportList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await supportApi.list(resource, query)),
  })
}

/** One support record by id. */
export function useSupportRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => supportApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the support lists refresh afterwards. */
export function useSupportAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: SupportMutation) =>
      supportApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
