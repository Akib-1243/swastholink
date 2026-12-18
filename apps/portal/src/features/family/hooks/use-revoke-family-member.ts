import { useMutation } from "@tanstack/react-query"
import { revokeFamilyMember } from "../api/family-actions"

export function useRevokeFamilyMember() {
  return useMutation({
    mutationFn: (memberId: string) => revokeFamilyMember(memberId),
  })
}
