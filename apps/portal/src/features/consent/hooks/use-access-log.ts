import { useQuery } from "@tanstack/react-query"
import { getAccessLog } from "../api/get-access-log"

export function useAccessLog() {
  return useQuery({
    queryKey: ["portal", "access-log"],
    queryFn: getAccessLog,
  })
}
