"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { getCurrentAccount, signOut } from "@/lib/api/current-account"

const currentAccountKey = ["current-account"] as const

/** Only shows or hides account controls; every request is still checked by Laravel. */
export function useCurrentAccount() {
  return useQuery({
    queryKey: currentAccountKey,
    queryFn: getCurrentAccount,
  })
}

export function useSignOut() {
  const queryClient = useQueryClient()
  return useMutation({
    mutationFn: signOut,
    onSuccess: () => queryClient.setQueryData(currentAccountKey, null),
  })
}
