import type { AccountVerificationRequest } from "@swastholink/contracts"

export type VerificationSubject = AccountVerificationRequest["subjectType"]
export type ReviewStatus = Exclude<
  AccountVerificationRequest["status"],
  "draft"
>

export interface ReviewNotice {
  readonly tone: "success" | "error"
  readonly title: string
}
