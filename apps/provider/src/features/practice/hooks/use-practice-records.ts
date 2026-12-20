"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { practiceApi } from "../api/practice-api"
import type { PracticePage, PracticeRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface PracticeMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "practice"] as const

function asPage(result: PracticePage | readonly PracticeRow[]): PracticePage {
  return Array.isArray(result) ? { data: result } : (result as PracticePage)
}

/** One page of practice records for a resource. */
export function usePracticeList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await practiceApi.list(resource, query)),
  })
}

/** One practice record by id. */
export function usePracticeRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => practiceApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the practice lists refresh afterwards. */
export function usePracticeCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      practiceApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the practice lists refresh afterwards. */
export function usePracticeAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: PracticeMutation) =>
      practiceApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
