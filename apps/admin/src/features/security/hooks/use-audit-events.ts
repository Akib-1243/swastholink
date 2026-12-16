import { useDirectory } from "@/hooks/use-directory"
import { getAuditEvents } from "../api/get-audit-events"

export function useAuditEvents() {
  return useDirectory(getAuditEvents)
}
