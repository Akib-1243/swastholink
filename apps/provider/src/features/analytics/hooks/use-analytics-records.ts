"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { analyticsApi } from "../api/analytics-api"
import type { AnalyticsPage, AnalyticsRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface AnalyticsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "analytics"] as const

function asPage(
  result: AnalyticsPage | readonly AnalyticsRow[]
): AnalyticsPage {
  return Array.isArray(result) ? { data: result } : (result as AnalyticsPage)
}

/** One page of analytics records for a resource. */
export function useAnalyticsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await analyticsApi.list(resource, query)),
  })
}

/** One analytics record by id. */
export function useAnalyticsRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => analyticsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the analytics lists refresh afterwards. */
export function useAnalyticsCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      analyticsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the analytics lists refresh afterwards. */
export function useAnalyticsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: AnalyticsMutation) =>
      analyticsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
