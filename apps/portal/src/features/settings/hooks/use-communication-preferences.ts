import type { SetCommunicationPreferenceRequest } from "@swastholink/contracts"
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  getCommunicationPreferences,
  setCommunicationPreference,
} from "../api/communication-preferences"

const key = ["communication-preferences"] as const

export function useCommunicationPreferences() {
  return useQuery({ queryKey: key, queryFn: getCommunicationPreferences })
}

export function useSetCommunicationPreference() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (body: SetCommunicationPreferenceRequest) =>
      setCommunicationPreference(body),
    onSuccess: () => client.invalidateQueries({ queryKey: key }),
  })
}
