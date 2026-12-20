"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { pharmacyApi } from "../api/pharmacy-api"
import type { PharmacyPage, PharmacyRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface PharmacyMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "pharmacy"] as const

function asPage(result: PharmacyPage | readonly PharmacyRow[]): PharmacyPage {
  return Array.isArray(result) ? { data: result } : (result as PharmacyPage)
}

/** One page of pharmacy records for a resource. */
export function usePharmacyList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await pharmacyApi.list(resource, query)),
  })
}

/** One pharmacy record by id. */
export function usePharmacyRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => pharmacyApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the pharmacy lists refresh afterwards. */
export function usePharmacyCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      pharmacyApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the pharmacy lists refresh afterwards. */
export function usePharmacyAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: PharmacyMutation) =>
      pharmacyApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
