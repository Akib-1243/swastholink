import {
  verificationRejectionReasonLabels,
  type VerificationRejectionReason,
} from "@swastholink/contracts"

export function readable(code: string) {
  return code.replaceAll("_", " ")
}

export function reasonLabel(code: string) {
  return (
    verificationRejectionReasonLabels[code as VerificationRejectionReason] ??
    readable(code)
  )
}

export function formatDate(value: string | null) {
  return value ? new Date(value).toLocaleString() : "Unknown"
}
