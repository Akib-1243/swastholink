"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { interoperabilityApi } from "../api/interoperability-api"
import type { IntegrationPage, IntegrationRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface IntegrationMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "interoperability"] as const

function asPage(
  result: IntegrationPage | readonly IntegrationRow[]
): IntegrationPage {
  return Array.isArray(result) ? { data: result } : (result as IntegrationPage)
}

/** One page of integrations records for a resource. */
export function useIntegrationList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await interoperabilityApi.list(resource, query)),
  })
}

/** One integrations record by id. */
export function useIntegrationRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => interoperabilityApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the integrations lists refresh afterwards. */
export function useIntegrationCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      interoperabilityApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the integrations lists refresh afterwards. */
export function useIntegrationAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: IntegrationMutation) =>
      interoperabilityApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
