"use client"

import { useMutation, useQueryClient } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState } from "react"
import { FormField } from "@/components/shared/form-field"
import { providerRequests } from "@/lib/api/provider-requests"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

/** The only reasons the server accepts on a correction. */
export const amendmentReasons = [
  "wrong_time",
  "wrong_patient",
  "duplicate",
  "incorrect_entry",
  "additional_information",
  "status_change",
] as const

export type AmendmentReason = (typeof amendmentReasons)[number]

export const amendmentReasonLabels: Readonly<Record<AmendmentReason, string>> =
  {
    wrong_time: "Wrong time",
    wrong_patient: "Wrong patient",
    duplicate: "Duplicate",
    incorrect_entry: "Incorrect entry",
    additional_information: "Additional information",
    status_change: "Status change",
  }

export interface CorrectionField {
  /** The request field name, e.g. `body`, `display`, `title`. */
  readonly key: string
  readonly label: string
  readonly kind: "text" | "textarea" | "select"
  readonly value: string
  readonly options?: readonly string[]
}

/**
 * Corrects one clinical entry.
 *
 * The server takes either the changed fields or `enteredInError`, never both, and
 * always with `version` and `reasonCode`. A correction stores what the entry said
 * before; nothing is overwritten in place.
 */
export const correctionApi = {
  amend(resource: string, entryId: string, body: Record<string, unknown>) {
    return providerRequests.request(
      "POST",
      `${ROOT}/${resource}/${encodeURIComponent(entryId)}/amendments`,
      { body }
    )
  },
}

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The correction was not saved."
}

/* ---------------------------------------------------------------- history */

export interface AmendmentRow {
  readonly reasonCode: string
  readonly previousEventAt: string
  readonly previousStatus?: string
  readonly amendedAt: string
  readonly amendedBy: string | null
}

/** What an entry said before each correction. Rows are never changed. */
export function AmendmentHistory({
  amendments,
}: {
  readonly amendments: readonly AmendmentRow[] | undefined
}) {
  if (amendments === undefined || amendments.length === 0) {
    return null
  }

  return (
    <details className="mt-2 rounded-md border border-border p-3">
      <summary className="cursor-pointer text-xs font-semibold">
        {amendments.length} correction{amendments.length === 1 ? "" : "s"}
      </summary>
      <ol className="mt-2 space-y-2">
        {amendments.map((amendment, index) => (
          <li key={`${amendment.amendedAt}-${index}`} className="text-xs">
            <span className="font-medium">
              {amendmentReasonLabels[amendment.reasonCode as AmendmentReason] ??
                amendment.reasonCode}
            </span>{" "}
            ·{" "}
            {new Date(amendment.amendedAt).toLocaleString("en-GB", {
              timeZone: "Asia/Dhaka",
              dateStyle: "medium",
              timeStyle: "short",
            })}
            {amendment.previousStatus === undefined
              ? ""
              : ` · was ${amendment.previousStatus}`}
          </li>
        ))}
      </ol>
    </details>
  )
}

/* ---------------------------------------------------------------- panel */

/**
 * A disclosure that opens the correction form for one entry.
 *
 * `resource` is the API resource that owns the entry (`clinical-notes`,
 * `diagnoses`, `prescriptions`, `diagnostic-results`, …); the amendment route is
 * always `/{resource}/{id}/amendments`.
 */
