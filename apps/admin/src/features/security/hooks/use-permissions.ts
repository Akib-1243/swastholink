import { useRecord } from "@/hooks/use-record"
import { getPermissions } from "../api/get-permissions"

export function usePermissions() {
  return useRecord(getPermissions)
}
