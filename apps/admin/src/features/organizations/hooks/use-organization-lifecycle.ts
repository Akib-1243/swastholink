"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  changeOrganizationStanding,
  getOrganizationStanding,
} from "../api/organization-lifecycle"
import type { LifecycleAction } from "../types/organization-lifecycle"

export function useOrganizationStanding(id: string) {
  return useQuery({
    queryKey: ["admin", "organization", id],
    queryFn: () => getOrganizationStanding(id),
  })
}

export function useOrganizationStandingChange() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: ({
      id,
      action,
      reasonCode,
    }: {
      readonly id: string
      readonly action: LifecycleAction
      readonly reasonCode: string
    }) => changeOrganizationStanding(id, action, reasonCode),
    onSuccess: () => {
      void client.invalidateQueries({ queryKey: ["admin", "organization"] })
    },
  })
}
