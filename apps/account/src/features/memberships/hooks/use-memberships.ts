import { useResource } from "@/hooks/use-resource"
import { getMemberships } from "../api/get-memberships"

export function useMemberships() {
  return useResource(getMemberships, "Could not load workspace memberships.")
}
