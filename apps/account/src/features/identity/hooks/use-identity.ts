import { useQuery } from "@tanstack/react-query"
import { getIdentity } from "../api/get-identity"

export function useIdentity() {
  return useQuery({ queryKey: ["identity"], queryFn: getIdentity })
}
