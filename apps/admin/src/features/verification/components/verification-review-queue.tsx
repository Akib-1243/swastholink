"use client"

import { ApiError } from "@swastholink/api-client"
import type { AccountVerificationRequest } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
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
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useCallback, useEffect, useState } from "react"
import { apiClient } from "@/lib/api/client"

export function VerificationReviewQueue({
  title,
  description,
  subjectType,
}: {
  readonly title: string
  readonly description: string
  readonly subjectType: "professional" | "organization"
}) {
  const [items, setItems] = useState<readonly AccountVerificationRequest[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)
  const [pendingId, setPendingId] = useState<string | null>(null)
  const [banner, setBanner] = useState<{
    tone: "success" | "error"
    title: string
  } | null>(null)

  const reload = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.verification
      .list(1, 50)
      .then((page) => {
        if (active) {
          setItems(page.data.filter((r) => r.subjectType === subjectType))
        }
      })
      .catch(() => {
        if (active) setError("Could not load verification queue.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey, subjectType])

  async function handleApprove(id: string) {
    setPendingId(id)
    setBanner(null)
    try {
      await apiClient.platform.verification.approve(
        id,
        "verified_by_reviewer"
      )
      setBanner({ tone: "success", title: "Verification request approved." })
      reload()
    } catch (err) {
      setBanner({
        tone: "error",
        title:
          err instanceof ApiError
            ? err.message
            : "Unable to approve verification request.",
      })
    } finally {
      setPendingId(null)
    }
  }

  async function handleReject(id: string) {
    setPendingId(id)
    setBanner(null)
    try {
      await apiClient.platform.verification.reject(
        id,
        "insufficient_evidence"
      )
      setBanner({ tone: "success", title: "Verification request rejected." })
      reload()
    } catch (err) {
      setBanner({
        tone: "error",
        title:
          err instanceof ApiError
            ? err.message
            : "Unable to reject verification request.",
      })
    } finally {
      setPendingId(null)
    }
  }

  return (
    <div className="mx-auto max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader title={title} description={description} />
      {banner ? (
        <StatusBanner tone={banner.tone} title={banner.title} />
      ) : null}
      {loading ? (
        <Skeleton className="h-48 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={reload} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            No {subjectType} verification requests in queue.
          </CardContent>
        </Card>
      ) : (
        <div className="space-y-3">
          {items.map((req) => (
            <Card key={req.id}>
              <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <CardTitle className="text-base capitalize">
                    {req.subjectType} · {req.subjectId}
                  </CardTitle>
                  <CardDescription className="font-mono text-xs">
                    Request {req.id}
                  </CardDescription>
                </div>
                <div className="flex flex-wrap items-center gap-2">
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
                  {req.status === "submitted" ? (
                    <>
                      <Button
                        size="xs"
                        disabled={pendingId === req.id}
                        onClick={() => handleApprove(req.id)}
                      >
                        Approve
                      </Button>
                      <Button
                        size="xs"
                        variant="destructive"
                        disabled={pendingId === req.id}
                        onClick={() => handleReject(req.id)}
                      >
                        Reject
                      </Button>
                    </>
                  ) : null}
                </div>
              </CardHeader>
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
