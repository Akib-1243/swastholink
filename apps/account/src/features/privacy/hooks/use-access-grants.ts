import { useQuery } from "@tanstack/react-query"
import { getAccessGrants } from "../api/get-access-grants"

/** The access the signed-in patient granted to other people. */
export function useAccessGrants() {
  return useQuery({
    queryKey: ["privacy", "access-grants"],
    queryFn: getAccessGrants,
  })
}
