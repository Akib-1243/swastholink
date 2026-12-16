import { useQuery } from "@tanstack/react-query"
import { getMemberships } from "../api/get-memberships"

export function useMemberships() {
  return useQuery({ queryKey: ["memberships"], queryFn: getMemberships })
}
