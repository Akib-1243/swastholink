import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import type { SetCommunicationPreferenceRequest } from "@swastholink/contracts"
import {
  getCommunicationPreferences,
  setCommunicationPreference,
} from "../api/communication-preferences"

const preferencesKey = ["communication-preferences"] as const

/** The stored communication choices plus the action that replaces one. */
export function useCommunicationPreferences() {
  const queryClient = useQueryClient()
  const preferences = useQuery({
    queryKey: preferencesKey,
    queryFn: getCommunicationPreferences,
  })
  const set = useMutation({
    mutationFn: (body: SetCommunicationPreferenceRequest) =>
      setCommunicationPreference(body),
    onSuccess: () => {
      void queryClient.invalidateQueries({ queryKey: preferencesKey })
    },
  })

  return { preferences, set }
}
