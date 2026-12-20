import { useMutation, useQueryClient } from "@tanstack/react-query"
import type { PrivacyPreference } from "@swastholink/contracts"
import { updatePrivacyPreference } from "../api/privacy-actions"

/**
 * Turns one privacy choice on or off.
 *
 * The list is refreshed after the change so the page shows the server's state
 * rather than the state the browser hoped for.
 */
export function useUpdatePrivacyPreference() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({
      id,
      enabled,
      version,
    }: {
      id: string
      enabled: boolean
      version: number
    }) => updatePrivacyPreference(id, enabled, version),
    onSuccess: (preference: PrivacyPreference) => {
      void queryClient.invalidateQueries({
        queryKey: ["privacy", "preferences"],
      })
      return preference
    },
  })
}
