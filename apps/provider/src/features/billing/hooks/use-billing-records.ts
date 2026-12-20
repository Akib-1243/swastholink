"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { billingApi } from "../api/billing-api"
import type { BillingPage, BillingRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface BillingMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "billing"] as const

function asPage(result: BillingPage | readonly BillingRow[]): BillingPage {
  return Array.isArray(result) ? { data: result } : (result as BillingPage)
}

/** One page of billing records for a resource. */
export function useBillingList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await billingApi.list(resource, query)),
  })
}

/** One billing record by id. */
export function useBillingRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => billingApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the billing lists refresh afterwards. */
export function useBillingCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      billingApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the billing lists refresh afterwards. */
export function useBillingAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: BillingMutation) =>
      billingApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
