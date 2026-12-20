"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { serviceOperationsApi } from "../api/service-operations-api"
import type { ServiceOpsPage, ServiceOpsRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface ServiceOpsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "service-operations"] as const

function asPage(
  result: ServiceOpsPage | readonly ServiceOpsRow[]
): ServiceOpsPage {
  return Array.isArray(result) ? { data: result } : (result as ServiceOpsPage)
}

/** One page of service operations records for a resource. */
export function useServiceOpsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await serviceOperationsApi.list(resource, query)),
  })
}

/** One service operations record by id. */
export function useServiceOpsRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => serviceOperationsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the service operations lists refresh afterwards. */
export function useServiceOpsCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      serviceOperationsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the service operations lists refresh afterwards. */
export function useServiceOpsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ServiceOpsMutation) =>
      serviceOperationsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
