"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { providersApi } from "../api/providers-api"
import type { ProvidersPage, ProvidersRow } from "../types/providers-records"

type Query = Record<string, string | number | undefined>

export interface ProvidersMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "providers"] as const

function asPage(
  result: ProvidersPage | readonly ProvidersRow[]
): ProvidersPage {
  return Array.isArray(result) ? { data: result } : (result as ProvidersPage)
}

/** One page of providers records for a resource. */
export function useProvidersList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await providersApi.list(resource, query)),
  })
}

/** One providers record by id. */
export function useProvidersRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => providersApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the providers lists refresh afterwards. */
export function useProvidersAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ProvidersMutation) =>
      providersApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
