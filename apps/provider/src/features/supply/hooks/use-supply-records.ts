"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { supplyApi } from "../api/supply-api"
import type { SupplyPage, SupplyRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface SupplyMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "supply"] as const

function asPage(result: SupplyPage | readonly SupplyRow[]): SupplyPage {
  return Array.isArray(result) ? { data: result } : (result as SupplyPage)
}

/** One page of supply chain records for a resource. */
export function useSupplyList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await supplyApi.list(resource, query)),
  })
}

/** One supply chain record by id. */
export function useSupplyRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => supplyApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the supply chain lists refresh afterwards. */
export function useSupplyCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      supplyApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the supply chain lists refresh afterwards. */
export function useSupplyAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: SupplyMutation) =>
      supplyApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
