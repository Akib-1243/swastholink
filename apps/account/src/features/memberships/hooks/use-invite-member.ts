import { useMutation } from "@tanstack/react-query"
import { inviteMember } from "../api/invite-member"

export function useInviteMember() {
  return useMutation({ mutationFn: inviteMember })
}
