import { useQuery } from "@tanstack/react-query"
import { getSignedInSessions } from "../api/get-signed-in-sessions"

export function useSignedInSessions() {
  return useQuery({
    queryKey: ["signed-in-sessions"],
    queryFn: getSignedInSessions,
  })
}
