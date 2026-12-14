"use client"

import { useCallback, useEffect, useState, type FormEvent } from "react"
import { ApiError } from "@swastholink/api-client"
import type {
  AccountAuditSummary,
  AccountIdentity,
  OffsetPage,
} from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { PasswordInput } from "@swastholink/ui/components/password-input"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { apiClient } from "@/lib/api/client"

type View = "accounts" | "audit" | "roles"
type Row = AccountIdentity | AccountAuditSummary
const titles = {
  accounts: "User accounts",
  audit: "Audit events",
  roles: "Platform roles",
}
const { auth, governance, audit } = apiClient.platform

export function RestrictedDirectory({
  view,
  actorId,
}: {
  view: View
  actorId: string
}) {
  const [page, setPage] = useState<OffsetPage<Row> | null>(null)
  const [error, setError] = useState("")
  const [notice, setNotice] = useState("")
  const [busy, setBusy] = useState(true)

  const requestPage = useCallback(
    (number: number): Promise<OffsetPage<Row>> =>
      view === "audit" ? audit.list(number) : governance.accounts(number),
    [view]
  )
  useEffect(() => {
    let active = true
    requestPage(1)
      .then((result) => {
        if (active) setPage(result)
      })
      .catch((err: unknown) => {
        if (active)
          setError(
            err instanceof ApiError && err.status === 403
              ? "Confirm your password to refresh access."
              : "The directory could not be loaded. Try again."
          )
      })
      .finally(() => {
        if (active) setBusy(false)
      })
    return () => {
      active = false
    }
  }, [requestPage])

  async function load(number: number) {
    setPage(await requestPage(number))
  }

  async function run(operation: () => Promise<void>) {
    setBusy(true)
    setError("")
    setNotice("")
    try {
      await operation()
    } catch (err) {
      if (err instanceof ApiError && (err.status === 401 || err.status === 403))
        setPage(null)
      setError(
        err instanceof ApiError
          ? err.message
          : "The action could not be completed."
      )
    } finally {
      setBusy(false)
    }
  }
  function unlock(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const password = String(new FormData(event.currentTarget).get("password"))
    event.currentTarget.reset()
    void run(async () => {
      await auth.confirmPassword(password)
      await load(1)
    })
  }

  function manage(event: FormEvent<HTMLFormElement>, user: AccountIdentity) {
    event.preventDefault()
    const values = new FormData(event.currentTarget)
    const action = user.status === "active" ? "suspend" : "restore"
    const role = String(values.get("role"))
    const operation = values.get("operation") === "grant" ? "grant" : "revoke"
    const label = view === "roles" ? operation + " " + role : action
    if (!window.confirm("Confirm " + label + " for " + user.email + "?")) return
    void run(async () => {
      if (view === "roles")
        await governance.changeRole(user.id, operation, role)
      else
        await governance.changeAccount(
          user.id,
          action,
          action === "suspend" ? "security_review" : "resolved"
        )
      setNotice("Account updated.")
      await load(page?.meta.page ?? 1)
    })
  }
  return (
    <section className="mx-auto max-w-5xl space-y-5 p-6">
      <PageHeader
        title={titles[view]}
        description={
          view === "audit"
            ? "Activity over the last seven days. Access to this directory is recorded."
            : view === "roles"
              ? "Grant or revoke a fixed platform role for a verified account."
              : "Suspending an account signs it out across all devices."
        }
      />
      {error && <StatusBanner tone="error" title={error} />}
      {notice && <StatusBanner tone="success" title={notice} />}
      {busy && (
        <p role="status" className="text-sm text-muted-foreground">
          Updating…
        </p>
      )}
      {!page && !busy && (
        <form className="grid max-w-sm gap-3" onSubmit={unlock}>
          <label className="grid gap-2 text-sm">
            Current password
            <PasswordInput
              name="password"
              required
              autoComplete="current-password"
            />
          </label>
          <Button type="submit">Confirm password</Button>
        </form>
      )}
      {page && (
        <Card>
          <CardContent>
            {!page.data.length && <p>No results.</p>}
            <ul className="divide-y">
              {page.data.map((row) => (
                <li
                  key={row.id}
                  className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm"
                >
                  {"action" in row ? (
                    <>
                      <div>
                        <strong>{row.action}</strong>
                        <p className="text-muted-foreground">
                          {row.occurredAt} · {row.outcome}
                        </p>
                      </div>
                      <details>
                        <summary className="cursor-pointer">
                          Event details
                        </summary>
                        <p className="break-all">
                          {row.targetType} {row.targetId} {row.reasonCode}
                        </p>
                      </details>
                    </>
                  ) : (
                    <>
                      <div>
                        <strong>{row.name}</strong> · {row.status}
                        <p className="break-all text-muted-foreground">
                          {row.email}
                        </p>
                      </div>
                      {row.id !== actorId && row.status !== "closed" && (
                        <form
                          onSubmit={(e) => manage(e, row)}
                          className="flex flex-wrap items-center gap-2"
                        >
                          {view === "roles" && (
                            <>
                              <select
                                name="operation"
                                aria-label="Role action"
                                className="rounded border bg-background p-2"
                              >
                                <option value="grant">Grant</option>
                                <option value="revoke">Revoke</option>
                              </select>
                              <select
                                name="role"
                                aria-label="Platform role"
                                className="rounded border bg-background p-2"
                              >
                                <option value="audit_reader">
                                  Audit reader
                                </option>
                                <option value="platform_reviewer">
                                  Reviewer
                                </option>
                                <option value="platform_admin">
                                  Administrator
                                </option>
                              </select>
                            </>
                          )}
                          <Button
                            type="submit"
                            variant="outline"
                            disabled={busy}
                          >
                            {view === "roles"
                              ? "Apply"
                              : row.status === "active"
                                ? "Suspend for review"
                                : "Restore account"}
                          </Button>
                        </form>
                      )}
                    </>
                  )}
                </li>
              ))}
            </ul>
            <div className="mt-4 flex items-center justify-between gap-2 text-sm">
              <Button
                variant="outline"
                disabled={busy || page.meta.page <= 1}
                onClick={() => void run(() => load(page.meta.page - 1))}
              >
                Previous
              </Button>
              Page {page.meta.page}
              <Button
                variant="outline"
                disabled={
                  busy || page.meta.page * page.meta.perPage >= page.meta.total
                }
                onClick={() => void run(() => load(page.meta.page + 1))}
              >
                Next
              </Button>
            </div>
          </CardContent>
        </Card>
      )}
    </section>
  )
}
