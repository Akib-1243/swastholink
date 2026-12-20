import type { GovernanceReasonCode } from "@swastholink/api-client"
import { useCallback } from "react"
import {
  restoreProfessional,
  suspendProfessional,
} from "../api/professional-status"

export function useProfessionalStatus(id: string, version: number) {
  const suspend = useCallback(
    (reasonCode: GovernanceReasonCode) =>
      suspendProfessional(id, version, reasonCode),
    [id, version]
  )
  const restore = useCallback(
    (reasonCode: GovernanceReasonCode) =>
      restoreProfessional(id, version, reasonCode),
    [id, version]
  )

  return { suspend, restore }
}
