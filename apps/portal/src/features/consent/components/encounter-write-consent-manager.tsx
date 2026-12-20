"use client"

import type { Consent, ConsentScope } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import { Label } from "@swastholink/ui/components/label"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { recordKindLabels } from "@/lib/clinical/record-kind-labels"
import { useGrantConsent } from "../hooks/use-grant-consent"
import { useRevokeConsent } from "../hooks/use-revoke-consent"
import type { ConsentScopeInput } from "../types/consent"
import { formatConsentExpiry } from "../utils/consent-display"

type ReplacementStatus = "idle" | "revoked" | "withdrawn" | "complete"

function scopeKey(scope: ConsentScope): string {
  return scope.recordKind !== null
    ? `kind:${scope.recordKind}`
    : `record:${scope.recordId}`
}

function toScopeInput(scope: ConsentScope): ConsentScopeInput | null {
  if (scope.recordKind !== null) {
    return { recordKind: scope.recordKind, action: "read" }
  }
  if (scope.recordId !== null) {
    return { recordId: scope.recordId, action: "read" }
  }
  return null
}

function scopeLabel(scope: ConsentScope): string {
  if (scope.recordKind !== null) {
    return recordKindLabels[scope.recordKind]
  }
  return scope.recordId === null
    ? "Unrecognized record"
    : `Individual record ${scope.recordId}`
}

