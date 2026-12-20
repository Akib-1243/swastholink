"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { platformManagementApi } from "../api/platform-management-api"
import type {
  PlatformManagementPage,
  PlatformManagementRow,
} from "../types/platform-management-records"

type Query = Record<string, string | number | undefined>

export interface PlatformManagementMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "platform-management"] as const

function asPage(
  result: PlatformManagementPage | readonly PlatformManagementRow[]
): PlatformManagementPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as PlatformManagementPage)
}

/** One page of platform records for a resource. */
export function usePlatformManagementList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await platformManagementApi.list(resource, query)),
  })
}

/** One platform record by id. */
export function usePlatformManagementRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => platformManagementApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the platform lists refresh afterwards. */
export function usePlatformManagementAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: PlatformManagementMutation) =>
      platformManagementApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
