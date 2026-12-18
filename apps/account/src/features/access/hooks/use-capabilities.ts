import { useQuery } from "@tanstack/react-query"
import { getCapabilities } from "../api/get-capabilities"

/** The signed-in account's server-derived capabilities. */
export function useCapabilities() {
  return useQuery({
    queryKey: ["identity", "capabilities"],
    queryFn: getCapabilities,
  })
}
