"use client"

import { useQuery } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { providerRequests } from "@/lib/api/provider-requests"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

/**
 * The reason codes `VerificationController::reject` accepts. Kept in the same
 * order and spelling as the server so a new code shows up as itself rather than
 * as a blank.
 */
export const rejectionReasons = [
  "incomplete",
  "invalid_document",
  "duplicate",
  "expired",
  "policy_violation",
] as const

export type RejectionReason = (typeof rejectionReasons)[number]

/** What the professional should do about each reason. */
const remedy: Readonly<Record<RejectionReason, string>> = {
  incomplete:
    "Something was missing from the evidence. Add what was asked for and send it again.",
  invalid_document:
    "The document could not be accepted. Upload a legible copy of the original.",
  duplicate:
    "This credential is already on record. You do not need to submit it twice.",
  expired:
    "The credential had expired. Add the renewed one instead of resubmitting this.",
  policy_violation:
    "This does not meet the requirements. Contact support if you believe that is wrong.",
}

export interface CredentialSummary {
  readonly issuer: string
  readonly credentialType: string
  readonly identifier: string
}

export interface VerificationRequest {
  readonly id: string
  readonly subjectType: "professional" | "organization"
  readonly subjectName: string
  readonly status: "submitted" | "approved" | "rejected"
  readonly reasonCode: RejectionReason | string | null
  readonly professionalCredentialId: string | null
  readonly credential: CredentialSummary | null
  readonly decisionAt: string | null
  readonly createdAt: string | null
}

interface RequestPage {
  readonly data: readonly VerificationRequest[]
}

/* -------------------------------------------------------------------- api */

/**
 * The signed-in person's own verification requests.
 *
 * `VerificationController::index` scopes the list with `paginateForUser`, so a
 * professional receives only what concerns them; the same route serves the
 * operator queue for an operator.
 */
export const verificationApi = {
  mine() {
    return providerRequests.get<RequestPage>(`${ROOT}/verification-requests`, {
      query: { subjectType: "professional", perPage: 50 },
    })
  },
}

/* ---------------------------------------------------------------- helpers */

export function reasonLabel(reason: string | null): string {
  if (reason === null) {
    return "No reason was recorded."
  }

  return reason.replaceAll("_", " ")
}

export function reasonRemedy(reason: string | null): string {
  if (reason === null) {
    return "Contact support and quote the credential below."
  }

  return (
    remedy[reason as RejectionReason] ??
    "Contact support and quote the credential below."
  )
}

/** The most recent request for one credential, which is the one that counts. */
export function latestPerCredential(
  requests: readonly VerificationRequest[]
): readonly VerificationRequest[] {
  const byCredential = new Map<string, VerificationRequest>()

  for (const request of requests) {
    const key = request.professionalCredentialId ?? request.id
    const existing = byCredential.get(key)

    if (existing === undefined) {
      byCredential.set(key, request)
      continue
    }

    const existingAt = Date.parse(existing.createdAt ?? "")
    const requestAt = Date.parse(request.createdAt ?? "")

    if (
      Number.isNaN(existingAt) ||
      (!Number.isNaN(requestAt) && requestAt > existingAt)
    ) {
      byCredential.set(key, request)
    }
  }

  return [...byCredential.values()]
}

