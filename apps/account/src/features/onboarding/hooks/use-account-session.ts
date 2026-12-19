import { useQuery } from "@tanstack/react-query"
import { getAccountSession } from "../api/get-account-session"

export function useAccountSession() {
  return useQuery({ queryKey: ["account-session"], queryFn: getAccountSession })
}
