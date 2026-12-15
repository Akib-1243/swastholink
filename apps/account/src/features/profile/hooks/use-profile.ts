import { useResource } from "@/hooks/use-resource"
import { getProfile } from "../api/get-profile"

export function useProfile() {
  return useResource(getProfile, "Could not load your profile.")
}
