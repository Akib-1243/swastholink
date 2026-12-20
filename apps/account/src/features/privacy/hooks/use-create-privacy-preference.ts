import { useMutation, useQueryClient } from "@tanstack/react-query"
import type { PrivacyPreferenceKey } from "@swastholink/contracts"
import { createPrivacyPreference } from "../api/privacy-actions"

/** Sets a choice the person never made before. */
export function useCreatePrivacyPreference() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({
      preferenceKey,
      enabled,
    }: {
      preferenceKey: PrivacyPreferenceKey
      enabled: boolean
    }) => createPrivacyPreference({ preferenceKey, enabled }),
    onSuccess: () => {
      void queryClient.invalidateQueries({
        queryKey: ["privacy", "preferences"],
      })
    },
  })
}
