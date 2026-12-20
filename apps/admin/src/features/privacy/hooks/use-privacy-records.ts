"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { privacyApi } from "../api/privacy-api"
import type { PrivacyPage, PrivacyRow } from "../types/privacy-records"

type Query = Record<string, string | number | undefined>

export interface PrivacyMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "privacy"] as const

function asPage(result: PrivacyPage | readonly PrivacyRow[]): PrivacyPage {
  return Array.isArray(result) ? { data: result } : (result as PrivacyPage)
}

/** One page of privacy records for a resource. */
export function usePrivacyList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await privacyApi.list(resource, query)),
  })
}

/** One privacy record by id. */
export function usePrivacyRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => privacyApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the privacy lists refresh afterwards. */
export function usePrivacyAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: PrivacyMutation) =>
      privacyApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
