"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { facilityOperationsApi } from "../api/facility-operations-api"
import type { FacilityPage, FacilityRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface FacilityMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "facility-operations"] as const

function asPage(result: FacilityPage | readonly FacilityRow[]): FacilityPage {
  return Array.isArray(result) ? { data: result } : (result as FacilityPage)
}

/** One page of facility operations records for a resource. */
export function useFacilityList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await facilityOperationsApi.list(resource, query)),
  })
}

/** One facility operations record by id. */
export function useFacilityRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => facilityOperationsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the facility operations lists refresh afterwards. */
export function useFacilityCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      facilityOperationsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the facility operations lists refresh afterwards. */
export function useFacilityAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: FacilityMutation) =>
      facilityOperationsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
