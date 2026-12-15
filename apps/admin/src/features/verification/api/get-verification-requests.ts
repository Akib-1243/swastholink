import { apiClient } from "@/lib/api/client"
import type {
  ReviewStatus,
  VerificationSubject,
} from "../types/verification-review"

const PER_PAGE = 20

export function getVerificationRequests(
  page: number,
  subjectType: VerificationSubject,
  status?: ReviewStatus
) {
  return apiClient.platform.verification.list(page, PER_PAGE, {
    subjectType,
    status,
  })
}
