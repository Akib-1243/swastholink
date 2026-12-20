"use client"

import { Button } from "@swastholink/ui/components/button"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState } from "react"
import {
  useOrganizationStanding,
  useOrganizationStandingChange,
} from "../hooks/use-organization-lifecycle"

/** The reason codes `AuditService::GOVERNANCE` accepts — the route rejects anything else. */
export const lifecycleReasons = [
  "policy_violation",
  "security_review",
  "user_request",
  "administrative",
  "role_change",
  "cleanup",
  "resolved",
] as const

export type LifecycleReason = (typeof lifecycleReasons)[number]

export const lifecycleReasonLabels: Readonly<Record<LifecycleReason, string>> =
  {
    policy_violation: "Policy violation",
    security_review: "Security review",
    user_request: "Requested by the organization",
    administrative: "Administrative correction",
    role_change: "Ownership or role change",
    cleanup: "Cleanup",
    resolved: "Issue resolved",
  }

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The change was not saved."
}

function statusWord(status: string): string {
  return status.replaceAll("_", " ")
}

/**
 * Platform control over an organization's standing.
 *
 * `POST /platform/organizations/{id}/suspend` and `/restore` both demand a
 * `reasonCode`, so the reason is chosen before the action, not after. Suspension
 * stops dependent privileged access — workspace capability is read live by
 * `ProviderAccess` — and deletes no clinical history.
 */
export function OrganizationLifecycle({
  organizationId,
}: {
  readonly organizationId: string
}) {
  const [reason, setReason] = useState<LifecycleReason>("policy_violation")
  const [confirming, setConfirming] = useState<"suspend" | "restore" | null>(
    null
  )
  const [notice, setNotice] = useState<string | null>(null)

  const organization = useOrganizationStanding(organizationId)
  const change = useOrganizationStandingChange()

  function submit(verb: "suspend" | "restore") {
    change.mutate(
      { id: organizationId, action: verb, reasonCode: reason },
      {
        onSuccess: () => {
          setConfirming(null)
          setNotice(
            verb === "suspend"
              ? "Organization suspended. Its workspaces stop serving on the next request, and no clinical history was removed."
              : "Organization restored to its previous standing."
          )
          void organization.refetch()
        },
        onError: () => setConfirming(null),
      }
    )
  }

  if (organization.isPending) {
    return null
  }

  if (organization.isError) {
    return (
      <section className="space-y-3 rounded-md border border-border p-5">
        <h2 className="text-sm font-semibold">Standing</h2>
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(organization.error)}
        </p>
        <Button variant="outline" onClick={() => void organization.refetch()}>
          Try again
        </Button>
      </section>
    )
  }

  const data = organization.data
  const suspended = data.status === "suspended"

  return (
    <section className="space-y-4 rounded-md border border-border p-5">
      <div className="space-y-1">
        <h2 className="text-sm font-semibold">Standing</h2>
        <p className="text-xs text-muted-foreground">
          Suspension stops dependent privileged access. Nothing clinical is
          deleted.
        </p>
      </div>
      <div className="flex flex-wrap items-baseline justify-between gap-2">
        <p className="text-sm font-semibold">{data.name}</p>
        <span
          className={
            suspended
              ? "rounded-full border border-destructive/50 px-2 py-0.5 text-xs text-destructive"
              : "rounded-full border border-border px-2 py-0.5 text-xs"
          }
        >
          {statusWord(data.status)}
        </span>
      </div>

      <label
        className="block space-y-1.5 text-sm font-medium"
        htmlFor="lifecycle-reason"
      >
        <span>Reason for this change</span>
        <NativeSelect
          id="lifecycle-reason"
          value={reason}
          disabled={change.isPending}
          onChange={(event) => setReason(event.target.value as LifecycleReason)}
        >
          {lifecycleReasons.map((value) => (
            <NativeSelectOption key={value} value={value}>
              {lifecycleReasonLabels[value]}
            </NativeSelectOption>
          ))}
        </NativeSelect>
      </label>

      {change.error === null || change.error === undefined ? null : (
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(change.error)}
        </p>
      )}
      {notice === null ? null : (
        <p role="status" className="text-sm text-primary">
          {notice}
        </p>
      )}

      {confirming === null ? (
        <Button
          variant={suspended ? "default" : "outline"}
          onClick={() => setConfirming(suspended ? "restore" : "suspend")}
        >
          {suspended
            ? "Restore this organization"
            : "Suspend this organization"}
        </Button>
      ) : (
        <div className="space-y-2">
          <p className="text-sm">
            {confirming === "suspend"
              ? "Suspend this organization? Its workspaces stop serving on the next request. Staff keep their own accounts and no record is deleted."
              : "Restore this organization to its previous standing?"}
          </p>
          <div className="flex flex-wrap gap-2">
            <Button
              disabled={change.isPending}
              onClick={() => submit(confirming)}
            >
              {change.isPending
                ? "Saving…"
                : confirming === "suspend"
                  ? `Confirm suspend (${lifecycleReasonLabels[reason]})`
                  : `Confirm restore (${lifecycleReasonLabels[reason]})`}
            </Button>
            <Button variant="outline" onClick={() => setConfirming(null)}>
              Cancel
            </Button>
          </div>
        </div>
      )}

      <p className="text-xs text-muted-foreground">
        Both actions are audited with the reason above. A suspended organization
        cannot be approved in a verification request: the decide path refuses
        while its status is not active.
      </p>
    </section>
  )
}
