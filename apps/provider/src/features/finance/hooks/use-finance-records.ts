"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { financeApi } from "../api/finance-api"
import type { FinancePage, FinanceRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface FinanceMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "finance"] as const

function asPage(result: FinancePage | readonly FinanceRow[]): FinancePage {
  return Array.isArray(result) ? { data: result } : (result as FinancePage)
}

/** One page of finance records for a resource. */
export function useFinanceList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await financeApi.list(resource, query)),
  })
}

/** One finance record by id. */
export function useFinanceRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => financeApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the finance lists refresh afterwards. */
export function useFinanceCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      financeApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the finance lists refresh afterwards. */
export function useFinanceAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: FinanceMutation) =>
      financeApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
