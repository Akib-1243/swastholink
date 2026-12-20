"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { contentManagementApi } from "../api/content-management-api"
import type {
  ContentManagementPage,
  ContentManagementRow,
} from "../types/content-management-records"

type Query = Record<string, string | number | undefined>

export interface ContentManagementMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "content-management"] as const

function asPage(
  result: ContentManagementPage | readonly ContentManagementRow[]
): ContentManagementPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as ContentManagementPage)
}

/** One page of content records for a resource. */
export function useContentManagementList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await contentManagementApi.list(resource, query)),
  })
}

/** One content record by id. */
export function useContentManagementRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => contentManagementApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the content lists refresh afterwards. */
export function useContentManagementAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ContentManagementMutation) =>
      contentManagementApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
