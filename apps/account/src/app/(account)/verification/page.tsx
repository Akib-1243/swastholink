"use client"

import {
  verificationRejectionReasonLabels,
  type AccountVerificationRequest,
  type VerificationRejectionReason,
} from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useCallback, useEffect, useState } from "react"
import { ResubmitVerification } from "@/components/resubmit-verification"
import { apiClient } from "@/lib/api/client"

/** The list is newest first, so only a subject's first entry is its current request. */
function isLatest(
  items: readonly AccountVerificationRequest[],
  request: AccountVerificationRequest
) {
  return (
    items.find(
      (item) =>
        item.subjectType === request.subjectType &&
        item.subjectId === request.subjectId
    )?.id === request.id
  )
}

export default function VerificationPage() {
  const [items, setItems] = useState<readonly AccountVerificationRequest[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)

  const retry = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.verification
      .list()
      .then((page) => {
        if (active) setItems(page.data)
      })
      .catch(() => {
        if (active) setError("Could not load verification requests.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  return (
    <div className="mx-auto max-w-4xl space-y-6">
      <PageHeader
        title="Verification"
        description="Track credential and organization verification status. Reviews are performed by platform reviewers."
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={retry} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            No verification requests submitted yet.
          </CardContent>
        </Card>
      ) : (
        <div className="space-y-3">
          {items.map((req) => (
            <Card key={req.id}>
              <CardHeader className="flex flex-row items-center justify-between gap-2">
                <div>
                  <CardTitle className="text-base">{req.subjectName}</CardTitle>
                  <CardDescription>
                    <span className="capitalize">{req.subjectType}</span>{" "}
                    verification
                    {req.credential
                      ? ` · ${req.credential.issuer} ${req.credential.identifier}`
                      : ""}
                  </CardDescription>
                </div>
                <Badge
                  variant={
                    req.status === "approved"
                      ? "default"
                      : req.status === "rejected"
                        ? "destructive"
                        : "secondary"
                  }
                  className="capitalize"
                >
                  {req.status === "submitted" ? "Pending review" : req.status}
                </Badge>
              </CardHeader>
              {req.status === "rejected" ? (
                <CardContent className="space-y-4 text-sm">
                  <p className="text-muted-foreground">
                    Reason:{" "}
                    {verificationRejectionReasonLabels[
                      req.reasonCode as VerificationRejectionReason
                    ] ?? "Not given"}
                  </p>
                  {isLatest(items, req) ? (
                    <details>
                      <summary className="cursor-pointer font-medium">
                        Submit again
                      </summary>
                      <div className="mt-4">
                        <ResubmitVerification
                          request={req}
                          onSubmitted={retry}
                        />
                      </div>
                    </details>
                  ) : null}
                </CardContent>
              ) : null}
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
