"use client"

import type { AccountVerificationRequest } from "@swastholink/contracts"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState } from "react"
import { PasswordConfirmForm } from "@/components/shared"
import { useVerificationDecision } from "../hooks/use-verification-decision"
import { VerificationDecisionActions } from "./verification-decision-actions"

export function ProfessionalReviewActions({
  request,
}: {
  readonly request: AccountVerificationRequest
}) {
  const [revision, setRevision] = useState(0)
  const decision = useVerificationDecision(() =>
    setRevision((value) => value + 1)
  )

  if (request.status !== "submitted" || request.requestedByMe) return null

  return (
    <section
      aria-label="Professional verification decision"
      className="space-y-3"
    >
      {decision.notice ? (
        <StatusBanner
          tone={decision.notice.tone}
          title={decision.notice.title}
        />
      ) : null}
      {decision.needsPassword ? (
        <PasswordConfirmForm
          disabled={decision.confirming}
          onConfirm={(password) => void decision.unlock(password)}
        />
      ) : null}
      {revision === 0 ? (
        <VerificationDecisionActions
          disabled={decision.pendingId === request.id}
          onApprove={() => void decision.approve(request.id)}
          onReject={(reason) => void decision.reject(request.id, reason)}
        />
      ) : null}
    </section>
  )
}
