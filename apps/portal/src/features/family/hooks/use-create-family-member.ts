import { useMutation } from "@tanstack/react-query"
import { createFamilyMember } from "../api/family-actions"

export function useCreateFamilyMember() {
  return useMutation({ mutationFn: createFamilyMember })
}