export function CorrectionPanel({
  resource,
  entryId,
  version,
  fields,
  queryKey,
  label = "Correct this entry",
  allowEnteredInError = true,
}: {
  readonly resource: string
  readonly entryId: string
  readonly version: number
  readonly fields: readonly CorrectionField[]
  readonly queryKey: readonly unknown[]
  readonly label?: string
  readonly allowEnteredInError?: boolean
}) {
  const client = useQueryClient()
  const [open, setOpen] = useState(false)
  const [reason, setReason] = useState<AmendmentReason>("incorrect_entry")
  const [draft, setDraft] = useState<Record<string, string>>(() =>
    Object.fromEntries(fields.map((field) => [field.key, field.value]))
  )
  const [notice, setNotice] = useState<string | null>(null)
  const [confirmingError, setConfirmingError] = useState(false)

  const save = useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      correctionApi.amend(resource, entryId, body),
    onSuccess: () => {
      setNotice("Correction saved. The previous version is kept as history.")
      void client.invalidateQueries({ queryKey })
      setConfirmingError(false)
    },
  })

  const changed = fields.filter(
    (field) => (draft[field.key] ?? field.value) !== field.value
  )

  function submitChanges(): void {
    setNotice(null)
    const patch: Record<string, unknown> = {
      version,
      reasonCode: reason,
    }
    for (const field of changed) {
      const value = (draft[field.key] ?? "").trim()
      patch[field.key] = field.kind === "select" ? value : value
    }
    save.mutate(patch)
  }

  function submitEnteredInError(): void {
    setNotice(null)
    save.mutate({ version, reasonCode: reason, enteredInError: true })
  }

  if (!open) {
    return (
      <div className="mt-2">
        <Button variant="outline" onClick={() => setOpen(true)}>
          {label}
        </Button>
      </div>
    )
  }

  return (
    <div className="mt-3 space-y-3 rounded-md border border-border p-4">
      <p className="text-sm font-semibold">Correct this entry</p>
      <p className="text-xs text-muted-foreground">
        The entry is never overwritten. What it says now is stored as a
        correction, with your reason and the version you read ({version}).
      </p>

      {fields.map((field) => (
        <FormField
          key={field.key}
          id={`amend-${entryId}-${field.key}`}
          label={field.label}
        >
          {field.kind === "textarea" ? (
            <Textarea
              id={`amend-${entryId}-${field.key}`}
              value={draft[field.key] ?? field.value}
              disabled={save.isPending}
              onChange={(event) =>
                setDraft((current) => ({
                  ...current,
                  [field.key]: event.target.value,
                }))
              }
            />
          ) : field.kind === "select" ? (
            <NativeSelect
              id={`amend-${entryId}-${field.key}`}
              value={draft[field.key] ?? field.value}
              disabled={save.isPending}
              onChange={(event) =>
                setDraft((current) => ({
                  ...current,
                  [field.key]: event.target.value,
                }))
              }
            >
              {(field.options ?? []).map((option) => (
                <NativeSelectOption key={option} value={option}>
                  {option.replaceAll("_", " ")}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          ) : (
            <Input
              id={`amend-${entryId}-${field.key}`}
              value={draft[field.key] ?? field.value}
              disabled={save.isPending}
              onChange={(event) =>
                setDraft((current) => ({
                  ...current,
                  [field.key]: event.target.value,
                }))
              }
            />
          )}
        </FormField>
      ))}

      <FormField
        id={`amend-reason-${entryId}`}
        label="Why it is being corrected"
      >
        <NativeSelect
          id={`amend-reason-${entryId}`}
          value={reason}
          disabled={save.isPending}
          onChange={(event) => setReason(event.target.value as AmendmentReason)}
        >
          {amendmentReasons.map((value) => (
            <NativeSelectOption key={value} value={value}>
              {amendmentReasonLabels[value]}
            </NativeSelectOption>
          ))}
        </NativeSelect>
      </FormField>

      {save.error === null || save.error === undefined ? null : (
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(save.error)}
        </p>
      )}
      {notice === null ? null : (
        <p role="status" className="text-sm text-primary">
          {notice}
        </p>
      )}

      {changed.length === 0 ? (
        <p className="text-xs text-muted-foreground">
          Change a field above, or mark the whole entry as entered in error.
        </p>
      ) : null}

      <div className="flex flex-wrap gap-2">
        <Button
          disabled={save.isPending || changed.length === 0}
          onClick={submitChanges}
        >
          {save.isPending ? "Saving…" : `Save correction (${changed.length})`}
        </Button>
        <Button variant="outline" onClick={() => setOpen(false)}>
          Close
        </Button>
      </div>

      {allowEnteredInError ? (
        <div className="space-y-2 border-t border-border pt-3">
          <p className="text-xs text-muted-foreground">
            If the whole entry is wrong — a duplicate, or written against the
            wrong patient — mark it entered in error instead. It stays in the
            record, marked, so nothing disappears.
          </p>
          {confirmingError ? (
            <div className="flex flex-wrap gap-2">
              <Button disabled={save.isPending} onClick={submitEnteredInError}>
                {save.isPending ? "Saving…" : "Confirm: entered in error"}
              </Button>
              <Button
                variant="outline"
                onClick={() => setConfirmingError(false)}
              >
                Keep the entry
              </Button>
            </div>
          ) : (
            <Button variant="outline" onClick={() => setConfirmingError(true)}>
              Mark as entered in error
            </Button>
          )}
        </div>
      ) : null}
    </div>
  )
}
