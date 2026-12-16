import { useDirectory } from "@/hooks/use-directory"
import { getOrganizations } from "../api/get-organizations"

export function useOrganizations() {
  return useDirectory(getOrganizations)
}
