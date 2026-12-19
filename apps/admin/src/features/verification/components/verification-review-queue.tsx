"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState } from "react"
import { PageControls, PasswordConfirmForm } from "@/components/shared"
import { useVerificationDecision } from "../hooks/use-verification-decision"
import { useVerificationRequests } from "../hooks/use-verification-requests"
import type {
  ReviewStatus,
  VerificationSubject,
} from "../types/verification-review"
import { VerificationDecisionActions } from "./verification-decision-actions"
import { VerificationRequestCard } from "./verification-request-card"
import { VerificationStatusFilter } from "./verification-status-filter"

export function VerificationReviewQueue({
  subjectType,
  status,
}: {
  readonly subjectType: VerificationSubject
  /** Fixes the list to one status; omit to let the reviewer filter the history. */
  readonly status?: ReviewStatus
}) {
  const [filter, setFilter] = useState<ReviewStatus>()
  const { result, loading, error, reload } = useVerificationRequests(
    subjectType,
    status ?? filter
  )
  const decision = useVerificationDecision(reload)

  return (
    <>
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
      {status ? null : (
        <VerificationStatusFilter
          value={filter}
          onChange={(next) => {
            setFilter(next)
            reload(1)
          }}
        />
      )}
      {loading ? (
        <Skeleton className="h-48 w-full rounded-3xl" />
      ) : error || !result ? (
        <ErrorState description={error ?? undefined} onRetry={() => reload()} />
      ) : result.data.length === 0 ? (
        <EmptyCard message={`No ${subjectType} verification requests found.`} />
      ) : (
        <div className="space-y-3">
          <MotionList as="div" className="space-y-3">
            {result.data.map((request) => (
              <MotionItem key={request.id} as="div">
                <VerificationRequestCard
                  request={request}
                  actions={
                    <VerificationDecisionActions
                      disabled={decision.pendingId === request.id}
                      onApprove={() => void decision.approve(request.id)}
                      onReject={(reason) =>
                        void decision.reject(request.id, reason)
                      }
                    />
                  }
                />
              </MotionItem>
            ))}
          </MotionList>
          {result.meta.total > result.meta.perPage ? (
            <PageControls meta={result.meta} onChange={reload} />
          ) : null}
        </div>
      )}
    </>
  )
}
