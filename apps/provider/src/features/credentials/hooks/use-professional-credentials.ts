import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { createCredential } from "../api/create-credential"
import { getMyCredentials } from "../api/get-my-credentials"
import { submitCredential } from "../api/submit-credential"

const queryKey = ["professional-credentials"]

export function useProfessionalCredentials() {
  return useQuery({ queryKey, queryFn: getMyCredentials })
}

export function useCreateCredential() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: createCredential,
    onSuccess: () => client.invalidateQueries({ queryKey }),
  })
}

export function useSubmitCredential() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: submitCredential,
    onSuccess: () => client.invalidateQueries({ queryKey }),
  })
}
