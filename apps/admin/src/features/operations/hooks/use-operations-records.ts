"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { operationsApi } from "../api/operations-api"
import type { OperationsPage, OperationsRow } from "../types/operations-records"

type Query = Record<string, string | number | undefined>

export interface OperationsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "operations"] as const

function asPage(
  result: OperationsPage | readonly OperationsRow[]
): OperationsPage {
  return Array.isArray(result) ? { data: result } : (result as OperationsPage)
}

/** One page of operations records for a resource. */
export function useOperationsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await operationsApi.list(resource, query)),
  })
}

/** One operations record by id. */
export function useOperationsRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => operationsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the operations lists refresh afterwards. */
export function useOperationsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: OperationsMutation) =>
      operationsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
