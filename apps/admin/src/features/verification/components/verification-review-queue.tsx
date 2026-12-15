"use client"

import { ApiError } from "@swastholink/api-client"
import type {
  AccountVerificationRequest,
  VerificationRejectionReason,
} from "@swastholink/contracts"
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
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useCallback, useEffect, useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"

const rejectionReasons: Record<VerificationRejectionReason, string> = {
  incomplete: "Incomplete",
  invalid_document: "Invalid document",
  duplicate: "Duplicate",
  expired: "Expired",
  policy_violation: "Policy violation",
}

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
  const [needsPassword, setNeedsPassword] = useState(false)
  const [confirming, setConfirming] = useState(false)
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

  async function decide(
    id: string,
    decision: "approved" | "rejected",
    submit: () => Promise<unknown>
  ) {
    setPendingId(id)
    setBanner(null)
    try {
      await submit()
      setNeedsPassword(false)
      setBanner({
        tone: "success",
        title: `Verification request ${decision}.`,
      })
      reload()
    } catch (err) {
      if (err instanceof ApiError && err.status === 403) setNeedsPassword(true)
      setBanner({
        tone: "error",
        title:
          err instanceof ApiError
            ? err.message
            : "The decision could not be saved.",
      })
    } finally {
      setPendingId(null)
    }
  }

  async function confirmPassword(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const password = String(new FormData(form).get("password"))
    form.reset()
    setConfirming(true)
    setBanner(null)
    try {
      await apiClient.platform.auth.confirmPassword(password)
      setNeedsPassword(false)
      setBanner({
        tone: "success",
        title: "Password confirmed. You can now decide requests.",
      })
    } catch (err) {
      setBanner({
        tone: "error",
        title:
          err instanceof ApiError
            ? err.message
            : "Your password could not be confirmed.",
      })
    } finally {
      setConfirming(false)
    }
  }

  function reject(event: FormEvent<HTMLFormElement>, id: string) {
    event.preventDefault()
    const reason = new FormData(event.currentTarget).get(
      "reason"
    ) as VerificationRejectionReason
    void decide(id, "rejected", () =>
      apiClient.platform.verification.reject(id, reason)
    )
  }

  return (
    <div className="mx-auto max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader title={title} description={description} />
      {banner ? <StatusBanner tone={banner.tone} title={banner.title} /> : null}
      {needsPassword ? (
        <form className="grid max-w-sm gap-3" onSubmit={confirmPassword}>
          <label className="grid gap-2 text-sm">
            Current password
            <PasswordInput
              name="password"
              required
              autoComplete="current-password"
            />
          </label>
          <Button type="submit" disabled={confirming}>
            Confirm password
          </Button>
        </form>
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
                        onClick={() =>
                          void decide(req.id, "approved", () =>
                            apiClient.platform.verification.approve(
                              req.id,
                              "verified_synthetic"
                            )
                          )
                        }
                      >
                        Approve
                      </Button>
                      <form
                        className="flex items-center gap-2"
                        onSubmit={(event) => reject(event, req.id)}
                      >
                        <NativeSelect
                          name="reason"
                          size="sm"
                          aria-label="Rejection reason"
                        >
                          {Object.entries(rejectionReasons).map(
                            ([code, label]) => (
                              <NativeSelectOption key={code} value={code}>
                                {label}
                              </NativeSelectOption>
                            )
                          )}
                        </NativeSelect>
                        <Button
                          type="submit"
                          size="xs"
                          variant="destructive"
                          disabled={pendingId === req.id}
                        >
                          Reject
                        </Button>
                      </form>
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
