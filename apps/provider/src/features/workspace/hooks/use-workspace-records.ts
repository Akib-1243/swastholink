"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { workspaceApi } from "../api/workspace-api"
import type { WorkspacePage, WorkspaceRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface WorkspaceMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "workspace"] as const

function asPage(
  result: WorkspacePage | readonly WorkspaceRow[]
): WorkspacePage {
  return Array.isArray(result) ? { data: result } : (result as WorkspacePage)
}

/** One page of workspace records for a resource. */
export function useWorkspaceList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await workspaceApi.list(resource, query)),
  })
}

/** One workspace record by id. */
export function useWorkspaceRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => workspaceApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the workspace lists refresh afterwards. */
export function useWorkspaceCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      workspaceApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the workspace lists refresh afterwards. */
export function useWorkspaceAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: WorkspaceMutation) =>
      workspaceApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
