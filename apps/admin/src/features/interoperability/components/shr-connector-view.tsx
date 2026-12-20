"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { ShrSubmission } from "@swastholink/contracts"
import {
  useRetryShrSubmission,
  useShrStatus,
  useShrSubmissions,
} from "../hooks/use-shr-connector"

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }
  return "The request could not be completed."
}

function when(value: string | null): string {
  if (value === null) {
    return "Not yet"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return value
  }
  return date.toLocaleString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
    timeStyle: "short",
  })
}

function statusWord(status: ShrSubmission["status"]): string {
  if (status === "sent") return "Sent"
  if (status === "failed") return "Failed"
  return "Pending"
}

/**
 * The outbound Shared Health Record connector.
 *
 * `config/interoperability.php` keeps it off until DGHS approves an endpoint and
 * onboarding: the mapping is built and tested, nothing is sent while `enabled` is
 * false, and create/retry answer 503. That decision is correct and was invisible
 * without this panel — an operator could not tell a deliberate shutdown from a
 * broken integration. Disabled is reported as a state with a reason, not an error.
 */
export function ShrConnectorView() {
  const status = useShrStatus()
  const submissions = useShrSubmissions()
  const retry = useRetryShrSubmission()

  const state = status.data

  return (
    <div className="space-y-6">
      <section className="space-y-4 rounded-md border border-border p-5">
        <div className="space-y-1">
          <h2 className="text-sm font-semibold">Shared Health Record</h2>
          <p className="text-xs text-muted-foreground">
            The outbound national connector. Its mapping is built and tested;
            whether anything is actually sent is decided by configuration, not
            by this screen.
          </p>
        </div>

        {status.isPending ? (
          <Skeleton className="h-16 w-full" />
        ) : status.isError ? (
          <div className="space-y-2">
            <p role="alert" className="text-sm text-destructive">
              {reasonFor(status.error)}
            </p>
            <Button variant="outline" onClick={() => void status.refetch()}>
              Try again
            </Button>
          </div>
        ) : state === undefined ? null : (
          <>
            <dl className="grid gap-3 sm:grid-cols-3">
              <div className="space-y-1">
                <dt className="text-xs text-muted-foreground">Connector</dt>
                <dd className="text-sm font-semibold">
                  {state.enabled ? (
                    <Badge>Enabled</Badge>
                  ) : (
                    <Badge variant="outline">Disabled</Badge>
                  )}
                </dd>
              </div>
              <div className="space-y-1">
                <dt className="text-xs text-muted-foreground">Endpoint</dt>
                <dd className="text-sm font-semibold">
                  {state.endpointConfigured ? "Configured" : "Not configured"}
                </dd>
              </div>
              <div className="space-y-1">
                <dt className="text-xs text-muted-foreground">
                  FHIR implementation guide
                </dt>
                <dd className="text-sm font-semibold tabular-nums">
                  bd.fhir.core {state.igVersion}
                </dd>
              </div>
            </dl>

            {state.enabled ? null : (
              <p className="text-sm text-muted-foreground">
                Nothing is being sent to the national record while the connector
                is disabled. This is the intended state until the Directorate
                General of Health Services approves an endpoint, not a fault:
                submitting or retrying now will be refused with a
                service-unavailable answer.
              </p>
            )}
          </>
        )}
      </section>

      <section className="space-y-3">
        <div className="space-y-1">
          <h2 className="text-sm font-semibold">Submissions</h2>
          <p className="text-xs text-muted-foreground">
            What was handed to the national connector, with the digest of the
            bundle that was sent.
          </p>
        </div>

        {retry.error === null || retry.error === undefined ? null : (
          <p role="alert" className="text-sm text-destructive">
            {reasonFor(retry.error)}
          </p>
        )}

        {submissions.isPending ? (
          <Skeleton className="h-24 w-full" />
        ) : submissions.isError ? (
          <div className="space-y-2">
            <p role="alert" className="text-sm text-destructive">
              {reasonFor(submissions.error)}
            </p>
            <Button
              variant="outline"
              onClick={() => void submissions.refetch()}
            >
              Try again
            </Button>
          </div>
        ) : submissions.data.data.length === 0 ? (
          <p className="rounded-md border border-border p-5 text-sm text-muted-foreground">
            No submission has been recorded yet.
          </p>
        ) : (
          <ul className="space-y-2">
            {submissions.data.data.map((submission) => (
              <li
                key={submission.id}
                className="rounded-md border border-border p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <div className="min-w-0 space-y-1">
                    <p className="text-sm font-semibold">
                      <Badge variant="outline">
                        {statusWord(submission.status)}
                      </Badge>{" "}
                      <span className="tabular-nums">
                        {submission.resourceCount}
                      </span>{" "}
                      resources
                    </p>
                    <p className="text-xs text-muted-foreground">
                      Submitted {when(submission.submittedAt)} · attempt{" "}
                      {submission.attempts}
                      {submission.responseCode === null
                        ? ""
                        : " · HTTP " + submission.responseCode}
                    </p>
                    {submission.bundleDigest === null ? null : (
                      <p className="truncate text-xs text-muted-foreground">
                        Bundle digest {submission.bundleDigest.slice(0, 24)}
                      </p>
                    )}
                    {submission.errorCode === null ? null : (
                      <p className="text-xs text-destructive">
                        {submission.errorCode}
                        {submission.errorDetail === null
                          ? ""
                          : " — " + submission.errorDetail}
                      </p>
                    )}
                  </div>

                  {submission.status === "failed" ? (
                    <Button
                      variant="outline"
                      disabled={retry.isPending}
                      onClick={() => retry.mutate(submission.id)}
                    >
                      {retry.isPending ? "Retrying..." : "Retry"}
                    </Button>
                  ) : null}
                </div>
              </li>
            ))}
          </ul>
        )}
      </section>
    </div>
  )
}
