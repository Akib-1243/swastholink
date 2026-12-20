"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { messagingApi } from "../api/messaging-api"
import type { MessagingPage, MessagingRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface MessagingMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "messaging"] as const

function asPage(
  result: MessagingPage | readonly MessagingRow[]
): MessagingPage {
  return Array.isArray(result) ? { data: result } : (result as MessagingPage)
}

/** One page of messages records for a resource. */
export function useMessagingList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await messagingApi.list(resource, query)),
  })
}

/** One messages record by id. */
export function useMessagingRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => messagingApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the messages lists refresh afterwards. */
export function useMessagingCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      messagingApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the messages lists refresh afterwards. */
export function useMessagingAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: MessagingMutation) =>
      messagingApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