export function EncounterWriteConsentManager({
  consent,
}: {
  readonly consent: Consent
}) {
  const router = useRouter()
  const revoke = useRevokeConsent()
  const grant = useGrantConsent()
  const [formOpen, setFormOpen] = useState(false)
  const [confirmed, setConfirmed] = useState(false)
  const [pending, setPending] = useState(false)
  const [status, setStatus] = useState<ReplacementStatus>("idle")
  const [error, setError] = useState<string | null>(null)
  const [statusMessage, setStatusMessage] = useState<string | null>(null)
  const [selectedReadScopeKeys, setSelectedReadScopeKeys] = useState<
    ReadonlySet<string>
  >(() => new Set(consent.scopes.map(scopeKey)))

  const selectedReadScopes = consent.scopes.filter((scope) =>
    selectedReadScopeKeys.has(scopeKey(scope))
  )

  function toggleReadScope(scope: ConsentScope, checked: boolean) {
    setSelectedReadScopeKeys((current) => {
      const next = new Set(current)
      if (checked) {
        next.add(scopeKey(scope))
      } else {
        next.delete(scopeKey(scope))
      }
      return next
    })
    setConfirmed(false)
  }

  async function withdrawOnly() {
    setPending(true)
    setError(null)
    setStatusMessage(null)
    try {
      await revoke.mutateAsync(consent.id)
      setStatus("withdrawn")
      setStatusMessage("This consent has been withdrawn.")
      router.refresh()
    } catch {
      setError(
        "This consent could not be withdrawn. Please try again in a moment."
      )
    } finally {
      setPending(false)
    }
  }

  async function replaceConsent(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (!confirmed || pending || status === "complete") {
      return
    }

    const recipientId = consent.recipient.id
    const scopes = selectedReadScopes
      .map(toScopeInput)
      .filter((scope): scope is ConsentScopeInput => scope !== null)
    if (recipientId === null || scopes.length !== selectedReadScopes.length) {
      setError(
        "The consent details are incomplete. Refresh the page before trying again."
      )
      return
    }

    const recipient =
      consent.recipient.kind === "workspace"
        ? { recipientWorkspaceId: recipientId }
        : { recipientProfessionalId: recipientId }

    setPending(true)
    setError(null)
    setStatusMessage(null)
    let previousConsentRevoked = status === "revoked"

    try {
      if (!previousConsentRevoked) {
        await revoke.mutateAsync(consent.id)
        previousConsentRevoked = true
        setStatus("revoked")
      }

      await grant.mutateAsync({
        patientId: consent.patient.id,
        purpose: "treatment",
        validUntil: consent.validUntil,
        scopes: [
          ...scopes,
          { recordKind: "encounter", action: "write" },
          { recordKind: "clinical_note", action: "write" },
          { recordKind: "prescription", action: "write" },
        ],
        ...recipient,
      })
      setStatus("complete")
      setStatusMessage(
        "Encounter, clinical note, and prescription write access has been granted."
      )
      router.refresh()
    } catch {
      if (previousConsentRevoked) {
        setStatus("revoked")
        setError(
          "The read-only consent has been withdrawn, but the new write access was not granted. Retry the grant; the old consent will not be withdrawn again."
        )
      } else {
        setError(
          "The read-only consent could not be withdrawn, so no new grant was sent. Please try again."
        )
      }
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="space-y-3">
      {status === "idle" ? (
        <div className="flex flex-wrap gap-2">
          <Button
            loading={pending}
            type="button"
            variant="outline"
            onClick={withdrawOnly}
            disabled={pending}
            className="min-h-11 sm:min-h-8"
          >
            {pending ? "Withdrawing..." : "Withdraw consent"}
          </Button>
          <Button
            type="button"
            variant="outline"
            onClick={() => {
              setFormOpen((open) => !open)
              setError(null)
            }}
            disabled={pending}
            className="min-h-11 sm:min-h-8"
          >
            {formOpen
              ? "Close grant review"
              : "Grant visit, note, and prescription access"}
          </Button>
        </div>
      ) : null}

      {status === "revoked" ? (
        <p className="text-sm text-muted-foreground">
          The previous consent is withdrawn. Retry will only create the new
          grant.
        </p>
      ) : null}

      {formOpen && status !== "complete" && status !== "withdrawn" ? (
        <form
          onSubmit={replaceConsent}
          className="space-y-4 rounded-2xl bg-muted/20 bg-muted/40 p-4"
        >
          <div className="space-y-1">
            <h3 className="font-medium">
              Review visit, note, and prescription access
            </h3>
            <p className="text-sm text-muted-foreground">
              The current read-only treatment consent will be withdrawn before
              this replacement is created. Read access will be limited to the
              scopes you keep selected.
            </p>
          </div>

          <dl className="grid gap-2 text-sm sm:grid-cols-[auto_1fr]">
            <dt className="font-medium">Recipient</dt>
            <dd>{consent.recipient.name ?? "An unnamed provider"}</dd>
            <dt className="font-medium">Purpose</dt>
            <dd>Treatment</dd>
            <dt className="font-medium">Expires</dt>
            <dd>{formatConsentExpiry(consent.validUntil)}</dd>
          </dl>

          <fieldset
            disabled={pending || status === "revoked"}
            className="space-y-2"
          >
            <legend className="font-medium">Read access to keep</legend>
            {consent.scopes.map((scope, index) => {
              const id = `${consent.id}-read-scope-${index}`
              return (
                <div key={scopeKey(scope)} className="flex items-start gap-2">
                  <Checkbox
                    id={id}
                    checked={selectedReadScopeKeys.has(scopeKey(scope))}
                    onCheckedChange={(checked) =>
                      toggleReadScope(scope, checked === true)
                    }
                    disabled={pending || status === "revoked"}
                    className="mt-1"
                  />
                  <Label htmlFor={id} className="text-sm">
                    {scopeLabel(scope)}
                  </Label>
                </div>
              )
            })}
          </fieldset>

          <div className="space-y-1 text-sm">
            <p className="font-medium">Write access</p>
            <p>Encounters, clinical notes, and prescriptions</p>
          </div>

          <div className="flex items-start gap-2">
            <Checkbox
              id={`${consent.id}-confirm-clinical-write`}
              checked={confirmed}
              onCheckedChange={(checked) => setConfirmed(checked === true)}
              disabled={pending || status === "revoked"}
              className="mt-1"
            />
            <Label
              htmlFor={`${consent.id}-confirm-clinical-write`}
              className="text-sm"
            >
              I confirm withdrawing the current consent and granting these
              permissions to this recipient.
            </Label>
          </div>

          <Button
            loading={pending}
            type="submit"
            disabled={pending || !confirmed}
            className="min-h-11 sm:min-h-8"
          >
            {pending
              ? "Updating consent..."
              : status === "revoked"
                ? "Retry clinical write grant"
                : "Withdraw and grant access"}
          </Button>
        </form>
      ) : null}

      {error ? (
        <p
          role="alert"
          className="flex items-start gap-2 rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
        >
          <icons.alert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
          {error}
        </p>
      ) : null}
      {statusMessage ? (
        <p
          role="status"
          className="rounded-xl bg-muted/40 px-3 py-2 text-sm text-muted-foreground"
        >
          {statusMessage}
        </p>
      ) : null}
    </div>
  )
}
