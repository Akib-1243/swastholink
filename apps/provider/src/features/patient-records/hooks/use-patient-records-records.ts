"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { patientRecordsApi } from "../api/patient-records-api"
import type { PatientRecordsPage, PatientRecordsRow } from "../types/records"

type Query = Record<string, string | number | undefined>

export interface DocumentsMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["provider", "documents"] as const

function asPage(
  result: PatientRecordsPage | readonly PatientRecordsRow[]
): PatientRecordsPage {
  return Array.isArray(result)
    ? { data: result }
    : (result as PatientRecordsPage)
}

/** One page of patient file records for a resource. */
export function usePatientRecordsList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await patientRecordsApi.list(resource, query)),
  })
}

/** One patient file by id. */
export function usePatientRecordsRecord(
  resource: string,
  id: string,
  query: Query
) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => patientRecordsApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Create one record; the patient file lists refresh afterwards. */
export function usePatientRecordsCreate(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      patientRecordsApi.create(resource, body),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}

/** Run a record action; the patient file lists refresh afterwards. */
export function usePatientRecordsAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: DocumentsMutation) =>
      patientRecordsApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body ?? {}
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
