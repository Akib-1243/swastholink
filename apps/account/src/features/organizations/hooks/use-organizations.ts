import { useResource } from "@/hooks/use-resource"
import { getOrganizations } from "../api/get-organizations"

export function useOrganizations() {
  return useResource(getOrganizations, "Could not load organizations.")
}
