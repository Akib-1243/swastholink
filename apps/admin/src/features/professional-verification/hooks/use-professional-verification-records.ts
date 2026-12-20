"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { professionalVerificationApi } from "../api/professional-verification-api"
import type {
  ProfessionalVerificationPage,
  ProfessionalVerificationRow,
} from "../types/professional-verification-records"

type Query = Record<string, string | number | undefined>

export interface ProfessionalVerificationMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "professional-verification"] as const

function asPage(
  result: ProfessionalVerificationPage | readonly ProfessionalVerificationRow[]
): ProfessionalVerificationPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as ProfessionalVerificationPage)
}

/** One page of professional verification records for a resource. */
export function useProfessionalVerificationList(
  resource: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () =>
      asPage(await professionalVerificationApi.list(resource, query)),
  })
}

/** One professional verification record by id. */
export function useProfessionalVerificationRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => professionalVerificationApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the professional verification lists refresh afterwards. */
export function useProfessionalVerificationAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: ProfessionalVerificationMutation) =>
      professionalVerificationApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
