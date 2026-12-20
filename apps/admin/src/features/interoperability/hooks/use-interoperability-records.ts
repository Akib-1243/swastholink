"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { interoperabilityApi } from "../api/interoperability-api"
import type {
  InteroperabilityPage,
  InteroperabilityRow,
} from "../types/interoperability-records"

type Query = Record<string, string | number | undefined>

export interface InteroperabilityMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "interoperability"] as const

function asPage(
  result: InteroperabilityPage | readonly InteroperabilityRow[]
): InteroperabilityPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as InteroperabilityPage)
}

/** One page of integration records for a resource. */
export function useInteroperabilityList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await interoperabilityApi.list(resource, query)),
  })
}

/** One integration record by id. */
export function useInteroperabilityRecord(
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

/** Run a record action; the integration lists refresh afterwards. */
export function useInteroperabilityAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: InteroperabilityMutation) =>
      interoperabilityApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
