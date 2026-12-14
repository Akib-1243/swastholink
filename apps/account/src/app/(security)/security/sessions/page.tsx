"use client"

import { ApiError } from "@swastholink/api-client"
import type {
  AccountAuditSummary,
  AccountSessionSummary,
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
import { Label } from "@swastholink/ui/components/label"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useCallback, useEffect, useState, type FormEvent } from "react"
import { apiClient } from "@/lib/api/client"

export default function SecuritySessionsPage() {
  const [sessions, setSessions] = useState<readonly AccountSessionSummary[]>([])
  const [activity, setActivity] = useState<readonly AccountAuditSummary[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)
  const [banner, setBanner] = useState<{
    tone: "success" | "error"
    title: string
  } | null>(null)
  const [needsConfirm, setNeedsConfirm] = useState(false)
  const [confirmPassword, setConfirmPassword] = useState("")
  const [actionPending, setActionPending] = useState(false)

  const reload = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    Promise.all([
      apiClient.platform.auth.sessions(),
      apiClient.platform.auth.securityActivity(1, 15),
    ])
      .then(([sessionList, activityPage]) => {
        if (active) {
          setSessions(sessionList)
          setActivity(activityPage.data)
        }
      })
      .catch(() => {
        if (active) {
          setError("Could not load sessions and security activity.")
        }
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  async function handleConfirmPassword(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setActionPending(true)
    setBanner(null)
    try {
      await apiClient.platform.auth.confirmPassword(confirmPassword)
      setConfirmPassword("")
      setNeedsConfirm(false)
      setBanner({
        tone: "success",
        title: "Identity confirmed. You may now revoke sessions.",
      })
    } catch (err) {
      setBanner({
        tone: "error",
        title:
          err instanceof ApiError
            ? err.message
            : "Password confirmation failed.",
      })
    } finally {
      setActionPending(false)
    }
  }

  async function handleRevokeOthers() {
    setActionPending(true)
    setBanner(null)
    try {
      const res = await apiClient.platform.auth.revokeOtherSessions()
      setBanner({
        tone: "success",
        title: `Revoked ${res.revokedCount} other session(s).`,
      })
      reload()
    } catch (err) {
      if (err instanceof ApiError && err.status === 403) {
        setNeedsConfirm(true)
        setBanner({
          tone: "error",
          title: "Please confirm your password before revoking sessions.",
        })
      } else {
        setBanner({
          tone: "error",
          title: "Unable to revoke other sessions.",
        })
      }
    } finally {
      setActionPending(false)
    }
  }

  async function handleRevokeOne(handle: string) {
    setActionPending(true)
    setBanner(null)
    try {
      await apiClient.platform.auth.revokeSession(handle)
      setBanner({ tone: "success", title: "Session revoked." })
      reload()
    } catch (err) {
      if (err instanceof ApiError && err.status === 403) {
        setNeedsConfirm(true)
        setBanner({
          tone: "error",
          title: "Please confirm your password before revoking sessions.",
        })
      } else {
        setBanner({ tone: "error", title: "Unable to revoke session." })
      }
    } finally {
      setActionPending(false)
    }
  }

  return (
    <div className="mx-auto max-w-4xl space-y-6">
      <PageHeader
        title="Sessions & Security Activity"
        description="Review active browser sessions and recent account security events."
        actions={
          <Button
            variant="outline"
            size="sm"
            disabled={actionPending || loading}
            onClick={handleRevokeOthers}
          >
            Sign out other sessions
          </Button>
        }
      />

      {banner ? <StatusBanner tone={banner.tone} title={banner.title} /> : null}

      {needsConfirm ? (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Confirm your password</CardTitle>
            <CardDescription>
              Recent authentication is required before revoking sessions.
            </CardDescription>
          </CardHeader>
          <form onSubmit={handleConfirmPassword} noValidate>
            <CardContent className="flex flex-col gap-3 sm:flex-row sm:items-end">
              <div className="flex-1 space-y-2">
                <Label htmlFor="stepup-password">Current password</Label>
                <PasswordInput
                  id="stepup-password"
                  autoComplete="current-password"
                  required
                  disabled={actionPending}
                  value={confirmPassword}
                  onChange={(e) => setConfirmPassword(e.target.value)}
                />
              </div>
              <Button type="submit" disabled={actionPending}>
                {actionPending ? "Confirming..." : "Confirm password"}
              </Button>
            </CardContent>
          </form>
        </Card>
      ) : null}

      {loading ? (
        <Skeleton className="h-56 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={reload} />
      ) : (
        <div className="grid gap-6 lg:grid-cols-2">
          <Card>
            <CardHeader>
              <CardTitle className="text-base">Active sessions</CardTitle>
              <CardDescription>
                Opaque session handles — session secrets are never exposed.
              </CardDescription>
            </CardHeader>
            <CardContent className="space-y-3">
              {sessions.map((item) => (
                <div
                  key={item.revocationHandle}
                  className="flex items-center justify-between gap-2 rounded-lg border px-3 py-2.5 text-sm"
                >
                  <div className="min-w-0">
                    <p className="truncate font-medium">{item.deviceLabel}</p>
                    <p className="text-xs text-muted-foreground">
                      Last active: {item.lastActiveAt}
                    </p>
                  </div>
                  {item.isCurrent ? (
                    <Badge variant="secondary">Current</Badge>
                  ) : (
                    <Button
                      variant="ghost"
                      size="xs"
                      disabled={actionPending}
                      onClick={() => handleRevokeOne(item.revocationHandle)}
                    >
                      Revoke
                    </Button>
                  )}
                </div>
              ))}
            </CardContent>
          </Card>

          <Card>
            <CardHeader>
              <CardTitle className="text-base">Security activity</CardTitle>
              <CardDescription>
                Sanitized audit trail for your account.
              </CardDescription>
            </CardHeader>
            <CardContent className="space-y-2">
              {activity.length === 0 ? (
                <p className="text-sm text-muted-foreground">
                  No recent security events recorded.
                </p>
              ) : (
                activity.map((event) => (
                  <div
                    key={event.id}
                    className="flex items-center justify-between gap-2 rounded-lg border px-3 py-2 text-xs"
                  >
                    <div className="min-w-0">
                      <p className="font-mono font-medium">{event.action}</p>
                      <p className="text-muted-foreground">
                        {event.occurredAt}
                      </p>
                    </div>
                    <Badge
                      variant={
                        event.outcome === "success"
                          ? "secondary"
                          : "destructive"
                      }
                    >
                      {event.outcome}
                    </Badge>
                  </div>
                ))
              )}
            </CardContent>
          </Card>
        </div>
      )}
    </div>
  )
}
