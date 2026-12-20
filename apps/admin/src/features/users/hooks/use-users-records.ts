"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { usersApi } from "../api/users-api"
import type { UsersPage, UsersRow } from "../types/users-records"

type Query = Record<string, string | number | undefined>

export interface UsersMutation {
  readonly id: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly body?: Record<string, unknown>
}

const KEY = ["admin", "users"] as const

function asPage(result: UsersPage | readonly UsersRow[]): UsersPage {
  return Array.isArray(result) ? { data: result } : (result as UsersPage)
}

/** One page of users records for a resource. */
export function useUsersList(resource: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, query],
    queryFn: async () => asPage(await usersApi.list(resource, query)),
  })
}

/** One users record by id. */
export function useUsersRecord(resource: string, id: string, query: Query) {
  return useQuery({
    queryKey: [...KEY, resource, "record", id, query],
    queryFn: () => usersApi.get(resource, id, query),
    enabled: id.length > 0,
  })
}

/** Run a record action; the users lists refresh afterwards. */
export function useUsersAction(resource: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: UsersMutation) =>
      usersApi.act(
        resource,
        input.id,
        input.verb,
        input.method ?? "POST",
        input.body
      ),
    onSuccess: () => client.invalidateQueries({ queryKey: KEY }),
  })
}
