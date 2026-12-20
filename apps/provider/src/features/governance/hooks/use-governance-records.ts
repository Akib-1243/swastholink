"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { governanceApi } from "../api/governance-api"
import type { GovernancePage, GovernanceRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface GovernanceMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "governance"] as const

function asPage(
  result: GovernancePage | readonly GovernanceRow[]
): GovernancePage {
  return Array.isArray(result) ? { data: result } : (result as GovernancePage)
}

/** One page of governance records for a resource. */
export function useGovernanceList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await governanceApi.list(resource, query)),
  })
}

/** One governance record by id. */
export function useGovernanceRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => governanceApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the governance lists refresh afterwards. */
export function useGovernanceCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      governanceApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the governance lists refresh afterwards. */
export function useGovernanceAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: GovernanceMutation) =>
      governanceApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
