import {
  verificationRejectionReasonLabels,
  type VerificationRejectionReason,
} from "@swastholink/contracts"
import { readable } from "@/lib/format"

export function reasonLabel(code: string) {
  return (
    verificationRejectionReasonLabels[code as VerificationRejectionReason] ??
    readable(code)
  )
}
