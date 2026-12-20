"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { responseApi } from "../api/response-api"
import type { ResponsePage, ResponseRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface ResponseMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "response"] as const

function asPage(result: ResponsePage | readonly ResponseRow[]): ResponsePage {
  return Array.isArray(result) ? { data: result } : (result as ResponsePage)
}

/** One page of medical response records for a resource. */
export function useResponseList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await responseApi.list(resource, query)),
  })
}

/** One medical response record by id. */
export function useResponseRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => responseApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the medical response lists refresh afterwards. */
export function useResponseCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      responseApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the medical response lists refresh afterwards. */
export function useResponseAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ResponseMutation) =>
      responseApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
