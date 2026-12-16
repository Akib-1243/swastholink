import type { AccountVerificationRequest } from "@swastholink/contracts"
import type { ReviewStatus } from "../types/verification-review"

export const statusLabels: Record<
  AccountVerificationRequest["status"],
  string
> = {
  draft: "Draft",
  submitted: "Pending review",
  approved: "Approved",
  rejected: "Rejected",
}

export const reviewStatuses: readonly ReviewStatus[] = [
  "submitted",
  "approved",
  "rejected",
]
