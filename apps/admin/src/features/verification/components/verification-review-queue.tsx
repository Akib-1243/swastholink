"use client"

import { ApiError } from "@swastholink/api-client"
import {
  verificationRejectionReasonLabels,
  type AccountVerificationRequest,
  type OffsetPage,
  type VerificationRejectionReason,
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

type Status = "submitted" | "approved" | "rejected"
const PER_PAGE = 20
const statusLabels: Record<AccountVerificationRequest["status"], string> = {
  draft: "Draft",
  submitted: "Pending review",
  approved: "Approved",
  rejected: "Rejected",
}

function readable(code: string) {
  return code.replaceAll("_", " ")
}

function reasonLabel(code: string) {
  return (
    verificationRejectionReasonLabels[code as VerificationRejectionReason] ??
    readable(code)
  )
}

export function VerificationReviewQueue({
  title,
  description,
  subjectType,
  status,
}: {
  readonly title: string
  readonly description: string
  readonly subjectType: "professional" | "organization"
  /** Fixes the list to one status; omit to let the reviewer filter the history. */
  readonly status?: Status
}) {
  const [filter, setFilter] = useState<Status | "">("")
  const [pageNumber, setPageNumber] = useState(1)
  const [result, setResult] =
    useState<OffsetPage<AccountVerificationRequest> | null>(null)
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

  const activeStatus = status ?? (filter === "" ? undefined : filter)
  const items = result?.data ?? []

  const reload = useCallback((page?: number) => {
    setLoading(true)
    setError(null)
    if (page !== undefined) setPageNumber(page)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.verification
      .list(pageNumber, PER_PAGE, { subjectType, status: activeStatus })
      .then((page) => {
        if (!active) return
        // Deciding the last request on a page leaves it empty.
        if (page.data.length === 0 && pageNumber > 1) setPageNumber(1)
        else setResult(page)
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
  }, [reloadKey, subjectType, activeStatus, pageNumber])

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
      {status ? null : (
        <label className="flex items-center gap-2 text-sm">
          Status
          <NativeSelect
            size="sm"
            value={filter}
            onChange={(event) => {
              setFilter(event.target.value as Status | "")
              reload(1)
            }}
          >
            <NativeSelectOption value="">All</NativeSelectOption>
            <NativeSelectOption value="submitted">
              Pending review
            </NativeSelectOption>
            <NativeSelectOption value="approved">Approved</NativeSelectOption>
            <NativeSelectOption value="rejected">Rejected</NativeSelectOption>
          </NativeSelect>
        </label>
      )}
      {loading ? (
        <Skeleton className="h-48 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={() => reload()} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            No {subjectType} verification requests found.
          </CardContent>
        </Card>
      ) : (
        <div className="space-y-3">
          {items.map((req) => (
            <Card key={req.id}>
              <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <CardTitle className="text-base">{req.subjectName}</CardTitle>
                  {req.subjectCategory ? (
                    <CardDescription className="capitalize">
                      {readable(req.subjectCategory)}
                    </CardDescription>
                  ) : null}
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
                  >
                    {statusLabels[req.status]}
                  </Badge>
                  {req.status === "approved" && !req.subjectVerified ? (
                    <Badge variant="outline">No longer verified</Badge>
                  ) : null}
                  {req.status === "submitted" && req.requestedByMe ? (
                    <span className="text-sm text-muted-foreground">
                      Another reviewer must decide your own request.
                    </span>
                  ) : null}
                  {req.status === "submitted" && !req.requestedByMe ? (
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
                          {Object.entries(
                            verificationRejectionReasonLabels
                          ).map(([code, label]) => (
                            <NativeSelectOption key={code} value={code}>
                              {label}
                            </NativeSelectOption>
                          ))}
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
              <CardContent>
                <dl className="grid gap-3 text-sm sm:grid-cols-3">
                  {req.credential ? (
                    <>
                      <Detail label="Issuer" value={req.credential.issuer} />
                      <Detail
                        label="Credential type"
                        value={readable(req.credential.credentialType)}
                      />
                      <Detail
                        label="Identifier"
                        value={req.credential.identifier}
                      />
                    </>
                  ) : null}
                  <Detail label="Submitted" value={date(req.createdAt)} />
                  {req.decisionAt ? (
                    <Detail label="Decided" value={date(req.decisionAt)} />
                  ) : null}
                  {req.status === "rejected" && req.reasonCode ? (
                    <Detail
                      label="Rejection reason"
                      value={reasonLabel(req.reasonCode)}
                    />
                  ) : null}
                  <Detail label="Request ID" value={req.id} />
                </dl>
              </CardContent>
            </Card>
          ))}
          {result && result.meta.total > result.meta.perPage ? (
            <nav
              aria-label="Pages"
              className="flex items-center justify-between gap-2 text-sm"
            >
              <Button
                variant="outline"
                disabled={result.meta.page <= 1}
                onClick={() => reload(result.meta.page - 1)}
              >
                Previous
              </Button>
              Page {result.meta.page}
              <Button
                variant="outline"
                disabled={
                  result.meta.page * result.meta.perPage >= result.meta.total
                }
                onClick={() => reload(result.meta.page + 1)}
              >
                Next
              </Button>
            </nav>
          ) : null}
        </div>
      )}
    </div>
  )
}

function date(value: string | null) {
  return value ? new Date(value).toLocaleString() : "Unknown"
}

function Detail({
  label,
  value,
}: {
  readonly label: string
  readonly value: string
}) {
  return (
    <div>
      <dt className="text-muted-foreground">{label}</dt>
      <dd className="break-words">{value}</dd>
    </div>
  )
}
