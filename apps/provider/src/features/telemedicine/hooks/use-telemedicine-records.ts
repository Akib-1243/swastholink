"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { telemedicineApi } from "../api/telemedicine-api"
import type { TelemedicinePage, TelemedicineRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface TelemedicineMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "telemedicine"] as const

function asPage(
  result: TelemedicinePage | readonly TelemedicineRow[]
): TelemedicinePage {
  return Array.isArray(result) ? { data: result } : (result as TelemedicinePage)
}

/** One page of telemedicine records for a resource. */
export function useTelemedicineList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await telemedicineApi.list(resource, query)),
  })
}

/** One telemedicine record by id. */
export function useTelemedicineRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => telemedicineApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the telemedicine lists refresh afterwards. */
export function useTelemedicineCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      telemedicineApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the telemedicine lists refresh afterwards. */
export function useTelemedicineAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: TelemedicineMutation) =>
      telemedicineApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
