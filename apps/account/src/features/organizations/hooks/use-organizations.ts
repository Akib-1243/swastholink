import { useQuery } from "@tanstack/react-query"
import { getOrganizations } from "../api/get-organizations"

export function useOrganizations() {
  return useQuery({ queryKey: ["organizations"], queryFn: getOrganizations })
}
