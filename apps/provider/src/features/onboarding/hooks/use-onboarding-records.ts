"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { onboardingApi } from "../api/onboarding-api"
import type { OnboardingPage, OnboardingRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface OnboardingMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "onboarding"] as const

function asPage(
  result: OnboardingPage | readonly OnboardingRow[]
): OnboardingPage {
  return Array.isArray(result) ? { data: result } : (result as OnboardingPage)
}

/** One page of invitations records for a resource. */
export function useOnboardingList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await onboardingApi.list(resource, query)),
  })
}

/** One invitations record by id. */
export function useOnboardingRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => onboardingApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the invitations lists refresh afterwards. */
export function useOnboardingCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      onboardingApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the invitations lists refresh afterwards. */
export function useOnboardingAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: OnboardingMutation) =>
      onboardingApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
