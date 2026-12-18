import { useQuery } from "@tanstack/react-query"
import { getReceivedInvitations } from "../api/get-received-invitations"

/** Received workspace invitations, one server page at a time. */
export function useReceivedInvitations(page: number) {
  return useQuery({
    queryKey: ["memberships", "invitations", "received", page],
    queryFn: () => getReceivedInvitations(page),
  })
}
