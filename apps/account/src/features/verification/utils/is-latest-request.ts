import type { AccountVerificationRequest } from "@swastholink/contracts"

/** The list is newest first, so only a subject's first entry is its current request. */
export function isLatestRequest(
  requests: readonly AccountVerificationRequest[],
  request: AccountVerificationRequest
) {
  return (
    requests.find(
      (item) =>
        item.subjectType === request.subjectType &&
        item.subjectId === request.subjectId
    )?.id === request.id
  )
}