function when(value: string | null): string {
  if (value === null || value.length === 0) {
    return "Not decided yet"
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

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "Your verification requests could not be loaded."
}

const statusWords: Readonly<Record<string, string>> = {
  submitted: "Waiting for review",
  approved: "Approved",
  rejected: "Rejected",
}

function Badge({ status }: { readonly status: string }) {
  const tone =
    status === "rejected"
      ? "border-destructive/50 text-destructive"
      : status === "approved"
        ? "border-primary/40 text-primary"
        : "border-border"

  return (
    <span className={`rounded-full border px-2 py-0.5 text-xs ${tone}`}>
      {statusWords[status] ?? status.replaceAll("_", " ")}
    </span>
  )
}

/* ------------------------------------------------------------------ panel */

/**
 * Why each credential stands where it does.
 *
 * A rejected credential shows the reason the reviewer recorded and what to do
 * about it; the reason is read from the verification request, which is where the
 * server keeps it — the credential itself carries only its status.
 */
export function VerificationStatus() {
  const requests = useQuery({
    queryKey: ["provider", "verification-requests"],
    queryFn: verificationApi.mine,
  })

  if (requests.isPending) {
    return null
  }

  if (requests.isError) {
    return (
      <div className="space-y-2 rounded-md border border-border p-5">
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(requests.error)}
        </p>
        <Button variant="outline" onClick={() => void requests.refetch()}>
          Try again
        </Button>
      </div>
    )
  }

  const latest = latestPerCredential(requests.data.data)
  const rejected = latest.filter((request) => request.status === "rejected")

  if (rejected.length === 0) {
    return null
  }

  return (
    <div className="space-y-3 rounded-md border border-destructive/40 p-5">
      <div className="space-y-1">
        <h2 className="text-sm font-semibold">
          {rejected.length === 1
            ? "One credential was not accepted"
            : `${rejected.length} credentials were not accepted`}
        </h2>
        <p className="text-sm text-muted-foreground">
          Your profile stays unpublished until a credential is approved. Here is
          what the reviewer recorded and what to do next.
        </p>
      </div>

      <ul className="space-y-3">
        {rejected.map((request) => (
          <li
            key={request.id}
            className="space-y-1 rounded-md border border-border bg-card p-4"
          >
            <div className="flex flex-wrap items-baseline justify-between gap-2">
              <p className="text-sm font-semibold">
                {request.credential === null
                  ? "Credential"
                  : `${request.credential.issuer} · ${request.credential.credentialType.replaceAll("_", " ")}`}
              </p>
              <Badge status={request.status} />
            </div>

            {request.credential === null ? null : (
              <p className="text-xs text-muted-foreground">
                Registration {request.credential.identifier}
              </p>
            )}

            <p className="text-sm">
              <span className="font-medium">Reason: </span>
              {reasonLabel(request.reasonCode)}
            </p>
            <p className="text-sm text-muted-foreground">
              {reasonRemedy(request.reasonCode)}
            </p>
            <p className="text-xs text-muted-foreground">
              Decided {when(request.decisionAt)}
            </p>
          </li>
        ))}
      </ul>

      <p className="text-xs text-muted-foreground">
        A rejected credential can be corrected and submitted again from the list
        below. A duplicate or expired one is better replaced than resubmitted.
      </p>
    </div>
  )
}

/** Every request the professional has made, newest first, for the record. */
export function VerificationHistory() {
  const requests = useQuery({
    queryKey: ["provider", "verification-requests"],
    queryFn: verificationApi.mine,
  })

  if (requests.isPending) {
    return <p className="text-sm text-muted-foreground">Loading…</p>
  }

  if (requests.isError) {
    return (
      <p role="alert" className="text-sm text-destructive">
        {reasonFor(requests.error)}
      </p>
    )
  }

  const latest = latestPerCredential(requests.data.data)

  return (
    <div className="space-y-3">
      {latest.length === 0 ? (
        <EmptyState
          icon="clipboard-check"
          title="No verification requests yet"
          description="Submitting a credential sends it for review; its outcome appears here."
        />
      ) : (
        <ul className="space-y-3">
          {latest.map((request) => (
            <li
              key={request.id}
              className="rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <p className="text-sm font-semibold">
                  {request.credential === null
                    ? "Credential"
                    : `${request.credential.issuer} · ${request.credential.credentialType.replaceAll("_", " ")}`}
                </p>
                <Badge status={request.status} />
              </div>
              <p className="mt-1 text-xs text-muted-foreground">
                Sent {when(request.createdAt)} · decided{" "}
                {when(request.decisionAt)}
                {request.status === "rejected"
                  ? ` · ${reasonLabel(request.reasonCode)}`
                  : ""}
              </p>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}
