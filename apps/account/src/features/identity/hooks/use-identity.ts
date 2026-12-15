import { useResource } from "@/hooks/use-resource"
import { getIdentity } from "../api/get-identity"

export function useIdentity() {
  return useResource(getIdentity, "Could not load identity details.")
}
