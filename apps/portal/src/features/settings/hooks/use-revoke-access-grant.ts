import { useMutation } from "@tanstack/react-query"
import { revokeAccessGrant } from "../api/revoke-access-grant"

export function useRevokeAccessGrant(id: string) {
  return useMutation({ mutationFn: () => revokeAccessGrant(id) })
}
