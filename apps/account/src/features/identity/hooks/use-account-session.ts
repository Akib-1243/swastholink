import { useResource } from "@/hooks/use-resource"
import { getAccountSession } from "../api/get-account-session"

export function useAccountSession() {
  return useResource(getAccountSession, "Could not load your account overview.")
}
