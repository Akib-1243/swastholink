"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { organizationsApi } from "../api/organizations-api"
import type {
  OrganizationsPage,
  OrganizationsRow,
} from "../types/organizations-records"

type Query = Record<string, string | number | undefined>

export interface OrganizationsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "organizations"] as const

function asPage(
  result: OrganizationsPage | readonly OrganizationsRow[]
): OrganizationsPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as OrganizationsPage)
}

/** One page of organizations records for a resource. */
export function useOrganizationsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await organizationsApi.list(resource, query)),
  })
}

/** One organizations record by id. */
export function useOrganizationsRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => organizationsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the organizations lists refresh afterwards. */
export function useOrganizationsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: OrganizationsMutation) =>
      organizationsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
