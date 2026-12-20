"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { securityApi } from "../api/security-api"
import type { SecurityPage, SecurityRow } from "../types/security-records"

type Query = Record<string, string | number | undefined>

export interface SecurityMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "security"] as const

function asPage(result: SecurityPage | readonly SecurityRow[]): SecurityPage {
  return Array.isArray(result) ? { data: result } : (result as SecurityPage)
}

/** One page of security records for a resource. */
export function useSecurityList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await securityApi.list(resource, query)),
  })
}

/** One security record by id. */
export function useSecurityRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => securityApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the security lists refresh afterwards. */
export function useSecurityAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: SecurityMutation) =>
      securityApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
